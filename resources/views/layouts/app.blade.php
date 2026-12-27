<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', "Gestion d'Absence") }}</title>

    {{-- Thème : sombre par défaut, clair si l'utilisateur l'a choisi (appliqué avant l'affichage) --}}
    <script>
        (function () {
            try {
                if (localStorage.getItem('theme') !== 'light') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-50 text-slate-800 dark:bg-slate-900 dark:text-slate-200">
    @php
        $initials = collect(explode(' ', trim(Auth::user()->name)))
            ->filter()
            ->map(fn ($mot) => mb_substr($mot, 0, 1))
            ->take(2)
            ->implode('');
    @endphp

    <div x-data="{ sidebarOpen: false, dark: document.documentElement.classList.contains('dark'), toggleTheme() { this.dark = ! this.dark; document.documentElement.classList.toggle('dark', this.dark); try { localStorage.setItem('theme', this.dark ? 'dark' : 'light'); } catch (e) {} } }"
         @keydown.escape.window="sidebarOpen = false"
         class="min-h-screen">

        {{-- Voile derrière la sidebar (mobile) --}}
        <div @click="sidebarOpen = false"
             :class="sidebarOpen ? 'opacity-100' : 'pointer-events-none opacity-0'"
             class="fixed inset-0 z-40 bg-slate-950/60 transition-opacity duration-300 lg:hidden"></div>

        {{-- Sidebar --}}
        @include('layouts.navigation')

        <div class="lg:pl-64">

            {{-- Topbar --}}
            <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/80 px-4 backdrop-blur dark:border-slate-800 dark:bg-slate-900/80 sm:px-6 lg:px-8">

                {{-- Bouton menu (mobile) --}}
                <button type="button" @click="sidebarOpen = true"
                        class="-ml-1 inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white lg:hidden"
                        aria-label="Ouvrir le menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                </button>

                {{-- Section en cours : le titre vient du slot "header" de chaque page --}}
                <div class="min-w-0 flex-1 truncate text-sm font-semibold text-slate-700 dark:text-slate-200 [&_h2]:truncate [&_h2]:text-sm [&_h2]:font-semibold [&_h2]:leading-5 [&_h2]:text-slate-700 dark:[&_h2]:text-slate-200">
                    {{ $header ?? "Gestion d'Absence" }}
                </div>

                {{-- Notifications --}}
                @php
                    $unreadNotifications = Auth::user()->unreadNotifications()->limit(5)->get();
                    $unreadCount = Auth::user()->unreadNotifications()->count();
                @endphp
                <div class="relative" x-data="{ open: false }">
                    <button type="button" @click="open = !open"
                            class="relative inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-700 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white"
                            aria-label="Notifications">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                        @if ($unreadCount > 0)
                            <span class="absolute right-1 top-1 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                        @endif
                    </button>

                    <div x-show="open" x-cloak @click.outside="open = false"
                         class="absolute right-0 mt-2 w-80 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900">
                        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3 dark:border-slate-800">
                            <p class="text-sm font-bold text-slate-900 dark:text-white">Notifications</p>
                            @if ($unreadCount > 0)
                                <form action="{{ route('notifications.readAll') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold text-indigo-600 hover:underline dark:text-indigo-400">Tout lire</button>
                                </form>
                            @endif
                        </div>
                        <div class="max-h-80 divide-y divide-slate-100 overflow-y-auto dark:divide-slate-800">
                            @forelse ($unreadNotifications as $notif)
                                <form action="{{ route('notifications.read', $notif->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="block w-full px-4 py-3 text-left transition-colors hover:bg-slate-50 dark:hover:bg-slate-800">
                                        <p class="text-xs font-semibold text-slate-900 dark:text-white">{{ $notif->data['title'] ?? 'Notification' }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ $notif->data['message'] ?? '' }}</p>
                                    </button>
                                </form>
                            @empty
                                <p class="px-4 py-6 text-center text-xs text-slate-400">Aucune nouvelle notification.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Bascule thème clair / sombre --}}
                <button type="button" @click="toggleTheme()"
                        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-500 transition-colors hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white"
                        aria-label="Changer de thème" title="Changer de thème">
                    <svg class="hidden h-5 w-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                    <svg class="block h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                </button>

                {{-- Action rapide --}}
                <a href="{{ route('absences.create') }}"
                   class="inline-flex h-9 shrink-0 items-center gap-2 rounded-lg bg-indigo-500 px-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-indigo-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900 sm:px-4">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                    <span class="sr-only sm:not-sr-only">Nouvelle demande d'absence</span>
                </a>

                {{-- Profil --}}
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button"
                                class="flex items-center gap-2 rounded-full py-1 pl-1 pr-2 text-sm transition-colors hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 dark:hover:bg-slate-800">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-500 text-xs font-semibold text-white">{{ mb_strtoupper($initials) }}</span>
                            <span class="hidden max-w-[10rem] truncate font-medium text-slate-700 dark:text-slate-200 md:block">{{ Auth::user()->name }}</span>
                            <svg class="hidden h-4 w-4 text-slate-400 md:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="border-b border-slate-100 px-4 py-2 dark:border-slate-700">
                            <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ Auth::user()->email }}</p>
                            <p class="mt-0.5 text-[11px] font-semibold text-indigo-600 dark:text-indigo-400">{{ Auth::user()->roleLabel() }}</p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">Mon profil</x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Se déconnecter
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </header>

            {{-- Contenu de la page --}}
            <main class="p-4 sm:p-6 lg:p-8">

                {{-- Alerte de succès (disparition auto après 4 secondes) --}}
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 4000)"
                         class="mb-6 flex items-center justify-between rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800 shadow-sm dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300">
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600 dark:bg-emerald-500/20 dark:text-emerald-300">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            </span>
                            <span class="text-sm font-medium">{{ session('success') }}</span>
                        </div>
                        <button type="button" @click="show = false" class="rounded-md p-1 text-emerald-500 transition-colors hover:text-emerald-700 dark:hover:text-emerald-200" aria-label="Fermer">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                        </button>
                    </div>
                @endif

                {{-- Alerte d'erreur --}}
                @if (session('error'))
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="mb-6 flex items-center justify-between rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800 shadow-sm dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300">
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-100 text-rose-600 dark:bg-rose-500/20 dark:text-rose-300">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                            </span>
                            <span class="text-sm font-medium">{{ session('error') }}</span>
                        </div>
                        <button type="button" @click="show = false" class="rounded-md p-1 text-rose-500 transition-colors hover:text-rose-700 dark:hover:text-rose-200" aria-label="Fermer">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                        </button>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
