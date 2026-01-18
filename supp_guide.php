<?php
include_once("Testconnexion.php");

if (!empty($_GET["id"])) {
    $guide_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
    if ($guide_id) {
        $query = "DELETE FROM GuideTouristique WHERE guide_id = :guide_id";
        $pdostmt = $connexion->prepare($query);
        $pdostmt->execute(["guide_id" => $guide_id]);
        $pdostmt->closeCursor();
    }
    header("Location:listes_guides.php");
    exit(); // Add this to stop further execution after redirect
}
?>
