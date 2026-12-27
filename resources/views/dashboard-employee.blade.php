<x-app-layout>
    <x-slot name="header">
        <h2>Tableau de bord</h2>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6">

        <x-page-header title="Mon espace employé">
            <x-slot name="actions">
                <div class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-right dark:border-slate-700/50 dark:bg-slate-800/60">
                    <p class="text-xs text-slate-500 dark:text-slate-400">Aujourd'hui</p>
                    <p class="text-sm font-bold text-slate-900 first-letter:uppercase dark:text-white">{{ \Carbon\Carbon::parse($date)->locale('fr')->translatedFormat('l j F Y') }}</p>
                </div>
            </x-slot>
        </x-page-header>

        @if (! $linkedEmployee)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-amber-800 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-300">
                <p class="text-sm font-semibold">Profil employé non lié</p>
                <p class="mt-1 text-sm">Votre compte utilisateur n'est pas encore associé à une fiche employé. Veuillez contacter un administrateur pour activer le suivi de vos absences et présences.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
                <div class="rounded-2xl bg-emerald-400 p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-900/70">Solde congés ({{ now()->year }})</p>
                    <p class="mt-1 text-3xl font-extrabold text-slate-900">{{ $remainingLeaveDays }} j</p>
                    <p class="mt-2 text-xs font-semibold text-slate-900/80">{{ $usedLeaveDays }} utilisé(s) / {{ $linkedEmployee->solde_conges_annuel }} j</p>
                </div>
                <div class="rounded-2xl bg-amber-400 p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-900/70">En attente</p>
                    <p class="mt-1 text-3xl font-extrabold text-slate-900">{{ $absenceCounts['en_attente'] ?? 0 }}</p>
                    <a href="{{ route('absences.index', ['statut' => 'en_attente']) }}" class="mt-2 inline-block text-xs font-semibold text-slate-900/80 hover:underline">Voir mes demandes</a>
                </div>

                <div class="rounded-2xl bg-teal-400 p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-900/70">Approuvées</p>
                    <p class="mt-1 text-3xl font-extrabold text-slate-900">{{ $absenceCounts['approuve'] ?? 0 }}</p>
                    <p class="mt-2 text-xs font-semibold text-slate-900/80">Demandes validées</p>
                </div>

                <div class="rounded-2xl bg-fuchsia-500 p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-900/70">Refusées</p>
                    <p class="mt-1 text-3xl font-extrabold text-slate-900">{{ $absenceCounts['refuse'] ?? 0 }}</p>
                    <p class="mt-2 text-xs font-semibold text-slate-900/80">Demandes rejetées</p>
                </div>

                <div class="rounded-2xl border border-slate-800 bg-slate-900 p-5 shadow-sm dark:border-slate-700/50 dark:bg-slate-800">
                    <p class="text-sm font-medium text-slate-300">Présence ({{ $periodDays }} j)</p>
                    <p class="mt-1 text-3xl font-extrabold text-white">{{ $periodTotal > 0 ? $periodPresenceRate.' %' : '—' }}</p>
                    <p class="mt-2 text-xs text-slate-400">{{ $periodPresent }} présent(s) · {{ $periodAbsent }} absent(s)</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4 dark:border-slate-700/50">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Mes dernières demandes d'absence</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            {{ $linkedEmployee->prenom }} {{ $linkedEmployee->nom }} · {{ $linkedEmployee->shift?->nom ?? 'Shift non défini' }}
                        </p>
                    </div>
                    <a href="{{ route('absences.create') }}"
                       class="rounded-xl bg-indigo-500 px-3.5 py-2 text-xs font-semibold text-white transition-colors hover:bg-indigo-400">
                        Nouvelle demande
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                        <thead class="bg-slate-50 text-xs font-semibold text-slate-500 dark:bg-slate-800/50 dark:text-slate-400">
                            <tr>
                                <th class="px-6 py-3">Période</th>
                                <th class="px-6 py-3">Motif</th>
                                <th class="px-6 py-3">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                            @forelse ($recentAbsences as $absence)
                                @php
                                    [$libelle, $pilule] = match ($absence->statut) {
                                        'approuve' => ['Approuvée', 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300'],
                                        'refuse' => ['Refusée', 'bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300'],
                                        default => ['En attente', 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-300'],
                                    };
                                @endphp
                                <tr>
                                    <td class="whitespace-nowrap px-6 py-3 font-medium text-slate-800 dark:text-slate-200">
                                        {{ \Carbon\Carbon::parse($absence->date_debut)->format('d/m/Y') }} – {{ \Carbon\Carbon::parse($absence->date_fin)->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-3">{{ $absence->motif }}</td>
                                    <td class="px-6 py-3">
                                        <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $pilule }}">{{ $libelle }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">Aucune demande d'absence pour le moment.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
