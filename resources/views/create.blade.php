
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un employé</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="max-w-3xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Ajouter un employé</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('employees.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="matricule">Matricule</label>
                <input id="matricule" name="matricule" value="{{ old('matricule') }}" required>
            </div>

            <div class="mb-4">
                <label for="nom">Nom</label>
                <input id="nom" name="nom" value="{{ old('nom') }}" required>
            </div>

            <div class="mb-4">
                <label for="prenom">Prénom</label>
                <input id="prenom" name="prenom" value="{{ old('prenom') }}" required>
            </div>

            <div class="mb-4">
                <label for="poste">Poste</label>
                <input id="poste" name="poste" value="{{ old('poste') }}" required>
            </div>

            <div class="mb-4">
                <label for="telephone">Téléphone</label>
                <input id="telephone" name="telephone" value="{{ old('telephone') }}">
            </div>

            <div class="mb-4">
                <label for="email">E-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}">
            </div>

            <div class="mb-4">
                <label for="date_embauche">Date d'embauche</label>
                <input id="date_embauche" type="date" name="date_embauche" value="{{ old('date_embauche') }}">
            </div>

            <div class="mb-4">
                <label for="shift_id">Shift de travail</label>
                <select id="shift_id" name="shift_id">
                    <option value="">Choisir un shift</option>
                    @foreach ($shifts as $shift)
                        <option value="{{ $shift->id }}" @selected(old('shift_id') == $shift->id)>
                            {{ $shift->nom }} ({{ $shift->heure_debut }} - {{ $shift->heure_fin }})
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit">Enregistrer l'employé</button>
            <a href="{{ route('employees.index') }}">Annuler</a>
        </form>
    </div>
</body>
</html>
