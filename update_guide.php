<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>update guides</title>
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
            font-size: 22px;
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
        $query = "SELECT guide_id, nom_prenom, langues_parles, pays_origine, specialites, prix, image_url FROM GuideTouristique WHERE guide_id = :guide_id";
        $pdostmt = $connexion->prepare($query);
        $pdostmt->execute(["guide_id" => $_GET["id"]]);
        $ligne = $pdostmt->fetch(PDO::FETCH_ASSOC);
        $pdostmt->closeCursor();
    }
    ?>
    

    <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_FILES["image_url"]["name"]) && !empty($_POST)) {
        if ($_FILES["image_url"]["error"] == UPLOAD_ERR_OK) {
            $uploadDir = 'images_dest/';
            $filename = basename($_FILES["image_url"]["name"]);
            $targetFilePath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES["image_url"]["tmp_name"], $targetFilePath)) {
                $imagePath = $targetFilePath;

                $query = "UPDATE GuideTouristique SET nom_prenom = :nom_prenom, langues_parles = :langues_parles, pays_origine = :pays_origine, prix = :prix, image_url = :image_url WHERE guide_id = :guide_id";
                $pdostmt = $connexion->prepare($query);
                $pdostmt->execute([
                    "guide_id" => $_POST["guide_id"],
                    "nom_prenom" => $_POST["nom_prenom"],
                    "langues_parles" => $_POST["langues_parles"],
                    "pays_origine" => $_POST["pays_origine"],
                    "prix" => $_POST["prix"],
                    "image_url" => $imagePath
                ]);
                $pdostmt->closeCursor();
                header("Location:listes_guides.php");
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
        <h2>Modifier les informations de guide </h2>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="guide_id" value="<?php echo $ligne['guide_id']; ?>">
            <div class="mb-3">
                <label for="nom_prenom" class="form-label">Nom et prenom de guide :</label>
                <input type="text" class="form-control" id="nom_prenom" name="nom_prenom" value="<?php echo $ligne['nom_prenom']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="langues_parles" class="form-label">Langues qui parle :</label>
                <textarea class="form-control" id="langues_parles" name="langues_parles" rows="2" required><?php echo $ligne['langues_parles']; ?></textarea>
            </div>
            <div class="mb-3">
                <label for="pays_origine" class="form-label">Pays d'origine :</label>
                <textarea class="form-control" id="pays_origine" name="pays_origine" rows="2" required><?php echo $ligne['pays_origine']; ?></textarea>
            </div>
            <div class="mb-3">
                <label for="specialites" class="form-label">Spécialites :</label>
                <textarea class="form-control" id="specialites" name="specialites" rows="2" required><?php echo $ligne['specialites']; ?></textarea>
            </div>
            <div class="mb-3">
                <label for="prix" class="form-label">Prix :</label>
                <input type="text" step="0.01" class="form-control" id="prix" name="prix" value="<?php echo $ligne['prix']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="image_url" class="form-label">URL de l'Image :</label>
                <input type="file" class="form-control" id="image_url" name="image_url" >
            </div><br>
            <button type="submit" class="btn btn-primary">Update la modification</button>
        </form>
    </div>
</body>
</html>


