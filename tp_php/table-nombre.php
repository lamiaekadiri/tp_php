<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Table de multiplication</title>

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#ffe4ec,#ffd6e7);
    margin:0;
    padding:40px;
}

h1{
    text-align:center;
    color:#d63384;
    margin-bottom:30px;
}

.card{
    background:white;
    width:250px;
    margin:auto;
    padding:25px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    text-align:center;
}

.card p{
    margin:6px 0;
}

a{
    display:block;
    text-align:center;
    margin-top:40px;
    text-decoration:none;
    font-weight:bold;
    color:white;
    background:#ff4da6;
    padding:10px 20px;
    border-radius:10px;
    width:200px;
    margin-left:auto;
    margin-right:auto;
}

a:hover{
    background:#e60073;
}

</style>

</head>

<body>

<h1>Table de multiplication de 4</h1>

<div class="card">

<?php

$n = 4;
$i = 0;

while ($i < 11){

    $produit = $i * $n;
    echo "<p>$i × $n = $produit</p>";
    $i++;

}

?>

</div>

<a href="index.php">Retour à l'accueil</a>

</body>
</html>