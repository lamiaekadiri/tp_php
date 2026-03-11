<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Tables de multiplication</title>

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#ffe4ec,#ffd6e7);
    margin:0;
    padding:40px;
}

h1{
    text-align:center;
    margin-bottom:40px;
    color:#d63384;
}

.container{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:25px;
}

.table{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    width:140px;
    text-align:center;
    transition:0.3s;
}

.table:hover{
    transform:translateY(-5px);
    box-shadow:0 12px 25px rgba(0,0,0,0.2);
}

.table h3{
    margin-bottom:10px;
    color:#ff4da6;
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

<h1>Tables de multiplication</h1>

<div class="container">

<?php

for ($i = 1; $i <= 9; $i++) {

    echo "<div class='table'>";
    echo "<h3>Table de $i</h3>";

    for ($j = 1; $j <= 9; $j++) {

        $produit = $i * $j;
        echo "$i × $j = $produit <br>";

    }

    echo "</div>";
}

?>

</div>

<a href="index.php">Retour à l'accueil</a>

</body>
</html>