<x-app-layout>
    <x-slot name="header">
        <h2>Départements</h2>
    </x-slot>

    @php
        $btn = 'inline-flex h-8 w-8 items-center justify-center rounded-lg transition-colors';
    @endphp

    <div class="mx-auto max-w-7xl space-y-6">
        <x-page-header title="Gestion des départements" current="Départements">
            <x-slot name="actions">
                <a href="{{ route('departments.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-indigo-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-400">
                    Nouveau département
                </a>
            </x-slot>
        </x-page-header>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Nom</th>
                            <th class="px-6 py-4">Description</th>
                            <th class="px-6 py-4">Responsable</th>
                            <th class="px-6 py-4">Employés</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse ($departments as $department)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30">
                                <td class="px-6 py-4 font-semibold text-slate-900 dark:text-white">{{ $department->nom }}</td>
                                <td class="max-w-sm truncate px-6 py-4 text-slate-500">{{ $department->description ?? '—' }}</td>
                                <td class="px-6 py-4">{{ $department->manager?->name ?? '—' }}</td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
                                        {{ $department->employees_count }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('departments.edit', $department->id) }}" title="Modifier" class="{{ $btn }} bg-amber-400 text-slate-900 hover:bg-amber-300">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                        </a>
                                        <form action="{{ route('departments.destroy', $department->id) }}" method="POST" onsubmit="return confirm('Supprimer ce département ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Supprimer" class="{{ $btn }} bg-red-500 text-white hover:bg-red-400">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400">Aucun département enregistré.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
