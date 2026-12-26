<x-app-layout>
    <x-slot name="header">
        <h2>{{ request('statut') === 'en_attente' ? 'Demandes à valider' : 'Absences' }}</h2>
    </x-slot>

    @php
        $filtres = [
            ['label' => 'Toutes', 'statut' => null, 'total' => $counts->sum()],
            ['label' => 'En attente', 'statut' => 'en_attente', 'total' => $counts['en_attente'] ?? 0],
            ['label' => 'Approuvées', 'statut' => 'approuve', 'total' => $counts['approuve'] ?? 0],
            ['label' => 'Refusées', 'statut' => 'refuse', 'total' => $counts['refuse'] ?? 0],
        ];

        // Boutons d'action carrés
        $btn = 'inline-flex h-8 w-8 items-center justify-center rounded-lg transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400';
    @endphp

    <div class="mx-auto max-w-7xl" x-data="{ q: '' }">

        <x-page-header
            :title="request('statut') === 'en_attente' ? 'Demandes à valider' : ($canManage ? 'Gestion des absences' : 'Mes absences')"
            :current="request('statut') === 'en_attente' ? 'Demandes à valider' : ($canManage ? 'Absences' : 'Mes absences')" />

        @if (! $canManage && ! $linkedEmployee)
            <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">
                Votre compte n'est pas encore lié à un profil employé. Contactez un administrateur pour soumettre et suivre vos demandes d'absence.
            </div>
        @endif

        {{-- Recherche et filtres --}}
        <div class="mb-6 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60 md:flex-row md:items-center">
            <div class="relative flex-1">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="search" x-model="q" placeholder="Rechercher par employé, matricule ou motif..."
                       class="w-full rounded-xl border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:placeholder-slate-500">
            </div>

            <div class="inline-flex max-w-full gap-1 overflow-x-auto rounded-xl border border-slate-200 bg-slate-50 p-1 dark:border-slate-700 dark:bg-slate-900">
                @foreach ($filtres as $filtre)
                    @php $actif = request('statut') === $filtre['statut']; @endphp
                    <a href="{{ $filtre['statut'] ? route('absences.index', ['statut' => $filtre['statut']]) : route('absences.index') }}"
                       class="inline-flex items-center gap-2 whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-medium transition-colors {{ $actif ? 'bg-indigo-500 text-white' : 'text-slate-600 hover:bg-white hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white' }}">
                        {{ $filtre['label'] }}
                        <span class="rounded-full px-1.5 text-xs {{ $actif ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600 dark:bg-slate-700 dark:text-slate-300' }}">{{ $filtre['total'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Tableau des absences --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Employé</th>
                            <th class="px-6 py-4">Dates et durée</th>
                            <th class="px-6 py-4">Motif</th>
                            <th class="px-6 py-4">Shift</th>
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
                                $jours = (int) $debut->diffInDays($fin) + 1;

                                $recherche = mb_strtolower(trim(($employe->prenom ?? '') . ' ' . ($employe->nom ?? '') . ' ' . ($employe->matricule ?? '') . ' ' . $absence->motif));

                                $statut = strtolower($absence->statut ?? 'en_attente');
                                [$libelle, $pilule, $point] = match ($statut) {
                                    'approuve', 'approuvée', 'validée' => ['Approuvée', 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-400/20', 'bg-emerald-500'],
                                    'refuse', 'refusée', 'rejetée' => ['Refusée', 'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-500/10 dark:text-rose-300 dark:ring-rose-400/20', 'bg-rose-500'],
                                    default => ['En attente', 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20', 'bg-amber-500'],
                                };
                            @endphp

                            <tr data-search="{{ $recherche }}"
                                x-show="q === '' || $el.dataset.search.includes(q.toLowerCase())"
                                class="transition-colors hover:bg-slate-50 dark:hover:bg-slate-700/30">
                                {{-- Employé --}}
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-400 text-xs font-bold text-slate-900">{{ $initiales }}</span>
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-slate-900 dark:text-white">
                                                {{ $absence->employee->prenom ?? '' }}
                                                {{ $absence->employee->nom ?? 'Employé supprimé' }}
                                            </p>
                                            @if ($employe?->matricule)
                                                <p class="font-mono text-xs text-slate-500 dark:text-slate-400">{{ $employe->matricule }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                {{-- Dates et durée --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <p class="font-medium text-slate-700 dark:text-slate-200">{{ $debut->format('d/m/Y') }} – {{ $fin->format('d/m/Y') }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $jours }} {{ $jours > 1 ? 'jours' : 'jour' }}</p>
                                </td>

                                {{-- Motif --}}
                                <td class="max-w-xs px-6 py-4">
                                    <p class="truncate text-slate-700 dark:text-slate-200">{{ $absence->motif }}</p>
                                    @if ($absence->description)
                                        <p class="truncate text-xs text-slate-400 dark:text-slate-500">{{ \Illuminate\Support\Str::limit($absence->description, 60) }}</p>
                                    @endif
                                </td>

                                {{-- Shift --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="rounded-full border border-slate-300 px-2.5 py-0.5 text-xs text-slate-600 dark:border-slate-500 dark:text-slate-300">
                                        {{ $absence->employee?->shift?->nom ?? 'Non défini' }}
                                    </span>
                                </td>

                                {{-- Statut --}}
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $pilule }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $point }}"></span>
                                        {{ $libelle }}
                                    </span>
                                </td>

                                {{-- Actions rapides --}}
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

                                            <form action="{{ route('absences.reject', $absence->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" title="Refuser" aria-label="Refuser la demande"
                                                        class="{{ $btn }} bg-orange-500/15 text-orange-600 hover:bg-orange-500 hover:text-white dark:text-orange-400 dark:hover:text-white">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                                </button>
                                            </form>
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
                                <td colspan="6" class="px-6 py-14 text-center">
                                    <svg class="mx-auto mb-3 h-10 w-10 text-slate-300 dark:text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
                                    <p class="text-sm font-medium text-slate-700 dark:text-slate-200">Aucune absence à afficher</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Les demandes enregistrées apparaîtront ici.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
