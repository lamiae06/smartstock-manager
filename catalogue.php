<?php
$host="localhost";
$user="root";
$pass="";
$db="boutique_db";
$port=3306;
$conn=mysqli_connect($host,$user,$pass,$db,$port);
if ($conn==false){
    die("erreur".mysqli_connect_error());
}
$sql="SELECT * from produits order by categorie asc, nom ASC";
$res=mysqli_query($conn,$sql);
$total = 0;
$valeurStock = 0;

$rows = [];

while ($row = mysqli_fetch_assoc($res)) {
    $rows[] = $row;
    $total++;
    $valeurStock += $row['quantite'] * $row['prix'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>SmartStock Manager</title>
</head>
<body>
<p>📊 Total produits : <b><?= $total ?></b></p>
<p>💰 Valeur stock : <b><?= $valeurStock ?> MAD</b></p>
    
    <table border="1">
        <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Catégorie</th>
        <th>Quantité</th>
        <th>Prix (MAD)</th>
        </tr>
    <?php foreach ($rows as $row): ?>
         <tr>

            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['nom']) ?></td>
            <td><?= htmlspecialchars($row['categorie']) ?></td>

            <td>
                <?php if ($row['quantite'] == 0): ?>
                    🚫 Rupture
                <?php else: ?>
                    <?= $row['quantite'] ?>
                <?php endif; ?>
            </td>

            <td><?= $row['prix'] ?> MAD</td>

        </tr>
    <?php endforeach; ?>
    </table>
<a href="formulaire.html">Ajouter un nouveau produit</a>    
</body>
</html>