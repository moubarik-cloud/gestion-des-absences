<x-app-layout>
    <x-slot name="header">
        <h2>Fiche employé</h2>
    </x-slot>

    @php
        $initiales = mb_strtoupper(mb_substr($employee->prenom ?? '', 0, 1) . mb_substr($employee->nom ?? '', 0, 1)) ?: '?';
        $carte = 'rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60';
    @endphp

    <div class="mx-auto max-w-7xl space-y-6">

        <x-page-header :title="$employee->prenom . ' ' . $employee->nom" current="Fiche employé">
            <x-slot name="actions">
                <a href="{{ route('employees.report', $employee->id) }}" target="_blank"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                    Rapport PDF / Imprimer
                </a>
                <a href="{{ route('employees.edit', $employee->id) }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-indigo-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-indigo-400">
                    Modifier
                </a>
            </x-slot>
        </x-page-header>

        {{-- Carte profil + KPI --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="{{ $carte }} flex flex-col gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-indigo-500 text-xl font-bold text-white">{{ $initiales }}</span>
                    <div class="min-w-0">
                        <h3 class="truncate text-lg font-bold text-slate-900 dark:text-white">{{ $employee->prenom }} {{ $employee->nom }}</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ $employee->poste }}</p>
                        <span class="mt-1 inline-block rounded bg-slate-100 px-2 py-0.5 font-mono text-xs text-slate-700 dark:bg-slate-900 dark:text-slate-300">{{ $employee->matricule }}</span>
                    </div>
                </div>

                <dl class="divide-y divide-slate-100 text-sm dark:divide-slate-700/50">
                    <div class="flex justify-between py-2.5">
                        <dt class="text-slate-500 dark:text-slate-400">Département</dt>
                        <dd class="font-medium text-slate-900 dark:text-white">{{ $employee->department?->nom ?? 'Non assigné' }}</dd>
                    </div>
                    <div class="flex justify-between py-2.5">
                        <dt class="text-slate-500 dark:text-slate-400">Shift</dt>
                        <dd class="font-medium text-slate-900 dark:text-white">
                            @if ($employee->shift)
                                {{ $employee->shift->nom }} ({{ substr($employee->shift->heure_debut, 0, 5) }}–{{ substr($employee->shift->heure_fin, 0, 5) }})
                            @else
                                Non défini
                            @endif
                        </dd>
                    </div>
                    <div class="flex justify-between py-2.5">
                        <dt class="text-slate-500 dark:text-slate-400">E-mail</dt>
                        <dd class="truncate pl-4 font-medium text-slate-900 dark:text-white">{{ $employee->email ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between py-2.5">
                        <dt class="text-slate-500 dark:text-slate-400">Téléphone</dt>
                        <dd class="font-medium text-slate-900 dark:text-white">{{ $employee->telephone ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between py-2.5">
                        <dt class="text-slate-500 dark:text-slate-400">Date d'embauche</dt>
                        <dd class="font-medium text-slate-900 dark:text-white">{{ $employee->date_embauche ? \Carbon\Carbon::parse($employee->date_embauche)->format('d/m/Y') : '—' }}</dd>
                    </div>
                    <div class="flex justify-between py-2.5">
                        <dt class="text-slate-500 dark:text-slate-400">Compte lié</dt>
                        <dd class="truncate pl-4 font-medium text-indigo-600 dark:text-indigo-400">
                            {{ $employee->user ? $employee->user->email . ' (' . $employee->user->roleLabel() . ')' : 'Aucun' }}
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:col-span-2">
                <div class="{{ $carte }}">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Solde congés ({{ now()->year }})</p>
                    <p class="mt-2 text-3xl font-extrabold text-emerald-600 dark:text-emerald-400">{{ $remainingLeaveDays }} j</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $usedLeaveDays }} utilisé(s) / {{ $employee->solde_conges_annuel }} j</p>
                </div>

                <div class="{{ $carte }}">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Présents (30 j)</p>
                    <p class="mt-2 text-3xl font-extrabold text-teal-600 dark:text-teal-400">{{ $attendanceCounts['present'] ?? 0 }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Jours à l'heure</p>
                </div>

                <div class="{{ $carte }}">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Retards (30 j)</p>
                    <p class="mt-2 text-3xl font-extrabold text-amber-600 dark:text-amber-400">{{ $attendanceCounts['retard'] ?? 0 }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Arrivées tardives</p>
                </div>

                <div class="{{ $carte }}">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Absents (30 j)</p>
                    <p class="mt-2 text-3xl font-extrabold text-rose-600 dark:text-rose-400">{{ $attendanceCounts['absent'] ?? 0 }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Non justifiées</p>
                </div>

                <div class="{{ $carte }}">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">En congé (30 j)</p>
                    <p class="mt-2 text-3xl font-extrabold text-sky-600 dark:text-sky-400">{{ $attendanceCounts['en_conge'] ?? 0 }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Absences justifiées</p>
                </div>

                <div class="{{ $carte }}">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total demandes</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $employee->absences->count() }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Historique complet</p>
                </div>
            </div>
        </div>

        {{-- Historique des absences --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
            <div class="border-b border-slate-100 px-6 py-4 dark:border-slate-700/50">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Historique des absences</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                        <tr>
                            <th class="px-6 py-3">Période</th>
                            <th class="px-6 py-3">Type</th>
                            <th class="px-6 py-3">Motif</th>
                            <th class="px-6 py-3">Statut</th>
                            <th class="px-6 py-3">Justificatif</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse ($employee->absences as $absence)
                            @php
                                [$libelle, $pilule] = match ($absence->statut) {
                                    'approuve' => ['Approuvée', 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300'],
                                    'refuse' => ['Refusée', 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300'],
                                    default => ['En attente', 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300'],
                                };
                            @endphp
                            <tr>
                                <td class="whitespace-nowrap px-6 py-3 font-medium text-slate-800 dark:text-slate-200">
                                    {{ \Carbon\Carbon::parse($absence->date_debut)->format('d/m/Y') }} – {{ \Carbon\Carbon::parse($absence->date_fin)->format('d/m/Y') }}
                                    <span class="block text-xs font-normal text-slate-400">{{ $absence->durationDays() }} jour(s)</span>
                                </td>
                                <td class="px-6 py-3">
                                    @if ($absence->absenceType)
                                        <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $absence->absenceType->badgeClasses() }}">{{ $absence->absenceType->nom }}</span>
                                    @else
                                        <span class="text-xs text-slate-400">Standard</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3">
                                    <p>{{ $absence->motif }}</p>
                                    @if ($absence->motif_refus)
                                        <p class="text-xs text-rose-500">Refus : {{ $absence->motif_refus }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $pilule }}">{{ $libelle }}</span>
                                    @if ($absence->validator)
                                        <span class="mt-0.5 block text-[11px] text-slate-400">par {{ $absence->validator->name }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3">
                                    @if ($absence->justificatif_path)
                                        <a href="{{ route('absences.proof', $absence->id) }}" class="text-xs font-semibold text-indigo-600 hover:underline dark:text-indigo-400">Télécharger</a>
                                    @else
                                        <span class="text-xs text-slate-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-400">Aucune absence enregistrée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Derniers pointages --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
            <div class="border-b border-slate-100 px-6 py-4 dark:border-slate-700/50">
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Derniers pointages</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                        <tr>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3">Statut</th>
                            <th class="px-6 py-3">Arrivée</th>
                            <th class="px-6 py-3">Départ</th>
                            <th class="px-6 py-3">Note</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse ($employee->attendances as $attendance)
                            <tr>
                                <td class="whitespace-nowrap px-6 py-3 font-medium text-slate-800 dark:text-slate-200">{{ \Carbon\Carbon::parse($attendance->date)->format('d/m/Y') }}</td>
                                <td class="px-6 py-3">{{ $attendance->statutLabel() }}</td>
                                <td class="px-6 py-3">{{ $attendance->heure_arrivee ? substr($attendance->heure_arrivee, 0, 5) : '—' }}</td>
                                <td class="px-6 py-3">{{ $attendance->heure_depart ? substr($attendance->heure_depart, 0, 5) : '—' }}</td>
                                <td class="px-6 py-3 text-slate-500">{{ $attendance->note ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-400">Aucun pointage enregistré.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
