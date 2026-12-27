<x-app-layout>
    <x-slot name="header">
        <h2>{{ request('statut') === 'en_attente' ? 'Demandes à valider' : ($canManage ? 'Absences' : 'Mes absences') }}</h2>
    </x-slot>

    @php
        $filtres = [
            ['label' => 'Toutes', 'statut' => null, 'total' => $counts->sum()],
            ['label' => 'En attente', 'statut' => 'en_attente', 'total' => $counts['en_attente'] ?? 0],
            ['label' => 'Approuvées', 'statut' => 'approuve', 'total' => $counts['approuve'] ?? 0],
            ['label' => 'Refusées', 'statut' => 'refuse', 'total' => $counts['refuse'] ?? 0],
        ];

        $btn = 'inline-flex h-8 w-8 items-center justify-center rounded-lg transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400';
    @endphp

    <div class="mx-auto max-w-7xl" x-data="{ rejectModal: false, rejectUrl: '', rejectEmployee: '' }">

        <x-page-header
            :title="request('statut') === 'en_attente' ? 'Demandes à valider' : ($canManage ? 'Gestion des absences' : 'Mes absences')"
            :current="request('statut') === 'en_attente' ? 'Demandes à valider' : ($canManage ? 'Absences' : 'Mes absences')">
            <x-slot name="actions">
                <a href="{{ route('calendar.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                    Calendrier
                </a>
                @if ($canManage)
                    <a href="{{ route('exports.absences', request()->query()) }}"
                       class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                        Export CSV
                    </a>
                @endif
            </x-slot>
        </x-page-header>

        @if (! $canManage && ! $linkedEmployee)
            <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">
                Votre compte n'est pas encore lié à un profil employé. Contactez un administrateur pour soumettre et suivre vos demandes d'absence.
            </div>
        @endif

        {{-- Onglets de statut --}}
        <div class="mb-4 inline-flex max-w-full gap-1 overflow-x-auto rounded-xl border border-slate-200 bg-white p-1 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
            @foreach ($filtres as $filtre)
                @php $actif = request('statut') === $filtre['statut']; @endphp
                <a href="{{ $filtre['statut'] ? route('absences.index', array_merge(request()->except('page', 'statut'), ['statut' => $filtre['statut']])) : route('absences.index', request()->except('page', 'statut')) }}"
                   class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium transition-colors {{ $actif ? 'bg-indigo-500 text-white' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-700 dark:hover:text-white' }}">
                    {{ $filtre['label'] }}
                    <span class="rounded-full px-1.5 text-xs {{ $actif ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600 dark:bg-slate-700 dark:text-slate-300' }}">{{ $filtre['total'] }}</span>
                </a>
            @endforeach
        </div>

        {{-- Filtres avancés --}}
        <form method="GET" action="{{ route('absences.index') }}"
              class="mb-6 grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60 md:grid-cols-6">
            @if (request('statut'))
                <input type="hidden" name="statut" value="{{ request('statut') }}">
            @endif

            <input type="search" name="q" value="{{ $search }}" placeholder="Employé, matricule ou motif..."
                   class="rounded-xl border-slate-200 bg-slate-50 py-2 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 {{ $canManage ? 'md:col-span-2' : 'md:col-span-2' }}">

            <select name="absence_type_id"
                    class="rounded-xl border-slate-200 bg-slate-50 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                <option value="">Tous les types</option>
                @foreach ($absenceTypes as $type)
                    <option value="{{ $type->id }}" @selected((string) request('absence_type_id') === (string) $type->id)>{{ $type->nom }}</option>
                @endforeach
            </select>

            @if ($canManage)
                <select name="department_id"
                        class="rounded-xl border-slate-200 bg-slate-50 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    <option value="">Tous départements</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" @selected((string) request('department_id') === (string) $department->id)>{{ $department->nom }}</option>
                    @endforeach
                </select>
            @endif

            <input type="date" name="date_debut" value="{{ request('date_debut') }}" title="À partir du"
                   class="rounded-xl border-slate-200 bg-slate-50 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">

            <div class="flex gap-2">
                <input type="date" name="date_fin" value="{{ request('date_fin') }}" title="Jusqu'au"
                       class="min-w-0 flex-1 rounded-xl border-slate-200 bg-slate-50 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                <button type="submit" class="rounded-xl bg-indigo-500 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-400">OK</button>
            </div>
        </form>

        {{-- Tableau des absences --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Employé</th>
                            <th class="px-6 py-4">Dates & durée</th>
                            <th class="px-6 py-4">Type & motif</th>
                            <th class="px-6 py-4">Justificatif</th>
                            <th class="px-6 py-4">Statut</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse ($absences as $absence)
                            @php
                                $employe = $absence->employee;
                                $initiales = mb_strtoupper(mb_substr($employe->prenom ?? '', 0, 1) . mb_substr($employe->nom ?? '', 0, 1)) ?: '?';
                                $debut = \Carbon\Carbon::parse($absence->date_debut);
                                $fin = \Carbon\Carbon::parse($absence->date_fin);
                                $jours = $absence->durationDays();
                                $statut = strtolower($absence->statut ?? 'en_attente');

                                [$libelle, $pilule, $point] = match ($statut) {
                                    'approuve', 'approuvée', 'validée' => ['Approuvée', 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-400/20', 'bg-emerald-500'],
                                    'refuse', 'refusée', 'rejetée' => ['Refusée', 'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20', 'bg-rose-500'],
                                    default => ['En attente', 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20', 'bg-amber-500'],
                                };
                            @endphp

                            <tr class="transition-colors hover:bg-slate-50 dark:hover:bg-slate-700/30">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-400 text-xs font-bold text-slate-900">{{ $initiales }}</span>
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-slate-900 dark:text-white">{{ $employe?->prenom }} {{ $employe?->nom ?? 'Employé supprimé' }}</p>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $employe?->department?->nom ?? $employe?->shift?->nom ?? $employe?->matricule }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    <p class="font-medium text-slate-700 dark:text-slate-200">{{ $debut->format('d/m/Y') }} – {{ $fin->format('d/m/Y') }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $jours }} {{ $jours > 1 ? 'jours' : 'jour' }}</p>
                                </td>

                                <td class="max-w-xs px-6 py-4">
                                    @if ($absence->absenceType)
                                        <span class="mb-1 inline-flex rounded-full px-2 py-0.5 text-[11px] font-medium ring-1 ring-inset {{ $absence->absenceType->badgeClasses() }}">{{ $absence->absenceType->nom }}</span>
                                    @endif
                                    <p class="truncate text-slate-700 dark:text-slate-200">{{ $absence->motif }}</p>
                                    @if ($absence->motif_refus)
                                        <p class="truncate text-xs text-rose-500">Refus : {{ $absence->motif_refus }}</p>
                                    @endif
                                </td>

                                <td class="whitespace-nowrap px-6 py-4">
                                    @if ($absence->justificatif_path)
                                        <a href="{{ route('absences.proof', $absence->id) }}"
                                           class="inline-flex items-center gap-1 rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-600 hover:bg-indigo-100 dark:bg-indigo-500/10 dark:text-indigo-300">
                                            Télécharger
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400">—</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $pilule }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $point }}"></span>
                                        {{ $libelle }}
                                    </span>
                                    @if ($absence->validator)
                                        <p class="mt-0.5 text-[11px] text-slate-400">par {{ $absence->validator->name }}</p>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if ($canManage && $libelle === 'En attente')
                                            <form action="{{ route('absences.approve', $absence->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" title="Valider" aria-label="Valider la demande"
                                                        class="{{ $btn }} bg-emerald-500/15 text-emerald-600 hover:bg-emerald-500 hover:text-white dark:text-emerald-400 dark:hover:text-white">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                                </button>
                                            </form>

                                            <button type="button"
                                                    @click="rejectModal = true; rejectUrl = '{{ route('absences.reject', $absence->id) }}'; rejectEmployee = '{{ addslashes(trim(($employe->prenom ?? '') . ' ' . ($employe->nom ?? ''))) }}'"
                                                    title="Refuser" aria-label="Refuser la demande"
                                                    class="{{ $btn }} bg-orange-500/15 text-orange-600 hover:bg-orange-500 hover:text-white dark:text-orange-400 dark:hover:text-white">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                            </button>
                                        @endif

                                        @if ($canManage || $libelle === 'En attente')
                                            <a href="{{ route('absences.edit', $absence->id) }}" title="Modifier" aria-label="Modifier l'absence"
                                               class="{{ $btn }} bg-amber-400 text-slate-900 hover:bg-amber-300">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                            </a>

                                            <form action="{{ route('absences.destroy', $absence->id) }}" method="POST"
                                                  onsubmit="return confirm('Supprimer cette absence ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Supprimer" aria-label="Supprimer l'absence"
                                                        class="{{ $btn }} bg-red-500 text-white hover:bg-red-400">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400 dark:text-slate-500">Traitée</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-14 text-center text-slate-500 dark:text-slate-400">
                                    Aucune absence à afficher.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($absences->hasPages())
                <div class="border-t border-slate-100 px-6 py-4 dark:border-slate-700/50">
                    {{ $absences->links() }}
                </div>
            @endif
        </div>

        {{-- Modale de refus avec motif --}}
        <div x-show="rejectModal" x-cloak @keydown.escape.window="rejectModal = false"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4">
            <div @click.outside="rejectModal = false"
                 class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-700 dark:bg-slate-900">
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Refuser la demande</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Employé : <span class="font-semibold text-slate-700 dark:text-slate-200" x-text="rejectEmployee"></span></p>

                <form :action="rejectUrl" method="POST" class="mt-4 space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="motif_refus" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-slate-400">Motif du refus (facultatif)</label>
                        <textarea name="motif_refus" id="motif_refus" rows="3" maxlength="500"
                                  placeholder="Expliquez brièvement la raison du refus..."
                                  class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></textarea>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="rejectModal = false"
                                class="rounded-xl px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                            Annuler
                        </button>
                        <button type="submit"
                                class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-500">
                            Confirmer le refus
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
