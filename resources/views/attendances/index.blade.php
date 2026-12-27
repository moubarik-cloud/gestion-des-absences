<x-app-layout>
    <x-slot name="header">
        <h2>Pointage des présences</h2>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6">

        <x-page-header title="Pointage des présences" current="Pointage">
            <x-slot name="actions">
                <a href="{{ route('attendances.historique', ['date_debut' => $date, 'date_fin' => $date]) }}"
                   class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                    Voir l'historique
                </a>
            </x-slot>
        </x-page-header>

        @if ($errors->any())
            <div class="space-y-1 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300">
                <p class="text-xs font-bold uppercase tracking-wider">Veuillez corriger les erreurs suivantes :</p>
                <ul class="list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
            <form action="{{ route('attendances.index') }}" method="GET" class="flex flex-col items-end gap-4 sm:flex-row">
                <div class="w-full flex-1 sm:w-auto">
                    <label for="date" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Date du pointage</label>
                    <input type="date" id="date" name="date" value="{{ $date }}" required
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                </div>
                <button type="submit" class="w-full rounded-xl bg-indigo-500 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-400 sm:w-auto">
                    Afficher
                </button>
            </form>
        </div>

        <p class="text-xs text-slate-500 dark:text-slate-400">
            Astuce : les employés ayant une absence approuvée à cette date sont pré-remplis en <strong>En congé / Justifié</strong>. Une heure d'arrivée postérieure au début du shift passe automatiquement le statut en <strong>Retard</strong>.
        </p>

        <form action="{{ route('attendances.store') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="date" value="{{ $date }}">

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-400 dark:bg-slate-800/50">
                            <tr>
                                <th class="px-5 py-4">Employé</th>
                                <th class="px-5 py-4">Shift</th>
                                <th class="px-5 py-4">Statut</th>
                                <th class="px-5 py-4">Arrivée</th>
                                <th class="px-5 py-4">Départ</th>
                                <th class="px-5 py-4">Note</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                            @forelse ($employees as $employee)
                                @php
                                    $existing = $attendances->get($employee->id);
                                    $approvedAbsence = $approvedAbsences->get($employee->id);
                                    $defaultStatut = $existing?->statut ?? ($approvedAbsence ? \App\Models\Attendance::STATUT_EN_CONGE : \App\Models\Attendance::STATUT_PRESENT);
                                    $selectedStatut = old('attendance.' . $employee->id, $defaultStatut);
                                @endphp
                                <tr class="transition-colors hover:bg-slate-50/50 dark:hover:bg-slate-800/40">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-900 dark:text-white">{{ $employee->prenom }} {{ $employee->nom }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $employee->matricule }} · {{ $employee->department?->nom ?? $employee->poste }}</p>
                                        @if ($approvedAbsence)
                                            <span class="mt-1 inline-flex items-center gap-1 rounded-full bg-sky-50 px-2 py-0.5 text-[11px] font-medium text-sky-700 dark:bg-sky-500/15 dark:text-sky-300">
                                                Absence approuvée : {{ $approvedAbsence->absenceType?->nom ?? $approvedAbsence->motif }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="inline-flex items-center rounded-xl bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                                            {{ $employee->shift?->nom ?? 'Non défini' }}
                                        </span>
                                        @if ($employee->shift)
                                            <p class="mt-0.5 text-[11px] text-slate-400">{{ substr($employee->shift->heure_debut, 0, 5) }}–{{ substr($employee->shift->heure_fin, 0, 5) }}</p>
                                        @endif
                                    </td>

                                    <td class="w-48 px-5 py-4">
                                        <select name="attendance[{{ $employee->id }}]" required
                                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                            @foreach (\App\Models\Attendance::STATUTS as $value => $label)
                                                <option value="{{ $value }}" @selected($selectedStatut === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <td class="w-32 px-5 py-4">
                                        <input type="time" name="heure_arrivee[{{ $employee->id }}]"
                                               value="{{ old('heure_arrivee.' . $employee->id, $existing?->heure_arrivee ? substr($existing->heure_arrivee, 0, 5) : '') }}"
                                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                    </td>

                                    <td class="w-32 px-5 py-4">
                                        <input type="time" name="heure_depart[{{ $employee->id }}]"
                                               value="{{ old('heure_depart.' . $employee->id, $existing?->heure_depart ? substr($existing->heure_depart, 0, 5) : '') }}"
                                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                    </td>

                                    <td class="w-48 px-5 py-4">
                                        <input type="text" name="note[{{ $employee->id }}]" maxlength="255" placeholder="Optionnel..."
                                               value="{{ old('note.' . $employee->id, $existing?->note ?? ($approvedAbsence ? $approvedAbsence->motif : '')) }}"
                                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-400">Aucun employé enregistré pour le moment.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($employees->isNotEmpty())
                <div class="flex justify-end">
                    <button type="submit" class="rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-medium text-white shadow-lg shadow-indigo-600/20 hover:bg-indigo-500">
                        Enregistrer les présences
                    </button>
                </div>
            @endif
        </form>

    </div>
</x-app-layout>
