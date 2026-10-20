@props(['header' => null])

<div class="min-h-screen bg-slate-50">
    @include('layouts.navigation')

    @isset($header)
        <header class="border-b border-slate-200 bg-white lg:ml-72">
            <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endisset

    <main class="lg:ml-72">
        {{ $slot }}
    </main>
</div>
