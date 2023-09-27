<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Etudiant Tp</title>
</head>
<style>
    .menu{
        margin-top: 20px;
        border: 2px solid black;
        padding:20px;
        height: 800px
    }
</style>
<body>
    <div class="menu">
        <h2>Menu</h2>
    <ol>
        <li><a href="{{url('/')}}">Inscription</a></li>
        <li><a href="{{url('search')}}">Liste des etudiants</a></li>

    </ol>
    </div>
</body>
</html>