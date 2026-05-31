<?php


$host = 'localhost';
$user = 'root';
$pass = 'root';
$db = 'SAE-STAGE-MMI';
$port='8889';

try {

$bdd = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8", $user, $pass);
$bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e)
{
    echo "Erreur lors de la connexion : " . $e->getMessage();

}
?>

















