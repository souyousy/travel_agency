<?php
include_once("Testconnexion.php");

if (isset($_GET['delete_id'])) {
    $reservation_id = $_GET['delete_id'];

    // Commencez une transaction
    $connexion->beginTransaction();

    try {
        // Récupérer le numéro_cin pour la suppression
        $query = "SELECT numero_cin FROM Reservations WHERE reservation_id = :reservation_id";
        $pdostmt = $connexion->prepare($query);
        $pdostmt->bindParam(':reservation_id', $reservation_id);
        $pdostmt->execute();
        $reservation = $pdostmt->fetch(PDO::FETCH_ASSOC);

        if ($reservation) {
            $numero_cin = $reservation['numero_cin'];

            // Supprimer les entrées dans la table Reservations
            $query = "DELETE FROM Reservations WHERE reservation_id = :reservation_id";
            $pdostmt = $connexion->prepare($query);
            $pdostmt->bindParam(':reservation_id', $reservation_id);
            $pdostmt->execute();

            // Supprimer les entrées dans la table Voyages pour le client spécifique
            $query = "DELETE FROM Voyages WHERE numero_cin = :numero_cin";
            $pdostmt = $connexion->prepare($query);
            $pdostmt->bindParam(':numero_cin', $numero_cin);
            $pdostmt->execute();

            // Supprimer les entrées dans la table Clients
            $query = "DELETE FROM Clients WHERE numero_cin = :numero_cin";
            $pdostmt = $connexion->prepare($query);
            $pdostmt->bindParam(':numero_cin', $numero_cin);
            $pdostmt->execute();
        }

        // Valider la transaction
        $connexion->commit();
        header("Location: listereservations.php"); // Rediriger après suppression
    } catch (Exception $e) {
        // Annuler la transaction en cas d'erreur
        $connexion->rollBack();
        echo "Failed: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
?>
