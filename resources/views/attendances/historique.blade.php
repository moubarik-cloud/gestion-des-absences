<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black dark:text-white leading-tight">
            {{ __('Historique des pointages') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        
        <!-- En-tête -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Historique des présences et absences</h1>
                <p class="text-sm text-slate-500 mt-1">Consultez et filtrez l'historique des pointages enregistrés</p>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('attendances.index') }}" 
                   class="px-4 py-2.5 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-medium text-sm rounded-2xl transition-colors">
                    Retour au pointage
                </a>
            </div>
        </div>

        <!-- Filtres par date et statut (Design Moderne) -->
        <div class="bg-white dark:bg-slate-800/60 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700/50">
            <form action="{{ route('attendances.historique') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                <div>
                    <label for="date" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Date</label>
                    <input type="date" id="date" name="date" value="{{ $date }}"
                           class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all"
                           required>
                </div>

                <div>
                    <label for="statut" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Statut</label>
                    <select name="statut" id="statut"
                            class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                        <option value="">Tous les statuts</option>
                        <option value="present" @selected(($validated['statut'] ?? '') === 'present')>Présents</option>
                        <option value="absent" @selected(($validated['statut'] ?? '') === 'absent')>Absents</option>
                    </select>
                </div>

                <div>
                    <button type="submit"
                            class="w-full px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-2xl shadow-lg shadow-indigo-600/20 transition-all duration-200">
                        Rechercher
                    </button>
                </div>
            </form>
        </div>

        <!-- Résumé en 3 Cartes Statistiques -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Total -->
            <div class="bg-white dark:bg-slate-800/60 p-6 rounded-3xl border border-slate-100 dark:border-slate-700/50 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total pointages</p>
                    <p class="text-2xl font-bold text-slate-900 dark:text-white mt-1">{{ $attendances->count() }}</p>
                </div>
                <div class="p-3 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 rounded-2xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                </div>
            </div>

            <!-- Présents -->
            <div class="bg-white dark:bg-slate-800/60 p-6 rounded-3xl border border-slate-100 dark:border-slate-700/50 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Présents</p>
                    <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">{{ $attendances->where('statut', 'present')->count() }}</p>
                </div>
                <div class="p-3 bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 rounded-2xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
            </div>

            <!-- Absents -->
            <div class="bg-white dark:bg-slate-800/60 p-6 rounded-3xl border border-slate-100 dark:border-slate-700/50 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Absents</p>
                    <p class="text-2xl font-bold text-rose-600 dark:text-rose-400 mt-1">{{ $attendances->where('statut', 'absent')->count() }}</p>
                </div>
                <div class="p-3 bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 rounded-2xl">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </div>
            </div>
        </div>

        <!-- Tableau des Résultats (Design Moderne) -->
        <div class="bg-white dark:bg-slate-800/60 rounded-3xl shadow-sm overflow-hidden border border-slate-100 dark:border-slate-700/50">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Employé</th>
                            <th class="px-6 py-4">Matricule</th>
                            <th class="px-6 py-4">Poste</th>
                            <th class="px-6 py-4">Shift</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse ($attendances as $attendance)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="px-6 py-4 font-semibold text-slate-900 dark:text-white">
                                    {{ $attendance->employee?->prenom }}
                                    {{ $attendance->employee?->nom ?? 'Employé supprimé' }}
                                </td>

                                <td class="px-6 py-4 text-slate-500 dark:text-slate-400 font-medium">
                                    {{ $attendance->employee?->matricule ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-slate-500 dark:text-slate-400">
                                    {{ $attendance->employee?->poste ?? '-' }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400">
                                        {{ $attendance->employee?->shift?->nom ?? 'Non défini' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 font-medium text-slate-700 dark:text-slate-300">
                                    {{ $attendance->date }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($attendance->statut === 'present')
                                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">
                                            Présent
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-500/20">
                                            Absent
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Aucun pointage enregistré pour cette date.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>