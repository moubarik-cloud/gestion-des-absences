<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black dark:text-white leading-tight">
            {{ __('Shifts & Horaires') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        
        <!-- En-tête avec titre et bouton d'action -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Gestion des Horaires</h1>
                <p class="text-sm text-slate-500 mt-1">Configurez et gérez les plages horaires de travail</p>
            </div>
            
            <a href="{{ route('shifts.create') }}" 
               class="inline-flex items-center justify-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-2xl shadow-lg shadow-indigo-600/20 transition-all duration-200 w-fit">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Ajouter un shift
            </a>
        </div>

        <!-- Tableau des Shifts (Design Moderne sans encadrements lourds) -->
        <div class="bg-white dark:bg-slate-800/60 rounded-3xl shadow-sm overflow-hidden border border-slate-100 dark:border-slate-700/50">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs font-semibold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Nom du Shift</th>
                            <th class="px-6 py-4">Heure de début</th>
                            <th class="px-6 py-4">Heure de fin</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse ($shifts as $shift)
                            <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="px-6 py-4 font-semibold text-slate-900 dark:text-white">
                                    <div class="flex items-center space-x-3">
                                        <div class="p-2 bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400 rounded-xl">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <span>{{ $shift->nom }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-medium">
                                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                        {{ \Carbon\Carbon::parse($shift->heure_debut)->format('H:i') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-medium">
                                    <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400">
                                        {{ \Carbon\Carbon::parse($shift->heure_fin)->format('H:i') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <!-- Bouton Modifier -->
                                    <a href="{{ route('shifts.edit', $shift->id) }}" 
                                       class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 rounded-xl transition-colors">
                                        Modifier
                                    </a>

                                    <!-- Formulaire Supprimer -->
                                    <form action="{{ route('shifts.destroy', $shift->id) }}"
                                          method="POST"
                                          class="inline-block"
                                          onsubmit="return confirm('Voulez-vous supprimer ce shift ?');">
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
                                <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Aucun shift enregistré pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>