<x-app-layout>
    <div class="min-h-screen bg-slate-50 p-6 lg:p-8">
        <div class="mx-auto max-w-7xl">

            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-slate-800">
                        Gestion des horaires
                    </h1>
                    <p class="mt-2 text-slate-500">
                        Gérez les horaires de travail de votre personnel.
                    </p>
                </div>

                <a href="{{ route('shifts.create') }}"
                   class="rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white shadow-sm hover:bg-indigo-700">
                    + Ajouter un horaire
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
                        Liste des horaires
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Total : {{ $shifts->count() }} horaire(s) sur cette page
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-4">Nom</th>
                                <th class="px-6 py-4">Heure de début</th>
                                <th class="px-6 py-4">Heure de fin</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($shifts as $shift)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-6 py-4 font-medium text-slate-800">
                                        {{ $shift->nom }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">
                                        {{ $shift->heure_debut ?? '—' }}
                                    </td>
                                    <td class="px-6 py-4 text-slate-600">
                                        {{ $shift->heure_fin ?? '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <a href="{{ route('shifts.edit', $shift->id) }}"
                                           class="mr-3 font-medium text-indigo-600 hover:text-indigo-800">
                                            Modifier
                                        </a>

                                        <form action="{{ route('shifts.destroy', $shift->id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Voulez-vous vraiment supprimer cet horaire ?');">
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
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-500">
                                        Aucun horaire enregistré.
                                        <div class="mt-3">
                                            <a href="{{ route('shifts.create') }}"
                                               class="font-semibold text-indigo-600 hover:underline">
                                                Ajouter votre premier horaire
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
