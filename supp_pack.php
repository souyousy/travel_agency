<?php
include_once("Testconnexion.php");

if (!empty($_GET["id"])) {
    $pack_id  = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
    if ($pack_id ) {
        $query = "DELETE FROM packes WHERE id  = :id";
        $pdostmt = $connexion->prepare($query);
        $pdostmt->execute(["id" => $pack_id ]);
        $pdostmt->closeCursor();
    }
    header("Location:listes_packs.php");
    exit(); // Add this to stop further execution after redirect
}
?>
