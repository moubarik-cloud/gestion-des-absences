<x-app-layout>
    <x-slot name="header">
        <h2>Employés</h2>
    </x-slot>

    @php
        $btn = 'inline-flex h-8 w-8 items-center justify-center rounded-lg transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400';
    @endphp

    <div class="mx-auto max-w-7xl">

        <x-page-header title="Gestion des employés" current="Employés">
            <x-slot name="actions">
                <a href="{{ route('employees.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-indigo-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-indigo-400">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
                    Nouvel employé
                </a>
            </x-slot>
        </x-page-header>

        {{-- Recherche & filtres serveur --}}
        <form method="GET" action="{{ route('employees.index') }}"
              class="mb-6 grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60 md:grid-cols-4">
            <div class="relative md:col-span-2">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="search" name="q" value="{{ $search }}" placeholder="Rechercher par nom, prénom, matricule ou poste..."
                       class="w-full rounded-xl border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder-slate-500">
            </div>

            <select name="department_id"
                    class="rounded-xl border-slate-200 bg-slate-50 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                <option value="">Tous les départements</option>
                @foreach ($departments as $department)
                    <option value="{{ $department->id }}" @selected((string) $departmentId === (string) $department->id)>{{ $department->nom }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <select name="shift_id"
                        class="min-w-0 flex-1 rounded-xl border-slate-200 bg-slate-50 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    <option value="">Tous les shifts</option>
                    @foreach ($shifts as $shift)
                        <option value="{{ $shift->id }}" @selected((string) $shiftId === (string) $shift->id)>{{ $shift->nom }}</option>
                    @endforeach
                </select>
                <button type="submit"
                        class="rounded-xl bg-indigo-500 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-indigo-400">
                    Filtrer
                </button>
            </div>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
            <div class="border-b border-slate-100 px-6 py-4 dark:border-slate-700/50">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Total : <span class="font-semibold text-slate-900 dark:text-white">{{ $employees->total() }}</span> employé(s)
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Matricule</th>
                            <th class="px-6 py-4">Nom et prénom</th>
                            <th class="px-6 py-4">Département / Poste</th>
                            <th class="px-6 py-4">Shift</th>
                            <th class="px-6 py-4">Solde congés</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse ($employees as $employee)
                            @php
                                $initiales = mb_strtoupper(mb_substr($employee->prenom ?? '', 0, 1) . mb_substr($employee->nom ?? '', 0, 1)) ?: '?';
                            @endphp

                            <tr class="transition-colors hover:bg-slate-50 dark:hover:bg-slate-700/30">
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="rounded-md bg-slate-100 px-2 py-1 font-mono text-xs text-slate-700 dark:bg-slate-900 dark:text-slate-300">{{ $employee->matricule }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-400 text-xs font-bold text-slate-900">{{ $initiales }}</span>
                                        <div class="min-w-0">
                                            <a href="{{ route('employees.show', $employee->id) }}" class="truncate font-semibold text-slate-900 hover:text-indigo-600 dark:text-white dark:hover:text-indigo-400">
                                                {{ $employee->prenom }} {{ $employee->nom }}
                                            </a>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                @if ($employee->user)
                                                    <span class="text-indigo-600 dark:text-indigo-400">{{ $employee->user->email }}</span> ({{ $employee->user->roleLabel() }})
                                                @else
                                                    Aucun compte lié
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-slate-800 dark:text-slate-200">{{ $employee->department?->nom ?? '—' }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $employee->poste }}</p>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="rounded-full border border-slate-300 px-2.5 py-0.5 text-xs text-slate-600 dark:border-slate-500 dark:text-slate-300">
                                        {{ $employee->shift?->nom ?? 'Non affecté' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 font-medium text-slate-700 dark:text-slate-200">
                                    {{ $employee->solde_conges_annuel ?? 25 }} j/an
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('employees.show', $employee->id) }}" title="Voir la fiche" aria-label="Voir la fiche employé"
                                           class="{{ $btn }} bg-indigo-500/15 text-indigo-600 hover:bg-indigo-500 hover:text-white dark:text-indigo-400 dark:hover:text-white">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </a>

                                        <a href="{{ route('employees.edit', $employee->id) }}" title="Modifier" aria-label="Modifier l'employé"
                                           class="{{ $btn }} bg-amber-400 text-slate-900 hover:bg-amber-300">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                        </a>

                                        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST"
                                              onsubmit="return confirm('Voulez-vous vraiment supprimer cet employé ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Supprimer" aria-label="Supprimer l'employé"
                                                    class="{{ $btn }} bg-red-500 text-white hover:bg-red-400">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400">
                                    Aucun employé trouvé.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($employees->hasPages())
                <div class="border-t border-slate-100 px-6 py-4 dark:border-slate-700/50">
                    {{ $employees->links() }}
                </div>
            @endif
        </div>

    </div>
</x-app-layout>
