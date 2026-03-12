<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Nombre de jours dans un mois</title>

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    background:#ffdbe6; /* baby pink */
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
    text-align:center;
    width:300px;
}

h1{
    margin-bottom:15px;
}

a{
    display:inline-block;
    margin-top:20px;
    padding:8px 15px;
    background:#333;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

</style>

</head>

<body>

<div class="card">

<h1>Nombre de jours</h1>

<?php

$mois = "avril";

if ($mois == "janvier" || $mois == "mars" || $mois == "mai" || $mois == "juillet" || $mois == "aout" || $mois == "octobre" || $mois == "decembre"){
    echo "Le mois de $mois contient 31 jours.";
}
else if ($mois == "avril" || $mois == "juin" || $mois == "septembre" || $mois == "novembre"){
    echo "Le mois de $mois contient 30 jours.";
}
else if ($mois == "fevrier"){
    echo "Le mois de février contient 28 jours.";
}
else{
    echo "Mois invalide.";
}

?>

<br>

<a href="index.php">Retour à l'accueil</a>

</div>

</body>
</html>