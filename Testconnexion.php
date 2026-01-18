<?php
$host = 'localhost'; //le serveur de la B.d.D
$dbname = 'projet'; // Mettre ici le nom de votre BD
$username = 'root'; 
$password = 'psplas1234'; // Mettre ici le bon mot de passe
// PDO : Php Data Object 
try {
$connexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
} 
catch (PDOException $e) // $e est une variable de type Objet, qui recupere l'erreur 
{
die("Impossible de se connecter à la base de donnée $dbname :" . $e->getMessage());
}
// getMessage() est une methode (fonction) qui retourne le meaasge d'erreur
?>