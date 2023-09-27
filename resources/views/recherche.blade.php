<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etudiant Tp</title>
    <style>
        .old {
            border: 2px solid #000;
            padding: 20px;
            max-width: 800px;
            margin: auto;
            text-align: center; 
            font-family: Arial, sans-serif; 
            position: relative; 
            margin-top: 20px
        }
        .cadre {
            border: 2px solid #000;
            padding: 20px;
            max-width: 700px;
            margin: auto;
            /* text-align: center;  */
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
            /* display: block;  */
            font-size: 16px; 
           margin-left: -350px;
        }
        input, select {
            width: 30%;
            padding: 8px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }
        .ok {
            width: 10%;
            padding: 8px;
            margin-bottom: 10px;
            box-sizing: border-box;
            margin-right: -50px;
        }
        .send{
            margin-left: -500px;
        }
        .liste{
            margin-left: -500px;
        }
        .custom-table {
    width: 100%;
    border-collapse: collapse;
    border: 2px solid #ccc;
    margin-bottom: 20px;
}

    .custom-table th, .custom-table td {
        padding: 8px;
        text-align: center;
        border: 1px solid #ccc;
    }

    .custom-table thead {
        background-color: #f8f9fa;
    }

    .custom-table tbody tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    </style>
</head>
<body>

    <div class="old">
        <div class="cadre">
            <div class="titre-cadre">Rechercher les candidats d'une option</div>
    
            <form action="" method="post">
                @csrf
                @method('POST')
    
                <label for="codopt">Dans l'option :</label>
                <select id="codopt" name="codopt" required>
                    @foreach ($myoptions as $option)
                      <option value="{{$option ->CodeOpt}}" name="codopt">{{$option ->CodeOpt}}</option>
                   @endforeach
                </select> <br>
                <label for="envoyer" class="send">Envoyer:</label>
    
                <input type="submit" class="ok" value="OK">
            </form>
    
        </div>
        <p class="liste">LISTE DES ETUDIANTS</p>
        <div class="tableau">
            <div class="table-responsive pt-3">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Sexe</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($etudiants as $etudiant)
                            <tr>
                                <td>{{$etudiant->Nom}}</td>
                                <td>{{$etudiant->Prenom}}</td>
                                <td>{{$etudiant->Sexe}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
         </div>

</body>
</html>
