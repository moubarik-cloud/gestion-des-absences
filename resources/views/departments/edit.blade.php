<x-app-layout>
    <x-slot name="header">
        <h2>Modifier un département</h2>
    </x-slot>

    <div class="mx-auto max-w-2xl space-y-6">
        <x-page-header title="Modifier le département" current="Modifier" />

        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-3xl border border-slate-100 bg-white p-8 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
            <form action="{{ route('departments.update', $department->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                <div>
                    <label for="nom" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Nom</label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom', $department->nom) }}" required
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                </div>
                <div>
                    <label for="description" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Description</label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">{{ old('description', $department->description) }}</textarea>
                </div>
                <div>
                    <label for="manager_id" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Responsable (facultatif)</label>
                    <select id="manager_id" name="manager_id"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                        <option value="">Aucun responsable</option>
                        @foreach ($managers as $manager)
                            <option value="{{ $manager->id }}" @selected(old('manager_id', $department->manager_id) == $manager->id)>{{ $manager->name }} ({{ $manager->roleLabel() }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end gap-3 border-t border-slate-100 pt-4 dark:border-slate-700/50">
                    <a href="{{ route('departments.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-400">Annuler</a>
                    <button type="submit" class="rounded-2xl bg-indigo-600 px-6 py-2.5 text-sm font-medium text-white hover:bg-indigo-500">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
