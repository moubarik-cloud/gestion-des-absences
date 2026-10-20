<x-app-layout>
    <div class="min-h-screen bg-slate-50 p-6 lg:p-8">
        <div class="mx-auto max-w-7xl">

            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-slate-800">
                        Liste des employées
                    </h1>
                    <p class="mt-2 text-slate-500">
                        Gérez les informations des employées.
                    </p>
                </div>

                <a href="{{ route('employees.create') }}"
                   class="rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white shadow-sm hover:bg-indigo-700">
                    + Ajouter un employé
                </a>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-6 py-5">
                    <h2 class="text-lg font-semibold text-slate-800">
                        Liste des employés
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Total : {{ $employees->count() }} employé(s) sur cette organisation
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-4">Matricule</th>
                                <th class="px-6 py-4">Nom</th>
                                <th class="px-6 py-4">Prénom</th>
                                <th class="px-6 py-4">Poste</th>
                                <th class="px-6 py-4">Shift</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($employees as $employee)
                                <tr class="hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-6 py-4 font-medium text-indigo-600">
                                        {{ $employee->matricule }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">
                                        {{ $employee->nom }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">
                                        {{ $employee->prenom }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">
                                        {{ $employee->poste }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                                            {{ $employee->shift?->nom ?? 'Non affecté' }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <a href="{{ route('employees.edit', $employee->id) }}"
                                           class="mr-3 font-medium text-indigo-600 hover:text-indigo-800">
                                            Modifier
                                        </a>

                                        <form action="{{ route('employees.destroy', $employee->id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Voulez-vous vraiment supprimer cet employé ?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="font-medium text-red-600 hover:text-red-800">
                                                Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                        Aucun employé enregistré.
                                        <div class="mt-3">
                                            <a href="{{ route('employees.create') }}"
                                               class="font-semibold text-indigo-600 hover:underline">
                                                Ajouter votre premier employé
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
