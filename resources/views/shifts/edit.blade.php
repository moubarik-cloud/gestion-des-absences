<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black dark:text-white leading-tight">
            {{ __('Shifts & Horaires') }}
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto space-y-6">
        
        <!-- En-tête de la page -->
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Modifier le shift</h1>
            <p class="text-sm text-slate-500 mt-1">Mettez à jour le nom ou les heures de début/fin du shift</p>
        </div>

        <!-- Affichage des erreurs de validation -->
        @if ($errors->any())
            <div class="p-4 bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/20 rounded-2xl text-rose-800 dark:text-rose-300 shadow-sm space-y-1">
                <p class="text-xs font-bold uppercase tracking-wider">Veuillez corriger les erreurs suivantes :</p>
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Formulaire Moderne -->
        <div class="bg-white dark:bg-slate-800/60 rounded-3xl p-8 shadow-sm border border-slate-100 dark:border-slate-700/50">
            <form action="{{ route('shifts.update', $shift->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nom du shift -->
                <div>
                    <label for="nom" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nom du shift</label>
                    <input type="text" id="nom" name="nom"
                           value="{{ old('nom', $shift->nom) }}" required
                           class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>

                <!-- Heure de début & Heure de fin sur 2 colonnes -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="heure_debut" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Heure de début</label>
                        <input type="time" id="heure_debut" name="heure_debut"
                               value="{{ old('heure_debut', substr($shift->heure_debut, 0, 5)) }}" required
                               class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>

                    <div>
                        <label for="heure_fin" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Heure de fin</label>
                        <input type="time" id="heure_fin" name="heure_fin"
                               value="{{ old('heure_fin', substr($shift->heure_fin, 0, 5)) }}" required
                               class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="flex items-center justify-end space-x-4 pt-4 border-t border-slate-100 dark:border-slate-700/50">
                    <a href="{{ route('shifts.index') }}" 
                       class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
                        Annuler
                    </a>
                    <button type="submit" 
                            class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-2xl shadow-lg shadow-indigo-600/20 transition-all duration-200">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>