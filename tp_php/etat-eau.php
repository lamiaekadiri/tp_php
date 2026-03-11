<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>État de l'eau</title>

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
    text-align:center;
}

.card{
    background:rgba(0,0,0,0.3);
    padding:40px;
    border-radius:20px;
    backdrop-filter: blur(5px);
}

h1{
    margin-bottom:20px;
}

</style>

</head>

<body

<?php

$temperature = 90;

if ($temperature < 0) {
    $etat = "Glacée";
    $couleur = "#0d6efd";   // bleu
}
else if ($temperature >= 0 && $temperature < 25) {
    $etat = "Froide";
    $couleur = "#2196f3";   // bleu clair
}
else if ($temperature >= 25 && $temperature < 50) {
    $etat = "Tiède";
    $couleur = "#ff9800";   // orange
}
else if ($temperature >= 50 && $temperature < 100) {
    $etat = "Brûlante";
    $couleur = "#f44336";   // rouge
}
else {
    $etat = "Vapeur";
    $couleur = "#4caf50";   // vert
}

echo " style='background:$couleur' ";

?>

>

<div class="card">

<h1>État de l'eau</h1>

<h2>

<?php
echo $etat;
?>

</h2>

</div>

</body>
</html>