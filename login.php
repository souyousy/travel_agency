<?php
include_once("Testconnexion.php");

$error_message = ""; // Initialize an empty error message

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST["identifiant"]) && !empty($_POST["mdp"])) {
        $query = "SELECT * FROM utilisateur WHERE identifiant = :identifiant AND mdp = :mdp";
        $pdostmt = $connexion->prepare($query);
        $pdostmt->execute([
            "identifiant" => $_POST["identifiant"],
            "mdp" => $_POST["mdp"]
        ]);

        if ($pdostmt->fetch()) {
            echo '<script>';
            echo 'if(confirm("Est ce que vous voulez modifier votre modification ?")){';
            echo 'window.location.href = "Testupdate.php?id='. $_POST["identifiant"] .'";';
            echo '} else {';
            echo 'window.location.href = "packs.php";';
            echo '}';
            echo '</script>';
            
            exit(); // Move this line here to ensure the script exits after redirection
        } else {
            header("Location:TestLogin.php");
        }
        $pdostmt->closeCursor(); // This should come outside the if-else block
    } else {
        $error_message = "Veuillez remplir tous les champs.";
    }
}
?>
