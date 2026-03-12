<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Mon site PHP</title>

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    background:#ffdbe6; /* baby pink */
    margin:0;
    padding:50px;
    text-align:center;
}

h1{
    margin-bottom:10px;
}

.subtitle{
    margin-bottom:40px;
    color:#555;
}

.container{
    display:flex;
    justify-content:center;
    gap:30px;
    flex-wrap:wrap;
}

.card{
    background:white;
    width:260px;
    padding:25px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
    transition:0.25s;
}

.card:hover{
    transform:translateY(-5px);
}

.card h3{
    margin-bottom:10px;
}

.card p{
    font-size:14px;
    color:#555;
}

.btn{
    display:inline-block;
    margin-top:15px;
    padding:8px 16px;
    border-radius:6px;
    text-decoration:none;
    color:white;
}

/* couleurs des pages */

.table{
    border-top:5px solid #98dba7;
}

.table .btn{
    background:#98dba7;
}

.nombre{
    border-top:5px solid #8ab8ea;
}

.nombre .btn{
    background:#8ab8ea;
}

.eau{
    border-top:5px solid #d8a8d4;
}

.eau .btn{
    background:#d8a8d4;
}

/* nouvelle page */

.mois{
    border-top:5px solid #ae8fc8;
}

.mois .btn{
    background:#ae8fc8;
}

</style>

</head>

<body>

<h1>Bienvenue sur mon site</h1>
<p class="subtitle">Choisissez une page :</p>

<div class="container">

<div class="card table">
<h3>Tables de multiplication</h3>
<p>Affiche toutes les tables de multiplication de 0 à 10.</p>
<a class="btn" href="table-0-10.php">Ouvrir</a>
</div>

<div class="card nombre">
<h3>Table d'un nombre</h3>
<p>Affiche la table de multiplication d'un nombre choisi.</p>
<a class="btn" href="table-nombre.php">Ouvrir</a>
</div>

<div class="card eau">
<h3>État de l'eau</h3>
<p>Détermine l'état de l'eau selon la température.</p>
<a class="btn" href="etat-eau.php">Ouvrir</a>
</div>

<div class="card mois">
<h3>Nombre de jours dans un mois</h3>
<p>Indique combien de jours contient un mois donné.</p>
<a class="btn" href="mois">Ouvrir</a>
</div>

</div>

</body>
</html>