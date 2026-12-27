<x-app-layout>
    <x-slot name="header">
        <h2>Modifier l'employé</h2>
    </x-slot>

    <div class="mx-auto max-w-4xl space-y-6">
        <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white p-8 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">

            <div class="mb-8 border-b border-slate-100 pb-4 dark:border-slate-700/50">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white">Modifier {{ $employee->prenom }} {{ $employee->nom }}</h3>
                <p class="mt-1 text-sm text-slate-500">Mettez à jour toutes les informations de la fiche employé.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300">
                    <span class="mb-1 block font-semibold">Veuillez corriger les erreurs suivantes :</span>
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('employees.update', $employee->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="matricule" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Matricule</label>
                        <input type="text" id="matricule" name="matricule" value="{{ old('matricule', $employee->matricule) }}" required
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>

                    <div>
                        <label for="poste" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Poste</label>
                        <input type="text" id="poste" name="poste" value="{{ old('poste', $employee->poste) }}" required
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>

                    <div>
                        <label for="nom" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Nom</label>
                        <input type="text" id="nom" name="nom" value="{{ old('nom', $employee->nom) }}" required
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>

                    <div>
                        <label for="prenom" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Prénom</label>
                        <input type="text" id="prenom" name="prenom" value="{{ old('prenom', $employee->prenom) }}" required
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>

                    <div>
                        <label for="department_id" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Département</label>
                        <select id="department_id" name="department_id"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Aucun département</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" @selected(old('department_id', $employee->department_id) == $department->id)>{{ $department->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="shift_id" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Shift assigné</label>
                        <select id="shift_id" name="shift_id"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Aucun shift</option>
                            @foreach ($shifts as $shift)
                                <option value="{{ $shift->id }}" @selected(old('shift_id', $employee->shift_id) == $shift->id)>
                                    {{ $shift->nom }} ({{ substr($shift->heure_debut, 0, 5) }} - {{ substr($shift->heure_fin, 0, 5) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="telephone" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Téléphone</label>
                        <input type="text" id="telephone" name="telephone" value="{{ old('telephone', $employee->telephone) }}"
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">E-mail</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $employee->email) }}"
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>

                    <div>
                        <label for="date_embauche" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Date d'embauche</label>
                        <input type="date" id="date_embauche" name="date_embauche" value="{{ old('date_embauche', $employee->date_embauche) }}"
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>

                    <div>
                        <label for="solde_conges_annuel" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Solde congés annuel (jours)</label>
                        <input type="number" id="solde_conges_annuel" name="solde_conges_annuel" min="0" max="365" value="{{ old('solde_conges_annuel', $employee->solde_conges_annuel ?? 25) }}"
                               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    </div>

                    <div class="md:col-span-2">
                        <label for="user_id" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Compte utilisateur lié (facultatif)</label>
                        <select id="user_id" name="user_id"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                            <option value="">Aucun compte lié</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @selected(old('user_id', $employee->user_id) == $user->id)>
                                    {{ $user->name }} — {{ $user->email }} ({{ $user->roleLabel() }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-4 border-t border-slate-100 pt-6 dark:border-slate-700/50">
                    <a href="{{ route('employees.index') }}" class="rounded-xl px-6 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800">
                        Annuler
                    </a>
                    <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-medium text-white shadow-lg shadow-indigo-600/30 hover:bg-indigo-500">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
