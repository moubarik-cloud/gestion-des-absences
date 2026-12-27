<x-app-layout>
    <x-slot name="header">
        <h2>Tableau de bord</h2>
    </x-slot>

    @php
        $carte = 'rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60';

        // Anneau : taux de présence et d'absence sur la période
        $parts = [
            'presence' => ['label' => 'Présence', 'valeur' => $periodPresent, 'taux' => $periodPresenceRate, 'bar' => 'bg-teal-400', 'stroke' => 'stroke-teal-400'],
            'absence' => ['label' => 'Absence', 'valeur' => $periodAbsent, 'taux' => $periodAbsenceRate, 'bar' => 'bg-fuchsia-500', 'stroke' => 'stroke-fuchsia-500'],
        ];
        $offset = 0;
    @endphp

    <div class="mx-auto max-w-7xl">

        <x-page-header title="Tableau de bord">
            <x-slot name="actions">
                <div class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-right dark:border-slate-700/50 dark:bg-slate-800/60">
                    <p class="text-xs text-slate-500 dark:text-slate-400">Aujourd'hui</p>
                    <p class="text-sm font-bold text-slate-900 first-letter:uppercase dark:text-white">{{ \Carbon\Carbon::parse($date)->locale('fr')->translatedFormat('l j F Y') }}</p>
                </div>
            </x-slot>
        </x-page-header>

        <div class="space-y-6">

            {{-- Cartes KPI --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- Employés --}}
                <div class="flex items-center justify-between gap-3 rounded-2xl bg-indigo-400 p-5 shadow-sm">
                    <div>
                        <p class="text-sm font-medium text-slate-900/70">Employés</p>
                        <p class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900">{{ $totalEmployees }}</p>
                        <a href="{{ route('employees.index') }}"
                           class="mt-2 inline-block text-xs font-semibold text-slate-900/80 underline-offset-2 transition-colors hover:text-slate-900 hover:underline">Voir les employés</a>
                    </div>
                    <svg class="h-10 w-10 shrink-0 text-slate-900/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>

                {{-- Présents aujourd'hui --}}
                <div class="flex items-center justify-between gap-3 rounded-2xl bg-teal-400 p-5 shadow-sm">
                    <div>
                        <p class="text-sm font-medium text-slate-900/70">Présents aujourd'hui</p>
                        <p class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900">{{ $present + $retard }}</p>
                        <p class="mt-2 text-xs font-semibold text-slate-900/80">
                            @if ($present + $retard + $absent + $enConge > 0)
                                {{ $presencePercentage }} % · dont {{ $retard }} retard(s)
                            @else
                                Aucun pointage aujourd'hui
                            @endif
                        </p>
                    </div>
                    <svg class="h-10 w-10 shrink-0 text-slate-900/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>
                </div>

                {{-- Absents aujourd'hui --}}
                <div class="flex items-center justify-between gap-3 rounded-2xl bg-fuchsia-500 p-5 shadow-sm">
                    <div>
                        <p class="text-sm font-medium text-slate-900/70">Absents aujourd'hui</p>
                        <p class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900">{{ $absent + $enConge }}</p>
                        <p class="mt-2 text-xs font-semibold text-slate-900/80">
                            @if ($present + $retard + $absent + $enConge > 0)
                                {{ $absencePercentage }} % · dont {{ $enConge }} en congé
                            @else
                                Aucun pointage aujourd'hui
                            @endif
                        </p>
                    </div>
                    <svg class="h-10 w-10 shrink-0 text-slate-900/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="17" x2="22" y1="8" y2="13"/><line x1="22" x2="17" y1="8" y2="13"/></svg>
                </div>

                {{-- Shifts --}}
                <div class="flex items-center justify-between gap-3 rounded-2xl border border-slate-800 bg-slate-900 p-5 shadow-sm dark:border-slate-700/50 dark:bg-slate-800">
                    <div>
                        <p class="text-sm font-medium text-slate-300">Shifts</p>
                        <p class="mt-1 text-3xl font-extrabold tracking-tight text-white">{{ $totalShifts }}</p>
                        <a href="{{ route('shifts.index') }}"
                           class="mt-2 inline-block text-xs font-semibold text-slate-300 underline-offset-2 transition-colors hover:text-white hover:underline">Voir les shifts</a>
                    </div>
                    <svg class="h-10 w-10 shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
            </div>

            {{-- Graphiques --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- Anneau : taux de présence et d'absence du dernier mois --}}
                <div class="{{ $carte }}">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Taux de présence et d'absence</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Dernier mois ({{ $periodDays }} derniers jours)</p>

                    <div class="relative mx-auto mt-6 h-48 w-48">
                        <svg viewBox="0 0 36 36" class="h-full w-full -rotate-90">
                            <circle cx="18" cy="18" r="15.9155" fill="none" stroke-width="5" class="stroke-slate-100 dark:stroke-slate-700"/>
                            @foreach ($parts as $part)
                                @if ($part['taux'] > 0)
                                    <circle cx="18" cy="18" r="15.9155" fill="none" stroke-width="5"
                                            class="{{ $part['stroke'] }}"
                                            stroke-dasharray="{{ $part['taux'] }} {{ round(100 - $part['taux'], 2) }}"
                                            stroke-dashoffset="{{ round(-$offset, 2) }}"/>
                                    @php $offset += $part['taux']; @endphp
                                @endif
                            @endforeach
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            @if ($periodTotal > 0)
                                <span class="text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ $periodPresenceRate }} %</span>
                                <span class="text-xs text-slate-500 dark:text-slate-400">de présence</span>
                            @else
                                <span class="px-6 text-center text-xs text-slate-500 dark:text-slate-400">Aucun pointage sur la période</span>
                            @endif
                        </div>
                    </div>

                    <ul class="mt-6 space-y-2 text-sm">
                        @foreach ($parts as $part)
                            <li class="flex items-center justify-between">
                                <span class="inline-flex items-center gap-2 text-slate-600 dark:text-slate-300">
                                    <span class="h-2.5 w-2.5 rounded-full {{ $part['bar'] }}"></span>{{ $part['label'] }}
                                </span>
                                <span class="font-semibold text-slate-900 dark:text-white">
                                    {{ $part['taux'] }} %
                                    <span class="font-normal text-slate-400 dark:text-slate-500">({{ $part['valeur'] }})</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Histogramme : présences et absences par groupe --}}
                <div class="{{ $carte }} lg:col-span-2">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white">Présences et absences par groupe</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400">Pointages des {{ $periodDays }} derniers jours, groupés par département</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-4 text-xs text-slate-600 dark:text-slate-300">
                            <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-teal-400"></span>Présents</span>
                            <span class="inline-flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-fuchsia-500"></span>Absents</span>
                        </div>
                    </div>

                    @if ($groupStats->isEmpty())
                        <p class="py-16 text-center text-sm text-slate-500 dark:text-slate-400">Aucun employé enregistré.</p>
                    @else
                        <div class="mt-8 flex h-72">
                            {{-- Axe vertical --}}
                            <div class="-mt-1.5 flex w-8 shrink-0 flex-col justify-between pb-[2.125rem] pr-2 text-right text-xs text-slate-400 dark:text-slate-500">
                                @foreach ([4, 3, 2, 1, 0] as $graduation)
                                    <span class="leading-none">{{ (int) ($groupAxisMax / 4 * $graduation) }}</span>
                                @endforeach
                            </div>

                            {{-- Zone défilante horizontalement s'il y a beaucoup de groupes --}}
                            <div class="min-w-0 flex-1 overflow-x-auto">
                                <div class="relative h-full" style="width: max(100%, {{ $groupStats->count() * 5.5 }}rem)">
                                    {{-- Lignes de repère --}}
                                    <div class="absolute inset-x-0 bottom-10 top-0 flex flex-col justify-between">
                                        @foreach ([4, 3, 2, 1, 0] as $graduation)
                                            <div class="border-t border-slate-100 dark:border-slate-700/50"></div>
                                        @endforeach
                                    </div>

                                    {{-- Groupes --}}
                                    <div class="relative flex h-full">
                                        @foreach ($groupStats as $groupe)
                                            @php
                                                $totalGroupe = $groupe['presents'] + $groupe['absents'];
                                                $tauxGroupe = $totalGroupe > 0 ? round($groupe['presents'] / $totalGroupe * 100) : null;
                                                $hauteurPresents = round($groupe['presents'] / $groupAxisMax * 100, 2);
                                                $hauteurAbsents = round($groupe['absents'] / $groupAxisMax * 100, 2);
                                            @endphp

                                            <div class="flex h-full min-w-0 flex-1 flex-col"
                                                 title="{{ $groupe['label'] }} : {{ $groupe['presents'] }} présent(s), {{ $groupe['absents'] }} absent(s), {{ $groupe['employes'] }} employé(s)">
                                                <div class="relative flex-1">
                                                    <div class="absolute inset-0 flex items-end justify-center gap-1.5">
                                                        <div class="relative w-6 rounded-t-md bg-teal-400" style="height: {{ $hauteurPresents }}%">
                                                            @if ($groupe['presents'] > 0)
                                                                <span class="absolute -top-5 left-1/2 -translate-x-1/2 text-xs font-semibold text-slate-600 dark:text-slate-300">{{ $groupe['presents'] }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="relative w-6 rounded-t-md bg-fuchsia-500" style="height: {{ $hauteurAbsents }}%">
                                                            @if ($groupe['absents'] > 0)
                                                                <span class="absolute -top-5 left-1/2 -translate-x-1/2 text-xs font-semibold text-slate-600 dark:text-slate-300">{{ $groupe['absents'] }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="h-10 px-1 pt-2 text-center">
                                                    <p class="truncate text-xs font-medium text-slate-700 dark:text-slate-300">{{ $groupe['label'] }}</p>
                                                    <p class="text-[11px] text-slate-400 dark:text-slate-500">{{ $tauxGroupe !== null ? $tauxGroupe . ' % présence' : 'Aucun pointage' }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
