<x-app-layout>
    <x-slot name="header">
        <h2>Modifier un type d'absence</h2>
    </x-slot>

    <div class="mx-auto max-w-2xl space-y-6">
        <x-page-header title="Modifier le type d'absence" current="Modifier" />

        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-3xl border border-slate-100 bg-white p-8 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
            <form action="{{ route('absence-types.update', $absenceType->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                <div>
                    <label for="nom" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Libellé</label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom', $absenceType->nom) }}" required
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                </div>
                <div>
                    <label for="couleur" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Couleur</label>
                    <select id="couleur" name="couleur" required
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                        @foreach ($colors as $key => $label)
                            <option value="{{ $key }}" @selected(old('couleur', $absenceType->couleur) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-3">
                    <label class="flex items-center gap-3 text-sm text-slate-700 dark:text-slate-300">
                        <input type="checkbox" name="justificatif_requis" value="1" @checked(old('justificatif_requis', $absenceType->justificatif_requis)) class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Pièce justificative obligatoire
                    </label>
                    <label class="flex items-center gap-3 text-sm text-slate-700 dark:text-slate-300">
                        <input type="checkbox" name="deduit_du_solde" value="1" @checked(old('deduit_du_solde', $absenceType->deduit_du_solde)) class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Déduire automatiquement du solde de congés annuel
                    </label>
                </div>
                <div class="flex justify-end gap-3 border-t border-slate-100 pt-4 dark:border-slate-700/50">
                    <a href="{{ route('absence-types.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-400">Annuler</a>
                    <button type="submit" class="rounded-2xl bg-indigo-600 px-6 py-2.5 text-sm font-medium text-white hover:bg-indigo-500">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
