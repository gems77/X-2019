<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enregistrement d'Étudiant</title>
    <style>
        .cadre {
            border: 2px solid #000;
            padding: 20px;
            max-width: 400px;
            margin: auto;
            text-align: center; 
            font-family: Arial, sans-serif; 
            position: relative; 
            margin-top: 20px
        }
        .titre-cadre {
            font-size: 20px;
            margin-bottom: 20px;
            position: absolute; 
            top: -10px; 
            left: 10%;
            background-color: #fff;
            padding: 0 10px;
        }
        label {
            display: block; 
            font-size: 16px; 
            text-align: left; 
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }
    </style>
</head>
<body>

    <div class="cadre">
        <div class="titre-cadre">Renseignement</div>

        <form action="{{route('create')}}" method="post">
            @csrf
            @method('POST');
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="Nom" required>

            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="Prenom" required>

            <label for="ville">Ville :</label>
            <input type="text" id="ville" name="Ville" required>

            <label for="sexe">Sexe :</label>
            <select id="sexe" name="Sexe" required>
                <option value="M" name="M">Masculin</option>
                <option value="F" name="F">Féminin</option>
            </select>

            <label for="codopt">Code Option :</label>
            <select id="codopt" name="codopt" required>
                @foreach ($options as $option)
                    <option value="{{$option ->CodeOpt}}" name="codopt">{{$option ->CodeOpt}}</option>
                @endforeach
                
            </select>

            <label for="Datnais">Date de Naissance :</label>
            <input type="date" id="Datnais" name="Datnais" required>

            <input type="submit" value="Enregistrer">
        </form>
        @if (session('success'))
        <div class="alert alert-success">
            Etudiant enregistré avec succès
        </div>
    @endif
    
    
    
    
    
    
    

    </div>

</body>
</html>
