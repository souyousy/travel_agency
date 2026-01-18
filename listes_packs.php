<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des utilisateurs</title>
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

        /* packs */
        .packages .card {
            margin-bottom: 20px; /* Espacement entre les cartes */
            border-radius: 20px;
            border: none;
            box-shadow: rgba(0, 0, 0, 0.388) 0px 4px 5px;
            background: whitesmoke;
            cursor: pointer;
            transition: 0.3s ease-out;
        }

        .packages .card:hover {
            box-shadow: 1px 1px 15px rgba(0, 0, 0, 0.676);
            transform: translate(5px, 0);
        }

        .packages .card img {
            border-radius: 20px;
            transition: 0.7s;
            padding: auto;
            -webkit-filter: grayscale(0) blur(0);
            filter: grayscale(100%) blur(1px);
            -webkit-transition: 0.3s ease-in-out;
            transition: 0.3s ease-in-out;
        }

        .packages .card img:hover {
            -webkit-filter: grayscale(100%) blur(0px);
            filter: grayscale(0) blur(0);
            cursor: pointer;
        }

        .packages .card .card-body {
            background: transparent;
        }

        .packages .card .card-body h3 {
            font-size: 25px;
            font-weight: 600;
        }

        .packages .card .card-body #a {
            background: none;
            color: black;
        }

        .packages .card .card-body p {
            font-size: 15px;
        }

        .checked {
            color: rgb(255, 208, 0);
        }

        .packages .card .card-body h6 {
            font-size: 20px;
        }

        .packages .card .card-body a {
            padding: 10px;
            text-decoration: none;
            border-radius: 5px;
        }

        .boook3 {
            transition: 0.5s;
            width: 150px;
        }

        #boook:hover {
            background: #ffa600b7;
            color: whitesmoke;
        }

        #boook2:hover {
            background: red;
            color: whitesmoke;
        }

        .packages .col-md-4 {
            margin-bottom: 20px; /* Espacement entre les colonnes */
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
            <h1 class="main-txt"><span>L</span>istes des <span>packes</span></h1>
        </div>

        <a href="ajout_pack.php" class="btn btn-warning" style="margin-bottom:20px;width:1470px">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" fill="currentColor" class="bi bi-person-plus-fill" viewBox="0 0 16 16">
                <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
                <path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5z" />
            </svg>
        </a><br>
        <!-- Section packs Start -->
        <section class="packages" id="packages">
            <div class="container">
                <div class="row" style="margin-top: 60px;">
                    <?php
                    include 'Testconnexion.php';
                    $sql = 'SELECT * FROM packes';
                    $stmt = $connexion->query($sql);
                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    $numRows = count($results);
                    if ($numRows > 0) {
                        foreach ($results as $row) {
                            echo '<div class="col-md-4 py-3 py-md-0">';
                            echo '<div class="card">';
                            echo '<img src="' . $row['image_url'] . '" alt="' . $row['nom_ville'] . '">';
                            echo '<div class="card-body">';
                            echo '<h3>' . $row['nom_ville'] . '</h3>';
                            echo '<p>' . $row['description'] . '</p>';
                            echo '<div class="star">';
                            echo '<i class="fa-solid fa-star checked"></i>';
                            echo '<i class="fa-solid fa-star checked"></i>';
                            echo '<i class="fa-solid fa-star checked"></i>';
                            echo '<i class="fa-solid fa-star checked"></i>';
                            echo '<i class="fa-solid fa-star checked"></i>';
                            echo '</div>';
                            echo '<h6>Price: <strong>' . $row['prix'] . ' DH</strong></h6><br>';
                            echo '<a href="update_pack.php?id=' . $row["id"] . '" id="boook" class="btn btn-outline-warning boook3">Modifier</a>&nbsp&nbsp';
                            echo '<a href="supp_pack.php?id=' . $row["id"] . '" id="boook2" class="btn btn-outline-danger boook3" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer cette destination?\');">Supprimer</a>';
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } 
                    ?>
                </div>
            </div>
        </section>
        <!-- Section packs End -->
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
                    