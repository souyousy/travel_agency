<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="stl.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">
    <title>Guides</title>

    <style>
        /* menue */
        li {
            font-size: 1rem;
        }

        a {
            color: #ffffff;
            text-decoration: none;
            font-size: 1.2rem;
        }

        body {
            font-family: "Poppins", sans-serif;
        }

        .main-head {
            color: #000000;
            background-color: #e7e8ea;
        }

        nav {
            min-height: 5vh;
            display: flex;
            align-items: center;
            width: 95%;
            margin: auto;
            padding: 0.2rem;
        }

        nav ul {
            display: flex;
            flex: 1 1 20rem;
            justify-content: space-around;
            align-items: center;
            list-style: none;
        }

        ul li {
            list-style-type: none;
            display: inline-block;
            transition: 0.7s all;
        }

        ul li:hover {
            background-color: #ffa500;
            border-radius: 30px;
        }

        nav ul li {
            font-size: 1rem;
        }

        nav ul li a {
            text-decoration: none;
            color: #000000;
            padding: 10px;
            font-family: "Pacifico", cursive;
            font-size: 1rem;
        }

        #logo {
            flex: 2 1 80rem;
            font-family: "Dancing Script", cursive;
            font-weight: bold;
            font-size: 40px;
        }

        #logo span {
            color: #ffa500;
        }

        nav ul ul {
            display: none;
            position: absolute;
            top: 100%;
            border-radius: 0 0 10px 10px;
        }

        .submenu:hover>ul {
            display: block;
            border-radius: 30px;
        }

        .submenu {
            position: relative;
        }

        .submenu a {
            padding: 10px 20px;
            font-size: 1.1rem;
            text-decoration: none;
        }

        .submenu ul {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
        }

        .submenu ul li {
            width: 100%;
            float: none;
            display: list-item;
        }

        .submenu ul a {
            padding: 15px 30px;
            color: #000000;
            font-size: 1rem;
            text-decoration: none;
        }

        .submenu:hover ul {
            display: block;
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

        .flip-card-back h4, .flip-card-back p, .flip-card-back h6 {
            font-family: "Poppins", sans-serif;
            margin: 5px 0;
        }

        .flip-card-back h4 {
            font-size: 1.2rem;
        }

        .flip-card-back p, .flip-card-back h6 {
            font-size: 1rem;
        }

        .center-row {
            justify-content: center;
        }

        .centered-row {
            display: flex;
            justify-content: center;
        }
    </style>
</head>

<body>
    <header class="main-head">
        <nav>
            <h1 id="logo"><img src="images/logoo.png" alt="Logo" style="height: 75px; vertical-align: middle;"><span>T</span>ravel.<span>W</span>ord</h1>
            <ul>
                <li class="submenu"><a href="acceuil.php">Accueil</a></li>
                <li class="submenu"><a href="#services">Services</a></li>
                <li class="submenu"><a href="destinations.php">Destinations</a></li>
                <li class="submenu"><a href="TestLogin.php">Packes</a></li>
                <li class="submenu"><a href="#">Guides</a></li>
                <li class="submenu"><a href="TestLogin.php" id="button">connection</a></li>
            </ul>
        </nav>
    </header>

    <div class="main-txt">
        <h1 class="section-title bg-white text-center px-3" style="margin-top: 30px; font-family: Pacifico, cursive;">
            <span style="color:#ffa500;">G</span>uides
        </h1>
    </div>
    <div class="container mt-5" style="margin-top: 60px;">
        <?php
        include 'Testconnexion.php';

        $sql = 'SELECT guide_id, image_url, nom_prenom, langues_parles, pays_origine, specialites, prix FROM GuideTouristique';
        $stmt = $connexion->query($sql);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $numRows = count($results);

        if ($numRows > 0) {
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
                echo '<p>Spécialités: <strong>' . $row['specialites'] . '</strong></p>';
                echo '<h6>Prix: <strong>' . $row['prix'] . ' DH</strong></h6>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
            echo '</div>'; // Fermer la dernière ligne
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
