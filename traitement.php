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
$nom="";
$cat="";
$q="";
$prix="";
if (
    isset($_POST['nom']) &&
    isset($_POST['categorie']) &&
    isset($_POST['quantite']) &&
    isset($_POST['prix'])
) {

    $nom = $_POST['nom'];
    $cat  = $_POST['categorie'];
    $q = $_POST['quantite'];
    $prix = $_POST['prix'];

if($nom===""){
   die("entrez le nom du produit pour continuer"); 
}
if($cat===""){
   die("Veuillez sélectionner une catégorie"); 
}
if ($q < 0 ) {
   die("Veuillez entrer une quantité valide");      
    }

    if ($prix <= 0 ){
        die("Le prix doit être supérieur à 0"); 
    }
$sql="INSERT into produits(nom,categorie,quantite,prix) values(?,?,?,?) ";
$stmt=mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"ssid",$nom,$cat,$q,$prix );
$ok=mysqli_stmt_execute($stmt);
if ($ok){
    echo"✔ Produit ajouté avec succès";
    header('Refresh: 2; url=catalogue.php');
    exit;
}
else{
   echo"Formulaire invalide, vérifiez les champs"; 
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    
</body>
</html>