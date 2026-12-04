<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black dark:text-white leading-tight">
            {{ __('Pointage des Présences') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        
        <!-- En-tête avec titre et description -->
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Présences des employés</h1>
            <p class="text-sm text-slate-500 mt-1">Enregistrez et suivez les présences et absences journalières</p>
        </div>

        <!-- Affichage des erreurs de validation -->
        @if ($errors->any())
            <div class="p-4 bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/20 rounded-2xl text-rose-800 dark:text-rose-300 shadow-sm space-y-1">
                <p class="text-xs font-bold uppercase tracking-wider">Veuillez corriger les erreurs suivantes :</p>
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Filtre par Date Moderne -->
        <div class="bg-white dark:bg-slate-800/60 rounded-3xl p-6 shadow-sm border border-slate-100 dark:border-slate-700/50">
            <form action="{{ route('attendances.index') }}" method="GET" class="flex flex-col sm:flex-row items-end gap-4">
                <div class="w-full sm:w-auto flex-1">
                    <label for="date" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                        Date du pointage
                    </label>
                    <input type="date"
                           id="date"
                           name="date"
                           value="{{ $date }}"
                           class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all"
                           required>
                </div>

                <button type="submit"
                        class="w-full sm:w-auto px-6 py-3 bg-slate-900 dark:bg-slate-800 hover:bg-slate-800 dark:hover:bg-slate-700 text-white font-medium text-sm rounded-2xl shadow-sm transition-all duration-200">
                    Afficher
                </button>
            </form>
        </div>

        <!-- Formulaire de Pointage & Tableau -->
        <form action="{{ route('attendances.store') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="date" value="{{ $date }}">

            <div class="bg-white dark:bg-slate-800/60 rounded-3xl shadow-sm overflow-hidden border border-slate-100 dark:border-slate-700/50">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600 dark:text-slate-300">
                        <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs font-semibold uppercase tracking-wider text-slate-400">
                            <tr>
                                <th class="px-6 py-4">Employé</th>
                                <th class="px-6 py-4">Matricule</th>
                                <th class="px-6 py-4">Shift fixe</th>
                                <th class="px-6 py-4">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                            @forelse ($employees as $employee)
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-slate-900 dark:text-white">
                                        <div class="flex items-center space-x-3">
                                            <div class="p-2 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 rounded-xl">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                            </div>
                                            <span>{{ $employee->prenom }} {{ $employee->nom }}</span>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-slate-500 dark:text-slate-400 font-medium">
                                        {{ $employee->matricule }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400">
                                            {{ $employee->shift?->nom ?? 'Non défini' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 w-48">
                                        <select name="attendance[{{ $employee->id }}]"
                                                class="w-full bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-2.5 text-slate-900 dark:text-white text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all"
                                                required>
                                            <option value="">Choisir...</option>
                                            <option value="present"
                                                @selected(old('attendance.' . $employee->id, $attendances->get($employee->id)?->statut) === 'present')>
                                                Présent
                                            </option>
                                            <option value="absent"
                                                @selected(old('attendance.' . $employee->id, $attendances->get($employee->id)?->statut) === 'absent')>
                                                Absent
                                            </option>
                                        </select>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                        <svg class="w-12 h-12 mx-auto mb-3 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                        </svg>
                                        Aucun employé enregistré pour le moment.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($employees->isNotEmpty())
                <div class="flex justify-end">
                    <button type="submit"
                            class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-sm rounded-2xl shadow-lg shadow-indigo-600/20 transition-all duration-200">
                        Enregistrer les présences
                    </button>
                </div>
            @endif
        </form>

    </div>
</x-app-layout>