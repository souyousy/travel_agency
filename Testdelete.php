<?php

include_once("Testconnexion.php");

if (!empty($_GET["id"])) {
    $identifiant = $_GET["id"];
    $query = "DELETE FROM utilisateur WHERE identifiant = :identifiant";
    $pdostmt = $connexion->prepare($query);
    $pdostmt->execute(["identifiant" => $identifiant]);
    $pdostmt->closeCursor();
    header("Location: TestListesUtilisateurs.php");
    exit(); // Add this to stop further execution after redirect
}
?>