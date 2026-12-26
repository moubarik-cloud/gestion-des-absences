<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black dark:text-white leading-tight">
            {{ __('Ajouter un nouvel employé') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800/60 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-700/50 overflow-hidden p-8">
                
                <!-- En-tête du formulaire -->
                <div class="mb-8 pb-4 border-b border-slate-100 dark:border-slate-700/50">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">Informations de l'employé</h3>
                    <p class="text-sm text-slate-500 mt-1">Remplissez les informations ci-dessous pour enregistrer un nouveau membre du personnel.</p>
                </div>

                <!-- Gestion globale des erreurs -->
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/20 rounded-2xl text-rose-800 dark:text-rose-300 text-sm">
                        <span class="font-semibold block mb-1">Veuillez corriger les erreurs suivantes :</span>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Formulaire Laravel -->
                <form action="{{ route('employees.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Matricule -->
                        <div>
                            <label for="matricule" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Matricule</label>
                            <input type="text" id="matricule" name="matricule" value="{{ old('matricule') }}" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                placeholder="Ex: MAT001">
                        </div>

                        <!-- Nom -->
                        <div>
                            <label for="nom" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Nom</label>
                            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                placeholder="votre nom">
                        </div>

                        <!-- Prénom -->
                        <div>
                            <label for="prenom" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Prénom</label>
                            <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                placeholder="votre prenom">
                        </div>

                        <!-- Poste -->
                        <div>
                            <label for="poste" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Poste</label>
                            <input type="text" id="poste" name="poste" value="{{ old('poste') }}" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                placeholder="Développeur, RH, etc.">
                        </div>

                        <!-- Téléphone -->
                        <div>
                            <label for="telephone" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Téléphone</label>
                            <input type="text" id="telephone" name="telephone" value="{{ old('telephone') }}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                placeholder="+253 XX XX XX XX">
                        </div>

                        <!-- E-mail -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">E-mail</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                                placeholder="nom@entreprise.com">
                        </div>

                        <!-- Date d'embauche -->
                        <div>
                            <label for="date_embauche" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Date d'embauche</label>
                            <input type="date" id="date_embauche" name="date_embauche" value="{{ old('date_embauche') }}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                        </div>

                        <!-- Shift de travail -->
                        <div>
                            <label for="shift_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Shift de travail</label>
                            <select id="shift_id" name="shift_id"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                                <option value="">Aucun shift</option>
                                @foreach ($shifts as $shift)
                                    <option value="{{ $shift->id }}" @selected(old('shift_id') == $shift->id)>
                                        {{ $shift->nom }} ({{ $shift->heure_debut }} - {{ $shift->heure_fin }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Compte utilisateur lié -->
                        <div class="md:col-span-2">
                            <label for="user_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Compte utilisateur lié (facultatif)</label>
                            <select id="user_id" name="user_id"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                                <option value="">Aucun compte lié</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                                        {{ $user->name }} — {{ $user->email }} ({{ $user->roleLabel() }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="flex items-center justify-end space-x-4 pt-6 border-t border-slate-100 dark:border-slate-700/50">
                        <a href="{{ route('employees.index') }}" 
                            class="px-6 py-3 rounded-xl text-sm font-medium text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                            Annuler
                        </a>
                        <button type="submit" 
                            class="px-6 py-3 rounded-xl text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-500 shadow-lg shadow-indigo-600/30 transition-all">
                            Enregistrer l'employé
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>