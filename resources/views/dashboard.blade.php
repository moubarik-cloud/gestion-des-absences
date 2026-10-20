<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- En-tête de bienvenue -->
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-slate-800 ">Aperçu général</h1>
                <span class="text-sm text-slate-500">{{ \Carbon\Carbon::parse($date)->translatedFormat('l j F Y') }}</span>
            </div>

            <!-- Grille des Statistiques Dynamiques -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                
                <!-- Carte 1 : Total Employés -->
                <div class="p-6 bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Employés</p>
                            <h3 class="text-3xl font-bold text-slate-800 dark:text-white mt-1">{{ $totalEmployees }}</h3>
                        </div>
                        <div class="p-3 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm text-indigo-600 font-medium">
                        <span>Effectif enregistré en base</span>
                    </div>
                </div>

                <!-- Carte 2 : Présents Aujourd'hui -->
                <div class="p-6 bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Présents Aujourd'hui</p>
                            <h3 class="text-3xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">{{ $present }}</h3>
                        </div>
                        <div class="p-3 bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm text-emerald-600 font-medium">
                        <span>{{ $presencePercentage }}% de taux de présence</span>
                    </div>
                </div>

                <!-- Carte 3 : Absents Aujourd'hui -->
                <div class="p-6 bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Absents Aujourd'hui</p>
                            <h3 class="text-3xl font-bold text-rose-600 dark:text-rose-400 mt-1">{{ $absent }}</h3>
                        </div>
                        <div class="p-3 bg-rose-50 dark:bg-rose-500/10 text-rose-600 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm text-rose-600 font-medium">
                        <span>{{ $absencePercentage }}% de taux d'absence</span>
                    </div>
                </div>

                <!-- Carte 4 : Total Shifts -->
                <div class="p-6 bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Shifts Actifs</p>
                            <h3 class="text-3xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ $totalShifts }}</h3>
                        </div>
                        <div class="p-3 bg-amber-50 dark:bg-amber-500/10 text-amber-600 rounded-xl">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm text-amber-600 font-medium">
                        <span>Plages horaires configurées</span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>