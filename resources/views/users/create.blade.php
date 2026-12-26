<x-app-layout>
    <x-slot name="header">
        <h2>Ajouter un utilisateur</h2>
    </x-slot>

    <div class="mx-auto max-w-2xl space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Nouvel utilisateur</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Créez un compte d'accès et attribuez-lui un rôle (Administrateur, Manager ou Employé).</p>
        </div>

        @if ($errors->any())
            <div class="space-y-1 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800 shadow-sm dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-300">
                <p class="text-xs font-bold uppercase tracking-wider">Veuillez corriger les erreurs suivantes :</p>
                <ul class="list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-3xl border border-slate-100 bg-white p-8 shadow-sm dark:border-slate-700/50 dark:bg-slate-800/60">
            <form action="{{ route('users.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Nom complet</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white"
                           placeholder="Ex: Ahmed Hassan">
                </div>

                <div>
                    <label for="email" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">E-mail</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white"
                           placeholder="nom@entreprise.com">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="role" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Rôle</label>
                        <select id="role" name="role" required
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                            @foreach ($roles as $value => $label)
                                <option value="{{ $value }}" @selected(old('role', \App\Models\User::ROLE_EMPLOYEE) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="employee_id" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Profil employé (facultatif)</label>
                        <select id="employee_id" name="employee_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                            <option value="">Aucun profil lié</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>
                                    {{ $employee->prenom }} {{ $employee->nom }} ({{ $employee->matricule }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Mot de passe</label>
                        <input type="password" id="password" name="password" required
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Confirmer le mot de passe</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                               class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-4 border-t border-slate-100 pt-4 dark:border-slate-700/50">
                    <a href="{{ route('users.index') }}"
                       class="px-5 py-2.5 text-sm font-medium text-slate-600 transition-colors hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                        Annuler
                    </a>
                    <button type="submit"
                            class="rounded-2xl bg-indigo-600 px-6 py-2.5 text-sm font-medium text-white shadow-lg shadow-indigo-600/20 transition-all duration-200 hover:bg-indigo-500">
                        Créer l'utilisateur
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
