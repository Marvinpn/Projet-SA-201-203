<?php

require 'connexion.php';
$matricule = $_POST["matricule"];
$nom = $_POST["nom"];
$prenom = $_POST["prenom"];
$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $bdd->prepare("SELECT matricule FROM etudiant WHERE adresse_email = ?");
$stmt->execute([$email]);
if($stmt->rowCount() > 0){
echo "Email déjà utilisé";
exit;
}
$stmt = $bdd->prepare("INSERT INTO  etudiant ( matricule , nom , prenom , adresse_email , mot_de_passe , est_valide) VALUES (?, ?, ?, ?, ?, FALSE)");
$stmt->execute([$matricule, $nom, $prenom, $email, $password]);

header("location: connexion.html");
exit();
?>
