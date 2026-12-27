<x-app-layout>
    <x-slot name="header">
        <h2>Ajouter une absence</h2>
    </x-slot>

    <div class="mx-auto max-w-2xl space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Ajouter une absence</h1>
            <p class="mt-1 text-sm text-slate-500">Enregistrez une nouvelle demande d'absence ou un congé</p>
        </div>

        @if ($errors->any())
            <div class="space-y-1 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800 shadow-sm dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300">
                <p class="text-xs font-bold uppercase tracking-wider">Veuillez corriger les erreurs suivantes :</p>
                <ul class="list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (! $canManage && ! $linkedEmployee)
            <div class="rounded-3xl border border-amber-200 bg-amber-50 p-6 text-amber-800 shadow-sm dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">
                <p class="text-sm font-semibold">Profil employé non lié</p>
                <p class="mt-1 text-sm">Votre compte n'est pas encore associé à une fiche employé. Contactez un administrateur avant de pouvoir soumettre une demande d'absence.</p>
            </div>
        @elseif ($employees->isEmpty())
            <div class="flex items-center justify-between rounded-3xl border border-amber-200 bg-amber-50 p-6 text-amber-800 shadow-sm dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">
                <span class="text-sm font-medium">Aucun employé enregistré. Ajoutez d'abord un employé.</span>
                <a href="{{ route('employees.create') }}" class="rounded-xl bg-amber-600 px-4 py-2 text-xs font-bold text-white hover:bg-amber-700">Ajouter</a>
            </div>
        @else
            @if (! $canManage && $remainingLeaveDays !== null)
                <div class="flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm text-emerald-800 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300">
                    <span>Solde de congés annuel restant ({{ now()->year }}) :</span>
                    <span class="font-bold">{{ $remainingLeaveDays }} jour(s)</span>
                </div>
            @endif

            <div class="rounded-3xl border border-slate-100 bg-white p-8 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
                <form action="{{ route('absences.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    @if ($canManage)
                        <div>
                            <label for="employee_id" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Employé</label>
                            <select id="employee_id" name="employee_id" required
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                                <option value="">Choisir un employé</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>
                                        {{ $employee->prenom }} {{ $employee->nom }} ({{ $employee->matricule }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <div>
                            <span class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Employé</span>
                            <div class="w-full rounded-2xl border border-slate-200 bg-slate-100 px-4 py-3 text-sm font-medium text-slate-700 dark:border-slate-700 dark:bg-slate-900/60 dark:text-slate-300">
                                {{ $linkedEmployee->prenom }} {{ $linkedEmployee->nom }} ({{ $linkedEmployee->matricule }})
                            </div>
                        </div>
                    @endif

                    @if ($absenceTypes->isNotEmpty())
                        <div>
                            <label for="absence_type_id" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Type d'absence</label>
                            <select id="absence_type_id" name="absence_type_id"
                                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                                <option value="">Standard / Autre</option>
                                @foreach ($absenceTypes as $type)
                                    <option value="{{ $type->id }}" @selected(old('absence_type_id') == $type->id)>
                                        {{ $type->nom }}
                                        @if ($type->justificatif_requis) (justificatif requis) @endif
                                        @if ($type->deduit_du_solde) — déduit du solde @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="date_debut" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Date de début</label>
                            <input type="date" id="date_debut" name="date_debut" value="{{ old('date_debut') }}" required
                                   class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                        </div>

                        <div>
                            <label for="date_fin" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Date de fin</label>
                            <input type="date" id="date_fin" name="date_fin" value="{{ old('date_fin') }}" required
                                   class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label for="motif" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Motif de l'absence</label>
                        <input type="text" id="motif" name="motif" value="{{ old('motif') }}" required maxlength="255"
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white"
                               placeholder="Exemple : Congé annuel, Certificat médical...">
                    </div>

                    <div>
                        <label for="description" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Description (facultatif)</label>
                        <textarea id="description" name="description" rows="3"
                                  class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white"
                                  placeholder="Détails complémentaires...">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label for="justificatif" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Justificatif (PDF, JPG, PNG — max 5 Mo)</label>
                        <input type="file" id="justificatif" name="justificatif" accept=".pdf,.jpg,.jpeg,.png"
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 dark:border-slate-700 dark:bg-slate-800/50 dark:text-slate-300 dark:file:bg-indigo-500/20 dark:file:text-indigo-300">
                    </div>

                    <div class="flex items-center justify-end space-x-4 border-t border-slate-100 pt-4 dark:border-slate-700/50">
                        <a href="{{ route('absences.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">Annuler</a>
                        <button type="submit" class="rounded-2xl bg-indigo-600 px-6 py-2.5 text-sm font-medium text-white shadow-lg shadow-indigo-600/20 hover:bg-indigo-500">
                            Enregistrer l'absence
                        </button>
                    </div>
                </form>
            </div>
        @endif

    </div>
</x-app-layout>
