<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rapport mensuel — {{ $employee->prenom }} {{ $employee->nom }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-slate-100 p-6 font-sans text-slate-900">
    <div class="mx-auto max-w-4xl rounded-2xl bg-white p-8 shadow-sm print:p-0 print:shadow-none">

        <div class="no-print mb-6 flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-4">
            <form method="GET" action="{{ route('employees.report', $employee->id) }}" class="flex items-center gap-2">
                <input type="month" name="month" value="{{ $month->format('Y-m') }}"
                       class="rounded-lg border-slate-300 text-sm">
                <button type="submit" class="rounded-lg bg-slate-800 px-3 py-2 text-xs font-semibold text-white">Afficher</button>
            </form>
            <div class="flex items-center gap-2">
                <a href="{{ route('employees.show', $employee->id) }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700">Retour</a>
                <button type="button" onclick="window.print()" class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white">Imprimer / PDF</button>
            </div>
        </div>

        <header class="mb-6 flex items-start justify-between border-b border-slate-200 pb-4">
            <div>
                <h1 class="text-2xl font-bold">Rapport mensuel de présence</h1>
                <p class="text-sm text-slate-500 first-letter:uppercase">{{ $month->locale('fr')->translatedFormat('F Y') }}</p>
            </div>
            <div class="text-right text-sm">
                <p class="font-bold">{{ $employee->prenom }} {{ $employee->nom }}</p>
                <p class="text-slate-500">Matricule : {{ $employee->matricule }}</p>
                <p class="text-slate-500">{{ $employee->department?->nom ?? '—' }} · {{ $employee->poste }}</p>
            </div>
        </header>

        <section class="mb-6 grid grid-cols-4 gap-3 text-center">
            <div class="rounded-lg border border-slate-200 p-3">
                <p class="text-xs text-slate-500">Présents</p>
                <p class="text-xl font-bold text-emerald-600">{{ $attendances->where('statut', 'present')->count() }}</p>
            </div>
            <div class="rounded-lg border border-slate-200 p-3">
                <p class="text-xs text-slate-500">Retards</p>
                <p class="text-xl font-bold text-amber-600">{{ $attendances->where('statut', 'retard')->count() }}</p>
            </div>
            <div class="rounded-lg border border-slate-200 p-3">
                <p class="text-xs text-slate-500">Absents</p>
                <p class="text-xl font-bold text-rose-600">{{ $attendances->where('statut', 'absent')->count() }}</p>
            </div>
            <div class="rounded-lg border border-slate-200 p-3">
                <p class="text-xs text-slate-500">Solde congés {{ $month->year }}</p>
                <p class="text-xl font-bold text-indigo-600">{{ $remainingLeaveDays }} j</p>
            </div>
        </section>

        <section class="mb-6">
            <h2 class="mb-2 text-sm font-bold uppercase tracking-wider text-slate-600">Détail des pointages</h2>
            <table class="w-full border-collapse border border-slate-200 text-left text-xs">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="border border-slate-200 px-3 py-2">Date</th>
                        <th class="border border-slate-200 px-3 py-2">Statut</th>
                        <th class="border border-slate-200 px-3 py-2">Arrivée</th>
                        <th class="border border-slate-200 px-3 py-2">Départ</th>
                        <th class="border border-slate-200 px-3 py-2">Note</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $attendance)
                        <tr>
                            <td class="border border-slate-200 px-3 py-1.5">{{ \Carbon\Carbon::parse($attendance->date)->format('d/m/Y') }}</td>
                            <td class="border border-slate-200 px-3 py-1.5">{{ $attendance->statutLabel() }}</td>
                            <td class="border border-slate-200 px-3 py-1.5">{{ $attendance->heure_arrivee ? substr($attendance->heure_arrivee, 0, 5) : '—' }}</td>
                            <td class="border border-slate-200 px-3 py-1.5">{{ $attendance->heure_depart ? substr($attendance->heure_depart, 0, 5) : '—' }}</td>
                            <td class="border border-slate-200 px-3 py-1.5">{{ $attendance->note ?? '' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="border border-slate-200 px-3 py-4 text-center text-slate-400">Aucun pointage sur ce mois.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section>
            <h2 class="mb-2 text-sm font-bold uppercase tracking-wider text-slate-600">Absences sur la période</h2>
            <table class="w-full border-collapse border border-slate-200 text-left text-xs">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="border border-slate-200 px-3 py-2">Période</th>
                        <th class="border border-slate-200 px-3 py-2">Type</th>
                        <th class="border border-slate-200 px-3 py-2">Motif</th>
                        <th class="border border-slate-200 px-3 py-2">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($absences as $absence)
                        <tr>
                            <td class="border border-slate-200 px-3 py-1.5">{{ \Carbon\Carbon::parse($absence->date_debut)->format('d/m/Y') }} – {{ \Carbon\Carbon::parse($absence->date_fin)->format('d/m/Y') }}</td>
                            <td class="border border-slate-200 px-3 py-1.5">{{ $absence->absenceType?->nom ?? 'Standard' }}</td>
                            <td class="border border-slate-200 px-3 py-1.5">{{ $absence->motif }}</td>
                            <td class="border border-slate-200 px-3 py-1.5">{{ $absence->statusLabel() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="border border-slate-200 px-3 py-4 text-center text-slate-400">Aucune absence sur ce mois.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <footer class="mt-8 flex justify-between border-t border-slate-200 pt-4 text-xs text-slate-400">
            <span>Généré le {{ now()->format('d/m/Y à H:i') }}</span>
            <span>Gestion d'Absence</span>
        </footer>
    </div>
</body>
</html>
