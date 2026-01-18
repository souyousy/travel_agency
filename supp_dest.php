<?php
include_once("Testconnexion.php");

if (!empty($_GET["id"])) {
    $destination_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
    if ($destination_id) {
        $query = "DELETE FROM Destinations WHERE destination_id = :destination_id";
        $pdostmt = $connexion->prepare($query);
        $pdostmt->execute(["destination_id" => $destination_id]);
        $pdostmt->closeCursor();
    }
    header("Location:listes_dest.php");
    exit(); // Add this to stop further execution after redirect
}
?>
