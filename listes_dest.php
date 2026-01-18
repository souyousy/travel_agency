<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des destinations</title>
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

        .destinations .card {
            margin-bottom: 40px;
            border-radius: 40px;
            border: none;
            box-shadow: rgba(0, 0, 0, 0.1) 0px 4px 12px;
        }

        .destinations .card img {
            border-radius: 40px;
            transition: 0.5s;
        }

        .destinations .card img:hover {
            transform: scale(1.1);
            border-radius: 0px;
        }

        .destinations .card .card-body {
            background: transparent;
        }

        .destinations .card .card-body h3 {
            font-size: 25px;
            font-weight: 600;
        }

        .destinations .card .card-body p {
            font-size: 15px;
        }

        .checked {
            color: #ffa500;
        }

        .star i {
            font-size: 15px;
        }

        .destinations .card .card-body h6 {
            font-size: 20px;
        }

        .destinations .card .card-body a {
            padding: 10px;
            text-decoration: none;
            background: #ffa500;
            color: white;
            border-radius: 5px;
        }

        /* Section destinations End */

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
            <h1><span>L</span>istes des <span>destinations</span></h1>
        </div>
        <a href="ajout_dest.php" class="btn btn-warning" style="margin-bottom:20px;width:1470px">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" fill="currentColor" class="bi bi-person-plus-fill" viewBox="0 0 16 16">
                <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
                <path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5z" />
            </svg>
        </a><br>

        <!-- Section destinations Start -->
        <section class="destinations" id="destinations">
            <div class="container">
                <div class="row" style="margin-top: 60px;">
                    <?php
                    include 'Testconnexion.php';
                    $sql = 'SELECT * FROM Destinations';
                    $stmt = $connexion->query($sql);
                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    $numRows = count($results);
                    if ($numRows > 0) {
                        foreach ($results as $row) {
                            echo '<div class="col-md-4 py-3 py-md-0">';
                            echo '<div class="card">';
                            echo '<img src="' . $row['image_dest'] . '" alt="' . $row['nom_destination'] . '">';
                            echo '<div class="card-body">';
                            echo '<h3>' . $row['nom_destination'] . '</h3>';
                            echo '<p>' . $row['description'] . '</p>';
                            echo '<div class="star">';
                            echo '<i class="fa-solid fa-star checked"></i>';
                            echo '<i class="fa-solid fa-star checked"></i>';
                            echo '<i class="fa-solid fa-star checked"></i>';
                            echo '<i class="fa-solid fa-star checked"></i>';
                            echo '<i class="fa-solid fa-star "></i>';
                            echo '</div>';
                            echo '<h6>Price: <strong>' . $row['prix'] . ' DH</strong></h6><br>';
                            echo '<a href="update_dest.php?id=' . $row["destination_id"] . '" id="boook" class="btn btn-warning">Modifier</a>&nbsp&nbsp';
                            echo '<a href="supp_dest.php?id=' . $row["destination_id"] . '" id="boook" class="btn bg-danger" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer cette destination?\');">Supprimer</a>';
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } 
                    ?>
                </div>
            </div>
        </section>
        <!-- Section destinations End -->
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>
</body>
</html>
