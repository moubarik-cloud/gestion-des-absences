<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black dark:text-white leading-tight">
            {{ __('Gestion des Absences') }}
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto space-y-6">
        
        <!-- En-tête de la page -->
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Modifier l'absence</h1>
            <p class="text-sm text-slate-500 mt-1">Mettez à jour les informations ou le statut de la demande</p>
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
            <form action="{{ route('absences.update', $absence->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                @if ($canManage)
                    <!-- Sélection de l'employé -->
                    <div>
                        <label for="employee_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Employé</label>
                        <select id="employee_id" name="employee_id" required
                                class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}"
                                    {{ old('employee_id', $absence->employee_id) == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->nom }} {{ $employee->prenom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <!-- Dates Début & Fin sur 2 colonnes -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="date_debut" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Date de début</label>
                        <input type="date" id="date_debut" name="date_debut"
                               value="{{ old('date_debut', $absence->date_debut) }}" required
                               class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>

                    <div>
                        <label for="date_fin" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Date de fin</label>
                        <input type="date" id="date_fin" name="date_fin"
                               value="{{ old('date_fin', $absence->date_fin) }}" required
                               class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>
                </div>

                <!-- Motif -->
                <div>
                    <label for="motif" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Motif</label>
                    <input type="text" id="motif" name="motif"
                           value="{{ old('motif', $absence->motif) }}" required maxlength="255"
                           class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Description</label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">{{ old('description', $absence->description) }}</textarea>
                </div>

                @if ($canManage)
                    <!-- Statut -->
                    <div>
                        <label for="statut" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Statut</label>
                        <select id="statut" name="statut" required
                                class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @foreach ([
                                'en_attente' => 'En attente',
                                'approuve' => 'Approuvée',
                                'refuse' => 'Refusée'
                            ] as $value => $label)
                                <option value="{{ $value }}"
                                    {{ old('statut', $absence->statut) == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <!-- Boutons d'action -->
                <div class="flex items-center justify-end space-x-4 pt-4 border-t border-slate-100 dark:border-slate-700/50">
                    <a href="{{ route('absences.index') }}" 
                       class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
                        Annuler
                    </a>
                    <button type="submit" 
                            class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-2xl shadow-lg shadow-indigo-600/20 transition-all duration-200">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>