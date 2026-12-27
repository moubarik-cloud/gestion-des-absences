<x-app-layout>
    <x-slot name="header">
        <h2>Historique des pointages</h2>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6">

        <x-page-header title="Historique des pointages" current="Historique">
            <x-slot name="actions">
                <a href="{{ route('exports.attendances', request()->query()) }}"
                   class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                    Export CSV
                </a>
                <a href="{{ route('attendances.index') }}"
                   class="rounded-xl bg-indigo-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-400">
                    Pointage du jour
                </a>
            </x-slot>
        </x-page-header>

        {{-- Filtres avancés --}}
        <form action="{{ route('attendances.historique') }}" method="GET"
              class="grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60 md:grid-cols-6">
            <div>
                <label for="date_debut" class="mb-1 block text-xs font-semibold text-slate-400">Du</label>
                <input type="date" id="date_debut" name="date_debut" value="{{ $dateDebut }}" required
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
            </div>

            <div>
                <label for="date_fin" class="mb-1 block text-xs font-semibold text-slate-400">Au</label>
                <input type="date" id="date_fin" name="date_fin" value="{{ $dateFin }}" required
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
            </div>

            <div>
                <label for="department_id" class="mb-1 block text-xs font-semibold text-slate-400">Département</label>
                <select name="department_id" id="department_id"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                    <option value="">Tous</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected(($validated['department_id'] ?? '') == $department->id)>{{ $department->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="employee_id" class="mb-1 block text-xs font-semibold text-slate-400">Employé</label>
                <select name="employee_id" id="employee_id"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                    <option value="">Tous</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" @selected(($validated['employee_id'] ?? '') == $employee->id)>{{ $employee->prenom }} {{ $employee->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="statut" class="mb-1 block text-xs font-semibold text-slate-400">Statut</label>
                <select name="statut" id="statut"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                    <option value="">Tous</option>
                    @foreach (\App\Models\Attendance::STATUTS as $value => $label)
                        <option value="{{ $value }}" @selected(($validated['statut'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">
                    Rechercher
                </button>
            </div>
        </form>

        {{-- Résumé --}}
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-5">
            <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total</p>
                <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{{ $totalCount }}</p>
            </div>
            <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Présents</p>
                <p class="mt-1 text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $summaryCounts['present'] ?? 0 }}</p>
            </div>
            <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Retards</p>
                <p class="mt-1 text-2xl font-bold text-amber-600 dark:text-amber-400">{{ $summaryCounts['retard'] ?? 0 }}</p>
            </div>
            <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Absents</p>
                <p class="mt-1 text-2xl font-bold text-rose-600 dark:text-rose-400">{{ $summaryCounts['absent'] ?? 0 }}</p>
            </div>
            <div class="rounded-2xl border border-slate-100 bg-white p-4 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">En congé</p>
                <p class="mt-1 text-2xl font-bold text-sky-600 dark:text-sky-400">{{ $summaryCounts['en_conge'] ?? 0 }}</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-400 dark:bg-slate-800/50">
                        <tr>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Employé</th>
                            <th class="px-6 py-4">Département / Shift</th>
                            <th class="px-6 py-4">Arrivée / Départ</th>
                            <th class="px-6 py-4">Statut</th>
                            <th class="px-6 py-4">Note</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse ($attendances as $attendance)
                            @php
                                $badgeClass = match ($attendance->statut) {
                                    'present' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300',
                                    'retard' => 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300',
                                    'en_conge' => 'bg-sky-50 text-sky-700 dark:bg-sky-500/10 dark:text-sky-300',
                                    default => 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40">
                                <td class="whitespace-nowrap px-6 py-4 font-medium text-slate-700 dark:text-slate-200">{{ \Carbon\Carbon::parse($attendance->date)->format('d/m/Y') }}</td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900 dark:text-white">{{ $attendance->employee?->prenom }} {{ $attendance->employee?->nom ?? 'Supprimé' }}</p>
                                    <p class="text-xs text-slate-400">{{ $attendance->employee?->matricule ?? '-' }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <p>{{ $attendance->employee?->department?->nom ?? $attendance->employee?->poste ?? '-' }}</p>
                                    <p class="text-xs text-slate-400">{{ $attendance->employee?->shift?->nom ?? 'Shift non défini' }}</p>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-xs">
                                    {{ $attendance->heure_arrivee ? substr($attendance->heure_arrivee, 0, 5) : '—' }}
                                    →
                                    {{ $attendance->heure_depart ? substr($attendance->heure_depart, 0, 5) : '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">{{ $attendance->statutLabel() }}</span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500">{{ $attendance->note ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">Aucun pointage trouvé pour ces critères.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($attendances->hasPages())
                <div class="border-t border-slate-100 px-6 py-4 dark:border-slate-700/50">
                    {{ $attendances->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
