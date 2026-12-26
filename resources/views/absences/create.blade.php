<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black dark:text-white leading-tight">
            {{ __('Gestion des Absences') }}
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto space-y-6">
        
        <!-- En-tête de la page -->
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Ajouter une absence</h1>
            <p class="text-sm text-slate-500 mt-1">Enregistrez une nouvelle demande d'absence ou un congé</p>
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

        @if (! $canManage && ! $linkedEmployee)
            <div class="p-6 bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/20 rounded-3xl text-amber-800 dark:text-amber-300 shadow-sm">
                <p class="text-sm font-semibold">Profil employé non lié</p>
                <p class="text-sm mt-1">Votre compte n'est pas encore associé à une fiche employé. Contactez un administrateur avant de pouvoir soumettre une demande d'absence.</p>
            </div>
        @elseif ($employees->isEmpty())
            <div class="p-6 bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/20 rounded-3xl text-amber-800 dark:text-amber-300 shadow-sm flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <svg class="w-6 h-6 text-amber-600 dark:text-amber-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <span class="text-sm font-medium">Aucun employé enregistré. Ajoutez d'abord un employé avant d'enregistrer une absence.</span>
                </div>
                <a href="{{ route('employees.create') }}" class="px-4 py-2 bg-amber-600 text-white rounded-xl text-xs font-bold hover:bg-amber-700 transition-colors">
                    Ajouter
                </a>
            </div>
        @else
            <!-- Formulaire Moderne -->
            <div class="bg-white dark:bg-slate-800/60 rounded-3xl p-8 shadow-sm border border-slate-100 dark:border-slate-700/50">
                <form action="{{ route('absences.store') }}" method="POST" class="space-y-6">
                    @csrf

                    @if ($canManage)
                        <!-- Sélection de l'employé -->
                        <div>
                            <label for="employee_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Employé</label>
                            <select id="employee_id" name="employee_id" required
                                    class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                <option value="">Choisir un employé</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->prenom }} {{ $employee->nom }} ({{ $employee->matricule }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <div>
                            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Employé</span>
                            <div class="w-full bg-slate-100 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-700 dark:text-slate-300 text-sm font-medium">
                                {{ $linkedEmployee->prenom }} {{ $linkedEmployee->nom }} ({{ $linkedEmployee->matricule }})
                            </div>
                        </div>
                    @endif

                    <!-- Dates Début & Fin sur 2 colonnes -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="date_debut" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Date de début</label>
                            <input type="date" id="date_debut" name="date_debut"
                                   value="{{ old('date_debut') }}" required
                                   class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                        </div>

                        <div>
                            <label for="date_fin" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Date de fin</label>
                            <input type="date" id="date_fin" name="date_fin"
                                   value="{{ old('date_fin') }}" required
                                   class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                        </div>
                    </div>

                    <!-- Motif -->
                    <div>
                        <label for="motif" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Motif de l'absence</label>
                        <input type="text" id="motif" name="motif"
                               value="{{ old('motif') }}" required maxlength="255"
                               class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all"
                               placeholder="Exemple : Congé payé, Maladie, Urgence familiale...">
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Description (facultatif)</label>
                        <textarea id="description" name="description" rows="4"
                                  class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all"
                                  placeholder="Détails complémentaires..."></textarea>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="flex items-center justify-end space-x-4 pt-4 border-t border-slate-100 dark:border-slate-700/50">
                        <a href="{{ route('absences.index') }}" 
                           class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
                            Annuler
                        </a>
                        <button type="submit" 
                                class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-2xl shadow-lg shadow-indigo-600/20 transition-all duration-200">
                            Enregistrer l'absence
                        </button>
                    </div>
                </form>
            </div>
        @endif

    </div>
</x-app-layout>