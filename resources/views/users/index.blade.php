<x-app-layout>
    <x-slot name="header">
        <h2>Utilisateurs</h2>
    </x-slot>

    @php
        $filtres = [
            ['label' => 'Tous', 'role' => null, 'total' => $counts->sum()],
            ['label' => 'Administrateurs', 'role' => \App\Models\User::ROLE_ADMIN, 'total' => $counts[\App\Models\User::ROLE_ADMIN] ?? 0],
            ['label' => 'Managers', 'role' => \App\Models\User::ROLE_MANAGER, 'total' => $counts[\App\Models\User::ROLE_MANAGER] ?? 0],
            ['label' => 'Employés', 'role' => \App\Models\User::ROLE_EMPLOYEE, 'total' => $counts[\App\Models\User::ROLE_EMPLOYEE] ?? 0],
        ];

        $btn = 'inline-flex h-8 w-8 items-center justify-center rounded-lg transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400';
    @endphp

    <div class="mx-auto max-w-7xl" x-data="{ q: '' }">

        <x-page-header title="Gestion des utilisateurs" current="Utilisateurs">
            <x-slot name="actions">
                <a href="{{ route('users.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-indigo-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-indigo-400">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
                    Nouvel utilisateur
                </a>
            </x-slot>
        </x-page-header>

        {{-- Recherche et filtres par rôle --}}
        <div class="mb-6 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60 md:flex-row md:items-center">
            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="search" x-model="q" placeholder="Rechercher par nom, email ou employé lié..."
                       class="w-full rounded-xl border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder-slate-500">
            </div>

            <div class="inline-flex max-w-full gap-1 overflow-x-auto rounded-xl border border-slate-200 bg-slate-50 p-1 dark:border-slate-700 dark:bg-slate-900">
                @foreach ($filtres as $filtre)
                    @php $actif = $roleFilter === $filtre['role']; @endphp
                    <a href="{{ $filtre['role'] ? route('users.index', ['role' => $filtre['role']]) : route('users.index') }}"
                       class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium transition-colors {{ $actif ? 'bg-indigo-500 text-white' : 'text-slate-600 hover:bg-white hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        {{ $filtre['label'] }}
                        <span class="rounded-full px-1.5 text-xs {{ $actif ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600 dark:bg-slate-700 dark:text-slate-300' }}">{{ $filtre['total'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
            <div class="border-b border-slate-100 px-6 py-4 dark:border-slate-700/50">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Total : <span class="font-semibold text-slate-900 dark:text-white">{{ $users->count() }}</span> utilisateur(s) affiché(s)
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Utilisateur</th>
                            <th class="px-6 py-4">E-mail</th>
                            <th class="px-6 py-4">Rôle</th>
                            <th class="px-6 py-4">Profil employé lié</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse ($users as $user)
                            @php
                                $initiales = collect(explode(' ', trim($user->name)))
                                    ->filter()
                                    ->map(fn ($mot) => mb_substr($mot, 0, 1))
                                    ->take(2)
                                    ->implode('');
                                $initiales = mb_strtoupper($initiales) ?: '?';

                                [$pilule, $point] = match ($user->role) {
                                    \App\Models\User::ROLE_ADMIN => ['bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20', 'bg-rose-500'],
                                    \App\Models\User::ROLE_MANAGER => ['bg-indigo-50 text-indigo-700 ring-indigo-600/20 dark:bg-indigo-500/10 dark:text-indigo-300 dark:ring-indigo-400/20', 'bg-indigo-500'],
                                    default => ['bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-400/20', 'bg-emerald-500'],
                                };

                                $recherche = mb_strtolower(trim($user->name . ' ' . $user->email . ' ' . $user->roleLabel() . ' ' . ($user->employee ? $user->employee->prenom . ' ' . $user->employee->nom . ' ' . $user->employee->matricule : '')));
                            @endphp

                            <tr data-search="{{ $recherche }}"
                                x-show="q === '' || $el.dataset.search.includes(q.toLowerCase())"
                                class="transition-colors hover:bg-slate-50 dark:hover:bg-slate-700/30">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-400 text-xs font-bold text-slate-900">{{ $initiales }}</span>
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-slate-900 dark:text-white">
                                                {{ $user->name }}
                                                @if ($user->id === auth()->id())
                                                    <span class="ml-1.5 rounded bg-slate-200 px-1.5 py-0.5 text-[10px] font-medium text-slate-600 dark:bg-slate-700 dark:text-slate-300">Vous</span>
                                                @endif
                                            </p>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">ID : {{ $user->id }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">{{ $user->email }}</td>

                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $pilule }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $point }}"></span>
                                        {{ $user->roleLabel() }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    @if ($user->employee)
                                        <span class="font-medium text-slate-800 dark:text-slate-200">{{ $user->employee->prenom }} {{ $user->employee->nom }}</span>
                                        <span class="ml-1 rounded bg-slate-100 px-1.5 py-0.5 font-mono text-xs text-slate-600 dark:bg-slate-900 dark:text-slate-400">{{ $user->employee->matricule }}</span>
                                    @else
                                        <span class="text-xs text-slate-400 dark:text-slate-500">Non lié</span>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('users.edit', $user->id) }}" title="Modifier" aria-label="Modifier l'utilisateur"
                                           class="{{ $btn }} bg-amber-400 text-slate-900 hover:bg-amber-300">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                        </a>

                                        @if ($user->id !== auth()->id())
                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                                  onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Supprimer" aria-label="Supprimer l'utilisateur"
                                                        class="{{ $btn }} bg-red-500 text-white hover:bg-red-400">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-500 dark:text-slate-400">
                                    Aucun utilisateur trouvé.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
