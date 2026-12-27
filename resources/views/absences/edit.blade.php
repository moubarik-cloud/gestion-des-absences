<x-app-layout>
    <x-slot name="header">
        <h2>Modifier l'absence</h2>
    </x-slot>

    <div class="mx-auto max-w-2xl space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Modifier l'absence</h1>
            <p class="mt-1 text-sm text-slate-500">Mettez à jour les informations ou le justificatif de la demande</p>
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

        <div class="rounded-3xl border border-slate-100 bg-white p-8 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
            <form action="{{ route('absences.update', $absence->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                @if ($canManage)
                    <div>
                        <label for="employee_id" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Employé</label>
                        <select id="employee_id" name="employee_id" required
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" @selected(old('employee_id', $absence->employee_id) == $employee->id)>
                                    {{ $employee->nom }} {{ $employee->prenom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if ($absenceTypes->isNotEmpty())
                    <div>
                        <label for="absence_type_id" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Type d'absence</label>
                        <select id="absence_type_id" name="absence_type_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                            <option value="">Standard / Autre</option>
                            @foreach ($absenceTypes as $type)
                                <option value="{{ $type->id }}" @selected(old('absence_type_id', $absence->absence_type_id) == $type->id)>
                                    {{ $type->nom }}
                                    @if ($type->justificatif_requis) (justificatif requis) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="date_debut" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Date de début</label>
                        <input type="date" id="date_debut" name="date_debut" value="{{ old('date_debut', $absence->date_debut) }}" required
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                    </div>

                    <div>
                        <label for="date_fin" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Date de fin</label>
                        <input type="date" id="date_fin" name="date_fin" value="{{ old('date_fin', $absence->date_fin) }}" required
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                    </div>
                </div>

                <div>
                    <label for="motif" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Motif</label>
                    <input type="text" id="motif" name="motif" value="{{ old('motif', $absence->motif) }}" required maxlength="255"
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                </div>

                <div>
                    <label for="description" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Description</label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">{{ old('description', $absence->description) }}</textarea>
                </div>

                <div>
                    <label for="justificatif" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Justificatif (PDF, JPG, PNG — max 5 Mo)</label>
                    @if ($absence->justificatif_path)
                        <p class="mb-2 text-xs text-slate-500">
                            Fichier actuel :
                            <a href="{{ route('absences.proof', $absence->id) }}" class="font-semibold text-indigo-600 hover:underline dark:text-indigo-400">
                                {{ $absence->justificatif_nom ?? 'Télécharger' }}
                            </a>
                        </p>
                    @endif
                    <input type="file" id="justificatif" name="justificatif" accept=".pdf,.jpg,.jpeg,.png"
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-indigo-700 dark:border-slate-700 dark:bg-slate-800/50 dark:text-slate-300 dark:file:bg-indigo-500/20 dark:file:text-indigo-300">
                </div>

                @if ($canManage)
                    <div>
                        <label for="statut" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Statut</label>
                        <select id="statut" name="statut" required
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                            @foreach (['en_attente' => 'En attente', 'approuve' => 'Approuvée', 'refuse' => 'Refusée'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('statut', $absence->statut) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="motif_refus" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Motif de refus (si refusée)</label>
                        <textarea id="motif_refus" name="motif_refus" rows="2" maxlength="500"
                                  class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">{{ old('motif_refus', $absence->motif_refus) }}</textarea>
                    </div>
                @endif

                <div class="flex items-center justify-end space-x-4 border-t border-slate-100 pt-4 dark:border-slate-700/50">
                    <a href="{{ route('absences.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">Annuler</a>
                    <button type="submit" class="rounded-2xl bg-indigo-600 px-6 py-2.5 text-sm font-medium text-white shadow-lg shadow-indigo-600/20 hover:bg-indigo-500">Enregistrer</button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
