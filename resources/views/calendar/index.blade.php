<x-app-layout>
    <x-slot name="header">
        <h2>Calendrier des absences</h2>
    </x-slot>

    @php
        $prevMonth = $currentMonth->copy()->subMonth()->format('Y-m');
        $nextMonth = $currentMonth->copy()->addMonth()->format('Y-m');
        $weekdays = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
    @endphp

    <div class="mx-auto max-w-7xl space-y-6">

        <x-page-header title="Calendrier des absences" current="Calendrier">
            <x-slot name="actions">
                <a href="{{ route('calendar.index', array_filter(['month' => $prevMonth, 'department_id' => $departmentId])) }}"
                   class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                    ←
                </a>
                <span class="min-w-[10rem] rounded-xl bg-indigo-500 px-4 py-2 text-center text-sm font-semibold text-white first-letter:uppercase">
                    {{ $currentMonth->locale('fr')->translatedFormat('F Y') }}
                </span>
                <a href="{{ route('calendar.index', array_filter(['month' => $nextMonth, 'department_id' => $departmentId])) }}"
                   class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                    →
                </a>
            </x-slot>
        </x-page-header>

        @if ($canManage && $departments->isNotEmpty())
            <form method="GET" action="{{ route('calendar.index') }}" class="flex flex-wrap items-center gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
                <input type="hidden" name="month" value="{{ $currentMonth->format('Y-m') }}">
                <label for="department_id" class="text-xs font-semibold uppercase tracking-wider text-slate-400">Département</label>
                <select name="department_id" id="department_id" onchange="this.form.submit()"
                        class="rounded-xl border-slate-200 bg-slate-50 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                    <option value="">Tous les départements</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected((string) $departmentId === (string) $department->id)>{{ $department->nom }}</option>
                    @endforeach
                </select>
            </form>
        @endif

        @if (! $canManage && ! $linkedEmployee)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">
                Votre compte n'est pas encore lié à un profil employé.
            </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
            <div class="grid grid-cols-7 border-b border-slate-200 bg-slate-50 text-center text-xs font-semibold uppercase tracking-wider text-slate-500 dark:border-slate-700 dark:bg-slate-900/60 dark:text-slate-400">
                @foreach ($weekdays as $dayName)
                    <div class="py-3">{{ $dayName }}</div>
                @endforeach
            </div>

            <div class="grid grid-cols-7 divide-x divide-y divide-slate-100 dark:divide-slate-700/50">
                @foreach ($days as $day)
                    @php
                        $key = $day->toDateString();
                        $inMonth = $day->month === $currentMonth->month;
                        $isToday = $day->isToday();
                        $dayAbsences = $absencesByDay[$key] ?? [];
                    @endphp
                    <div class="min-h-[7rem] p-2 {{ $inMonth ? '' : 'bg-slate-50/70 opacity-50 dark:bg-slate-900/30' }}">
                        <div class="mb-1 flex justify-end">
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full text-xs font-semibold {{ $isToday ? 'bg-indigo-500 text-white' : 'text-slate-600 dark:text-slate-300' }}">
                                {{ $day->day }}
                            </span>
                        </div>
                        <div class="space-y-1">
                            @foreach (array_slice($dayAbsences, 0, 3) as $absence)
                                @php
                                    $classes = $absence->absenceType
                                        ? $absence->absenceType->calendarClasses()
                                        : ($absence->statut === 'approuve'
                                            ? 'bg-emerald-500/15 text-emerald-700 border-emerald-500/30 dark:text-emerald-300'
                                            : 'bg-amber-500/15 text-amber-700 border-amber-500/30 dark:text-amber-300');
                                @endphp
                                <div title="{{ $absence->employee?->prenom }} {{ $absence->employee?->nom }} — {{ $absence->motif }} ({{ $absence->statusLabel() }})"
                                     class="truncate rounded-md border px-1.5 py-0.5 text-[11px] font-medium {{ $classes }}">
                                    {{ $absence->statut === 'en_attente' ? '• ' : '' }}{{ $absence->employee?->prenom }} {{ $absence->employee?->nom }}
                                </div>
                            @endforeach
                            @if (count($dayAbsences) > 3)
                                <p class="px-1 text-[10px] font-semibold text-slate-400">+{{ count($dayAbsences) - 3 }} autre(s)</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <p class="text-xs text-slate-500 dark:text-slate-400">
            • Les demandes marquées d'un point sont encore <strong>en attente</strong>. Les demandes refusées ne sont pas affichées.
        </p>

    </div>
</x-app-layout>
