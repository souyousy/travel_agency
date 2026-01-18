<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des guides</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fira+Code&display=swap');

        /* Section destinations Start */
        .main-txt {
            text-align: center;
            margin-top: 70px;
            font-weight: 600;
            text-shadow: 0px 1px 1px black;
            font-family: 'Fira Code', monospace;
        }

        .main-txt h1 span {
            color: #ffa500;
        }

        /* guide */
        .flip-card {
            background-color: transparent;
            width: 250px;
            height: 300px;
            perspective: 1000px;
            border-radius: 30px;
            margin-bottom: 20px;
        }

        .flip-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            text-align: center;
            transition: transform 0.6s;
            transform-style: preserve-3d;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
            border-radius: 30px;
        }

        .flip-card:hover .flip-card-inner {
            transform: rotateY(180deg);
        }

        .flip-card-front,
        .flip-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            border-radius: 30px;
        }

        .flip-card-front {
            background-color: #bbb;
            color: black;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 30px;
        }

        .flip-card-front img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 30px;
        }

        .flip-card-back {
            background-color: #ffa500;
            color: black;
            transform: rotateY(180deg);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            border-radius: 30px;
            padding: 20px;
            box-sizing: border-box;
        }

        .center-row {
            justify-content: center;
        }

        .boook3 {
            transition: 0.5s;
            width: 90px;
            background: white;
        }

        #boook:hover {
            background: rgb(230, 194, 104);
            color: white;
        }

        #boook2:hover {
            background: red;
            color: white;
        }

        .packages .col-md-4 {
            margin-bottom: 20px; /* Espacement entre les colonnes */
        }

        .centered-row {
            display: flex;
            justify-content: center;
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

    <div class="content">
        <div class="main-txt">
            <h1><span>L</span>istes des <span>guides</span></h1>
        </div>
        <a href="ajout_guide.php" class="btn btn-warning" style="margin-bottom:20px;width:1470px">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" fill="currentColor" class="bi bi-person-plus-fill" viewBox="0 0 16 16">
                <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
                <path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5z" />
            </svg>
        </a><br>

        <!-- Section destinations Start -->
        <div class="container mt-5" style="margin-top: 60px;">
            <?php
            include 'Testconnexion.php';

            $sql = 'SELECT guide_id, image_url, nom_prenom, langues_parles, pays_origine, specialites, prix FROM GuideTouristique';
            $stmt = $connexion->query($sql);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $numRows = count($results);

            if ($numRows > 0) {
                $rowCounter = 0;
                foreach ($results as $index => $row) {
                    // Ouvrir une nouvelle ligne toutes les 4 cartes
                    if ($index % 4 == 0) {
                        if ($index != 0) {
                            echo '</div>'; // Fermer la ligne précédente
                        }
                        echo '<div class="row centered-row">'; // Ouvrir une nouvelle ligne centrée
                    }

                    echo '<div class="col-md-3 d-flex justify-content-center">';
                    echo '<div class="flip-card">';
                    echo '<div class="flip-card-inner">';
                    echo '<div class="flip-card-front">';
                    echo '<img src="' . $row['image_url'] . '" alt="' . $row['nom_prenom'] . '">';
                    echo '</div>';
                    echo '<div class="flip-card-back">';
                    echo '<h4><strong>' . $row['nom_prenom'] . '</strong></h4>';
                    echo '<p>Langues parlées: <strong>' . $row['langues_parles'] . '</strong></p>';
                    echo '<p>Pays d\'origine: <strong>' . $row['pays_origine'] . '</strong></p>';
                    echo '<p>Specialités: <strong>' . $row['specialites'] . '</strong></p>';
                    echo '<h6>Price: <strong>' . $row['prix'] . ' DH</strong></h6>';
                    echo '<a href="update_guide.php?id=' . $row["guide_id"] . '" id="boook" class="btn btn-outline-warning boook3">Modifier</a>';
                    echo '<a href="supp_guide.php?id=' . $row["guide_id"] . '" id="boook2" class="btn btn-outline-danger boook3" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer cette destination?\');">Supprimer</a>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
                echo '</div>'; // Fermer la dernière ligne
            }
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
