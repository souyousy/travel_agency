<?php

// Inclure le fichier de connexion
include_once("Testconnexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST["numero_cin"]) && !empty($_POST["date_reservation"]) && !empty($_POST["nombre_chambres"]) && !empty($_POST["type_chambre"]) && !empty($_POST["commentaire"])) {
        
        $query = "INSERT INTO Reservations (numero_cin, date_reservation, nombre_chambres, type_chambre, commentaire) VALUES (:numero_cin, :date_reservation, :nombre_chambres, :type_chambre, :commentaire)";
        $pdostmt = $connexion->prepare($query);

        $pdostmt->execute([
            'numero_cin' => $_POST["numero_cin"],
            'date_reservation' => $_POST["date_reservation"],
            'nombre_chambres' => $_POST["nombre_chambres"],
            'type_chambre' => $_POST["type_chambre"],
            'commentaire' => $_POST["commentaire"]
        ]);

        // Redirection vers la page de génération du PDF après l'insertion
        $Cin_Client = $_POST["numero_cin"];
        header("Location: pdf.php?Cin_Client=$Cin_Client");
        exit();
    } else {
        echo "Erreur : Veuillez remplir tous les champs requis.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <title>Formulaire de Réservation d'Hôtel</title>
  <style>
    /* Styles pour le formulaire de réservation */
    .book {
        background: #f9f9f9;
        padding: 50px;
    }
    .main-text h1 {
        text-align: center;
        text-shadow: 0px 1px 1px black;
        font-weight: 600;
    }
    .main-text h1 span {
        color: #ffa500;
    }
    .book .card {
        border-radius: 10px;
        box-shadow: 0px 5px 5px -6px black;
    }
    .book .row {
        margin-top: 30px;
    }
    .book form input, .book form select, .book form textarea {
        padding: 10px;
        color: black;
        border: none;
        outline: none;
        font-size: 15px;
        border-radius: 10px;
        box-shadow: 0px 5px 5px -6px black;
    }
    .book .submit {
        width: 160px;
        font-size: 16px;
        font-weight: 550;
        background: #ffa500;
        color: white;
        margin-top: 10px;
        transition: 0.5s;
    }
    .book .submit:hover {
        width: 170px;
    }
    @media (max-width:765px) {
        .book {
            padding: 0;
        }
        .main-text h1 {
            padding: 20px;
        }
    }
  </style>
</head>
<body>
<section class="book" id="book">
    <div class="container">
        <div class="main-text">
            <h1>Formulaire de reservations<span> d'Hôtel</span></h1>
        </div>
        <?php
        // $CurrentTime = date('Y-m-d');
        session_start();
        ?>

        <div class="row">
            <div class="col-md-6 py-3 py-md-0 mx-auto">
                <form method="post">
                    <label for="numero_cin" class="form-label">Id de clients (CIN) :</label>
                    <input type="text" class="form-control" name="numero_cin" value="<?php echo $_SESSION['Id'] ?>" readonly><br>

                    <label for="date_reservation" class="form-label">Date de réservation :</label>
                    <input type="date" class="form-control" name="date_reservation" value="<?php echo $_SESSION["date_depart"]; ?>" readonly><br>
                    
                    <label for="nombre_chambres" class="form-label">Nombre de chambres :</label>
                    <input type="number" class="form-control" value="1" min="1" max="10" name="nombre_chambres" required><br>

                    <label for="type_chambre" class="form-label">Type de Chambre :</label>
                    <select class="form-control" id="type_chambre" name="type_chambre" required>
                        <option value="" disabled selected>Sélectionner le type </option>
                        <option value="Chambre Simple">Chambre Simple</option>
                        <option value="Chambre Double">Chambre Double</option>
                        <option value="Suite">Suite</option>
                        <option value="Chambre Familiale">Chambre Familiale</option>
                    </select><br>

                    <label for="commentaire" class="form-label">Demandes Spéciales :</label>
                    <textarea rows="4" placeholder="Veuillez indiquer toute demande spéciale..." class="form-control" name="commentaire" required></textarea><br>
                    
                    <input type="submit" value="Valider" class="submit" required>
                </form>
            </div>
        </div>
    </div>
</section>
</body>
</html>
