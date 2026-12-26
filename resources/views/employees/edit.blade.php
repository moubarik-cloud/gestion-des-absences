<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black dark:text-white leading-tight">
            {{ __('Gestion des Employés') }}
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto space-y-6">
        
        <!-- En-tête de la page -->
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Modifier l'employé</h1>
            <p class="text-sm text-slate-500 mt-1">Mettez à jour les informations de l'employé</p>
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
            <form action="{{ route('employees.update', $employee->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Matricule -->
                <div>
                    <label for="matricule" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Matricule</label>
                    <input type="text" id="matricule" name="matricule"
                           value="{{ old('matricule', $employee->matricule) }}" required
                           class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>

                <!-- Nom & Prénom sur 2 colonnes -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nom" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Nom</label>
                        <input type="text" id="nom" name="nom"
                               value="{{ old('nom', $employee->nom) }}" required
                               class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>

                    <div>
                        <label for="prenom" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Prénom</label>
                        <input type="text" id="prenom" name="prenom"
                               value="{{ old('prenom', $employee->prenom) }}" required
                               class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>
                </div>

                <!-- Poste -->
                <div>
                    <label for="poste" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Poste</label>
                    <input type="text" id="poste" name="poste"
                           value="{{ old('poste', $employee->poste) }}" required
                           class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>

                <!-- Shift / Horaire -->
                <div>
                    <label for="shift_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Shift assigné</label>
                    <select id="shift_id" name="shift_id"
                            class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                        <option value="">Aucun shift</option>
                        @foreach ($shifts as $shift)
                            <option value="{{ $shift->id }}" {{ old('shift_id', $employee->shift_id) == $shift->id ? 'selected' : '' }}>
                                {{ $shift->nom }} ({{ $shift->heure_debut }} - {{ $shift->heure_fin }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Compte utilisateur lié -->
                <div>
                    <label for="user_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Compte utilisateur lié (facultatif)</label>
                    <select id="user_id" name="user_id"
                            class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                        <option value="">Aucun compte lié</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id', $employee->user_id) == $user->id)>
                                {{ $user->name }} — {{ $user->email }} ({{ $user->roleLabel() }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Boutons d'action -->
                <div class="flex items-center justify-end space-x-4 pt-4 border-t border-slate-100 dark:border-slate-700/50">
                    <a href="{{ route('employees.index') }}" 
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