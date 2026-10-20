<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black dark:text-black leading-tight">
            {{ __('Gestion des Absences') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        
        <!-- En-tête avec titre et bouton d'action -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Liste des Absences</h1>
                <p class="text-sm text-slate-500 mt-1">Suivi et gestion des congés et des absences du personnel</p>
            </div>
            
            <a href="{{ route('absences.create') }}" 
               class="inline-flex items-center justify-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-2xl shadow-lg shadow-indigo-600/20 transition-all duration-200 w-fit">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Ajouter une absence
            </a>
        </div>

        <!-- Tableau des Absences (Design Moderne) -->
        <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-sm overflow-hidden border border-slate-100 dark:border-slate-800">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Employé</th>
                            <th class="px-6 py-4">Shift</th>
                            <th class="px-6 py-4">Date de début</th>
                            <th class="px-6 py-4">Date de fin</th>
                            <th class="px-6 py-4">Motif</th>
                            <th class="px-6 py-4">Statut</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse ($absences as $absence)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="px-6 py-4 font-semibold text-slate-900 dark:text-white">
                                    <div class="flex items-center space-x-3">
                                        <div class="p-2 bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 rounded-xl">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <span>
                                            {{ $absence->employee->prenom ?? '' }}
                                            {{ $absence->employee->nom ?? 'Employé supprimé' }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-slate-500 dark:text-slate-400">
                                    {{ $absence->employee?->shift?->nom ?? 'Non défini' }}
                                </td>

                                <td class="px-6 py-4 font-medium text-slate-700 dark:text-slate-300">
                                    {{ $absence->date_debut }}
                                </td>

                                <td class="px-6 py-4 font-medium text-slate-700 dark:text-slate-300">
                                    {{ $absence->date_fin }}
                                </td>

                                <td class="px-6 py-4 text-slate-500 dark:text-slate-400">
                                    {{ $absence->motif }}
                                </td>

                                <td class="px-6 py-4">
                                    @php
                                        $statut = $absence->statut ?? 'En attente';
                                        $badgeClasses = match(strtolower($statut)) {
                                            'validée', 'approuvée' => 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-200 dark:border-emerald-500/20',
                                            'refusée', 'rejetée' => 'bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 border-rose-200 dark:border-rose-500/20',
                                            default => 'bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-200 dark:border-amber-500/20',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold border {{ $badgeClasses }}">
                                        {{ $statut }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('absences.edit', $absence->id) }}" 
                                       class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors">
                                        Modifier
                                    </a>

                                    <form action="{{ route('absences.destroy', $absence->id) }}"
                                          method="POST"
                                          class="inline-block"
                                          onsubmit="return confirm('Supprimer cette absence ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-500/10 hover:bg-rose-100 dark:hover:bg-rose-500/20 rounded-xl transition-colors">
                                            Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Aucune absence enregistrée pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>