<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>update destination</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fira+Code&display=swap');
        body {
            background-color: white;
        }
        
        .container {
            font-family: 'Fira Code', monospace;
            background-color: #e6e6e6;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            font-size: 18px;
        }

        .form-control{
            font-size: 13px;
        }

        h2 {
            margin-bottom: 30px;
            color: #333;
            font-weight: bold;
        }
        .form-label {
            font-weight: lighter;
        }
        .btn-primary {
            background-color: rgb(218, 165, 32);
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            text-transform: uppercase;
            font-weight: bold;
            transition: background-color 0.3s;
            font-size: 13px;
        }
        .btn-primary:hover {
            background-color: rgb(184, 134, 11);
        }

        /* Menu vertical Start */
        .vertical-menu {
            width: 200px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            overflow-x: hidden;
            padding-top: 20px;
            background-color: #f8f9fa;
            border-right: 1px solid #ddd;
        }

        .vertical-menu a {
            padding: 10px 15px;
            text-decoration: none;
            font-size: 18px;
            color: #000;
            display: block;
        }

        .vertical-menu a:hover {
            background-color: #ffa500;
            color: white;
        }

        .vertical-menu a.active {
            background-color: #ffa500;
            color: white;
        }

        .content {
            margin-left: 220px;
            padding: 20px;
        }
        /* Menu vertical End */
    </style>
</head>
<body>
    <!-- Menu vertical Start -->
    <div class="vertical-menu">
        <a href="menu.php">Accueil</a>
        <a href="listes_dest.php">Destinations</a>
        <a href="listes_packs.php">Packes</a>
        <a href="listes_guides.php">Guides</a>
    </div>
    <!-- Menu vertical End -->

    <?php
    include_once("Testconnexion.php");
    if (!empty($_GET["id"])) {
        $query = "SELECT destination_id, nom_destination, description, prix, image_dest FROM Destinations WHERE destination_id = :destination_id";
        $pdostmt = $connexion->prepare($query);
        $pdostmt->execute(["destination_id" => $_GET["id"]]);
        $ligne = $pdostmt->fetch(PDO::FETCH_ASSOC);
        $pdostmt->closeCursor();
    }
    ?>
    

    <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_FILES["image_dest"]["name"]) && !empty($_POST)) {
        if ($_FILES["image_dest"]["error"] == UPLOAD_ERR_OK) {
            $uploadDir = 'images_dest/';
            $filename = basename($_FILES["image_dest"]["name"]);
            $targetFilePath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES["image_dest"]["tmp_name"], $targetFilePath)) {
                $imagePath = $targetFilePath;

                $query = "UPDATE Destinations SET nom_destination = :nom_destination, description = :description, prix = :prix, image_dest = :image_dest WHERE destination_id = :destination_id";
                $pdostmt = $connexion->prepare($query);
                $pdostmt->execute([
                    "destination_id" => $_POST["destination_id"],
                    "nom_destination" => $_POST["nom_destination"],
                    "description" => $_POST["description"],
                    "prix" => $_POST["prix"],
                    "image_dest" => $imagePath
                ]);
                $pdostmt->closeCursor();
                header("Location:listes_dest.php");
                exit;
            } else {
                echo "Erreur lors du téléchargement du fichier.";
            }
        } else {
            echo "Erreur lors du téléchargement du fichier.";
        }
    }
}
?>


    <div class="container mt-5">
        <h2>Modifier la destination</h2>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="destination_id" value="<?php echo $ligne['destination_id']; ?>">
            <div class="mb-3">
                <label for="nom_destination" class="form-label">Nom de la destination :</label>
                <input type="text" class="form-control" id="nom_destination" name="nom_destination" value="<?php echo $ligne['nom_destination']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description :</label>
                <textarea class="form-control" id="description" name="description" rows="4" required><?php echo $ligne['description']; ?></textarea>
            </div>
            <div class="mb-3">
                <label for="prix" class="form-label">Prix :</label>
                <input type="number" step="0.01" class="form-control" id="prix" name="prix" value="<?php echo $ligne['prix']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="image_dest" class="form-label">URL de l'Image :</label>
                <input type="file" class="form-control" id="image_dest" name="image_dest" >
            </div><br>
            <button type="submit" class="btn btn-primary">Valider la modification</button>
        </form>
    </div>
</body>
</html>


