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
    <title>Packs</title>
    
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
    background-color:#e7e8ea;

}

nav {
    min-height: 5vh;
    display: flex;
    align-items: center;
    width:95%;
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
    font-size: 1rem; /* Réduire la taille de la police des éléments du menu */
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

.submenu:hover > ul {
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


.main-txt h1{
    text-align: center;
    margin-top: 50px;
    font-weight: 600;
    text-shadow: 0px 1px 1px black;
    font-family: "Pacifico", cursive;
}

.main-txt h1 span{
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
            transform: translate(5px, 0 );
        }

        .packages .card img {
            border-radius: 20px;
            transition: 0.7s;
            padding: auto;
            /* -webkit-filter: grayscale(0) blur(0); */
            /* filter: grayscale(100%) blur(1px); */
            -webkit-transition: 0.3s ease-in-out;
            transition: 0.3s ease-in-out;
        }

        .packages .card img:hover {
            /* -webkit-filter: grayscale(100%) blur(0px); */
            /* filter: grayscale(0) blur(0); */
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
            color: #ffa500;
            border-radius: 5px;
        }

        #boook {
            transition: 0.5s;
            margin-left: 85px;
            width: 150px;
        }

        #boook:hover {
            background: #ffa500;
            color: whitesmoke;
        }

        .packages .col-md-4 {
            margin-bottom: 20px; /* Espacement entre les colonnes */
        }
        </style>
    </head>
    <body>
    <header class="main-head">
            <nav>
                <h1 id="logo" ><img src="images/logoo.png" alt="Logo" style="height: 75px; vertical-align: middle;" ><span>T</span>ravel.<span>W</span>ord</h1>
                <ul>
                    <li class="submenu"><a href="#services">Services</a></li>
                    <li class="submenu"><a href="destinations.php">Destinations</a></li>
                    <li class="submenu"><a href="#">Packes</a></li>
                    <li class="submenu"><a href="guideT.php">Guides</a></li>
                    <li class="submenu" ><a href="Logout.php" id="button">déconenecter</a></li>
                </ul>
            </nav>
            
        </header>

<section class="packages" id="packages">
    <div class="container">
        <div class="main-txt">
            <h1 class="section-title bg-white text-center px-3"    ><span>Nos P</span>ackes</h1>
        </div>
        <div class="row" style="margin-top: 60px;">
            <?php
            include 'Testconnexion.php';
            $sql = 'SELECT nom_ville, description, prix, image_url FROM packes';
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
                    echo '<a href="Ajoutclients.php" id="boook" class="btn btn-outline-warning ">Reservez</a>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
            } 
            ?>
        </div>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
