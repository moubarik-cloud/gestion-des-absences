<x-app-layout>
    <x-slot name="header">
        <h2>Modifier un utilisateur</h2>
    </x-slot>

    <div class="mx-auto max-w-2xl space-y-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Modifier l'utilisateur</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Mettez à jour le rôle, le profil employé lié ou les informations de connexion.</p>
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
            <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Nom complet</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                </div>

                <div>
                    <label for="email" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">E-mail</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="role" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Rôle</label>
                        <select id="role" name="role" required
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                            @foreach ($roles as $value => $label)
                                <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @if ($user->id === auth()->id())
                            <p class="mt-1.5 text-xs text-slate-400">Vous ne pouvez pas retirer votre propre rôle administrateur.</p>
                        @endif
                    </div>

                    <div>
                        <label for="employee_id" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Profil employé (facultatif)</label>
                        <select id="employee_id" name="employee_id"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                            <option value="">Aucun profil lié</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" @selected(old('employee_id', $user->employee?->id) == $employee->id)>
                                    {{ $employee->prenom }} {{ $employee->nom }} ({{ $employee->matricule }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-4 dark:border-slate-700/50">
                    <p class="mb-4 text-xs text-slate-500 dark:text-slate-400">Laissez les champs de mot de passe vides pour conserver le mot de passe actuel.</p>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="password" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Nouveau mot de passe</label>
                            <input type="password" id="password" name="password"
                                   class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-400">Confirmer</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800/50 dark:text-white">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-4 border-t border-slate-100 pt-4 dark:border-slate-700/50">
                    <a href="{{ route('users.index') }}"
                       class="px-5 py-2.5 text-sm font-medium text-slate-600 transition-colors hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                        Annuler
                    </a>
                    <button type="submit"
                            class="rounded-2xl bg-indigo-600 px-6 py-2.5 text-sm font-medium text-white shadow-lg shadow-indigo-600/20 transition-all duration-200 hover:bg-indigo-500">
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>

    </div>
</x-app-layout>
