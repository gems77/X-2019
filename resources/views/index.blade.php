<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Etudiant TP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
           .cadree {
            border: 2px solid #000;
            padding: 20px;
            /* max-width: 400px; */
            margin: auto;
            text-align: center; 
            font-family: Arial, sans-serif; 
            position: relative; 
            margin-top: 20px
        }
           .container {
            border: 2px solid #000;
            padding: 20px;
            /* max-width: 400px; */
            margin: auto;
            text-align: center; 
            font-family: Arial, sans-serif; 
            position: relative; 
            margin-top: 20px
        }
</style>
<body>
    <div class="container">
        <div class="row">
            <div class="col-sm-3">
                @include('info')
            </div>
            <div class="col-sm-9">
                <div class="row">
                   <div class="cadree">
                    <h2>REPUBLIQUE DU BENIN</h2>
                    <h3>MINISTERE DE L'ENSEIGNEMENT SUPERIEUR ET DE LA RECHERCHE SCIENTIFIQUE</h3>
                    <P>DIRECTION DES EXAMENS ET CONCOURS</P>
                   </div>
                </div>
                <div class="row">
                    @include('recherche')
                </div>
            </div>
        </div>
    </div>
</body>
</html>