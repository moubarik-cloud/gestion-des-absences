@php
    $currentUser = Auth::user();
    $canManage = $currentUser->hasRole(\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_MANAGER);
    $isAdmin = $currentUser->isAdmin();

    $pendingCount = $canManage
        ? \App\Models\Absence::where('statut', 'en_attente')->count()
        : 0;
    $onPending = request()->routeIs('absences.index') && request('statut') === 'en_attente';

    $navInitials = collect(explode(' ', trim($currentUser->name)))
        ->filter()
        ->map(fn ($mot) => mb_substr($mot, 0, 1))
        ->take(2)
        ->implode('');

    $mainItems = [
        [
            'label' => 'Tableau de bord',
            'href' => route('dashboard'),
            'active' => request()->routeIs('dashboard'),
            'icon' => '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>',
        ],
        [
            'label' => $canManage ? 'Absences' : 'Mes absences',
            'href' => route('absences.index'),
            'active' => request()->routeIs('absences.*') && ! $onPending,
            'icon' => '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>',
        ],
        [
            'label' => 'Calendrier',
            'href' => route('calendar.index'),
            'active' => request()->routeIs('calendar.*'),
            'icon' => '<rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/>',
        ],
    ];

    if ($canManage) {
        $mainItems[] = [
            'label' => 'Demandes à valider',
            'href' => route('absences.index', ['statut' => 'en_attente']),
            'active' => $onPending,
            'badge' => $pendingCount,
            'icon' => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
        ];
    }

    $groups = ['' => $mainItems];

    if ($canManage) {
        $groups['Équipe et temps'] = [
            [
                'label' => 'Employés',
                'href' => route('employees.index'),
                'active' => request()->routeIs('employees.*'),
                'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
            ],
            [
                'label' => 'Shifts & horaires',
                'href' => route('shifts.index'),
                'active' => request()->routeIs('shifts.*'),
                'icon' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
            ],
            [
                'label' => 'Pointage',
                'href' => route('attendances.index'),
                'active' => request()->routeIs('attendances.index'),
                'icon' => '<rect width="8" height="4" x="8" y="2" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
            ],
            [
                'label' => 'Historique',
                'href' => route('attendances.historique'),
                'active' => request()->routeIs('attendances.historique'),
                'icon' => '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/>',
            ],
        ];
    }

    $accountItems = [];

    if ($isAdmin) {
        $accountItems[] = [
            'label' => 'Utilisateurs',
            'href' => route('users.index'),
            'active' => request()->routeIs('users.*'),
            'icon' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>',
        ];
        $accountItems[] = [
            'label' => 'Départements',
            'href' => route('departments.index'),
            'active' => request()->routeIs('departments.*'),
            'icon' => '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/>',
        ];
        $accountItems[] = [
            'label' => 'Types d\'absence',
            'href' => route('absence-types.index'),
            'active' => request()->routeIs('absence-types.*'),
            'icon' => '<path d="M12 2H2v10l9.29 9.29a1 1 0 0 0 1.42 0l8.58-8.58a1 1 0 0 0 0-1.42Z"/><path d="M7 7h.01"/>',
        ];
    }

    $accountItems[] = [
        'label' => 'Profil',
        'href' => route('profile.edit'),
        'active' => request()->routeIs('profile.*'),
        'icon' => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
    ];

    $groups['Compte'] = $accountItems;
@endphp

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-slate-200 bg-white transition-transform duration-300 ease-in-out dark:border-slate-800 dark:bg-slate-950 lg:translate-x-0">

    {{-- Carte logo --}}
    <div class="mx-3 mt-4 flex items-center gap-3 rounded-xl bg-slate-100 p-3 dark:bg-slate-900">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 flex-1 items-center gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-500 text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
            </span>
            <span class="min-w-0">
                <span class="block truncate text-[15px] font-bold leading-tight text-slate-900 dark:text-white">Gestion d'Absence</span>
                <span class="block text-xs text-slate-500 dark:text-slate-400">Dashboard RH</span>
            </span>
        </a>

        <button type="button" @click="sidebarOpen = false"
                class="rounded-lg p-1.5 text-slate-400 transition-colors hover:bg-slate-200 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-white lg:hidden"
                aria-label="Fermer le menu">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
    </div>

    {{-- Liens --}}
    <nav class="flex-1 space-y-4 overflow-y-auto px-3 py-5">
        @foreach ($groups as $title => $items)
            @if (! $loop->first)
                <div class="border-t border-slate-200 dark:border-slate-800"></div>
            @endif

            <div>
                @if ($title !== '')
                    <p class="mb-2 px-3 text-xs font-semibold text-slate-400 dark:text-slate-500">{{ $title }}</p>
                @endif

                <ul class="space-y-0.5">
                    @foreach ($items as $item)
                        <li>
                            <a href="{{ $item['href'] }}"
                               @if ($item['active']) aria-current="page" @endif
                               class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ $item['active'] ? 'bg-indigo-50 text-indigo-700 dark:bg-slate-800 dark:text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800/60 dark:hover:text-white' }}">
                                <svg class="h-5 w-5 shrink-0 {{ $item['active'] ? 'text-indigo-600 dark:text-indigo-400' : 'text-slate-400 group-hover:text-slate-600 dark:text-slate-500 dark:group-hover:text-slate-300' }}"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['icon'] !!}</svg>

                                <span class="flex-1 truncate">{{ $item['label'] }}</span>

                                @if (($item['badge'] ?? 0) > 0)
                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-semibold text-amber-700 dark:bg-amber-500/15 dark:text-amber-400">{{ $item['badge'] }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    {{-- Bascule de thème --}}
    <div class="px-3">
        <button type="button" @click="toggleTheme()"
                class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800/60 dark:hover:text-white">
            <svg class="hidden h-5 w-5 shrink-0 text-slate-500 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
            <svg class="block h-5 w-5 shrink-0 text-slate-400 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
            <span class="hidden dark:inline">Passer en mode clair</span>
            <span class="dark:hidden">Passer en mode sombre</span>
        </button>
    </div>

    {{-- Carte utilisateur --}}
    <div class="m-3 flex items-center gap-3 rounded-xl bg-slate-100 p-3 dark:bg-slate-900">
        <span class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-500 text-xs font-semibold text-white">
            {{ mb_strtoupper($navInitials) }}
            <span class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full border-2 border-slate-100 bg-emerald-500 dark:border-slate-900"></span>
        </span>
        <div class="min-w-0">
            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $currentUser->name }}</p>
            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $currentUser->roleLabel() }}</p>
        </div>
    </div>
</aside>
