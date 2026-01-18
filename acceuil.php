<?php
$error_message = " ";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="stl.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">
    <title>Agence de voyage</title>
</head>

<body>
    <header class="main-head">
        <nav>
            <h1 id="logo"><img src="images/logoo.png" alt="Logo" style="height: 75px; vertical-align: middle;"><span>T</span>ravel.<span>W</span>ord</h1>
            <ul>
                <li class="submenu"><a href="acceuil.php">Accueil</a></li>
                <li class="submenu"><a href="#services">Services</a></li>
                <li class="submenu"><a href="destinations.php">Destinations</a></li>
                <li class="submenu"><a href="#" id="button">Packes</a></li>
                <li class="submenu"><a href="guideT.php">Guides</a></li>
                <li class="submenu"><a href="TestLogin.php" id="button">connection</a></li>
            </ul>
        </nav>
    </header>
    <div class="home">
        <div class="content">
            <h5>Les meilleures destinations : </h5>
            <h2>Visit <span class="changecontent"></span></h2>
            <p class="animated-title">Explorez les merveilles du monde avec notre site de voyage, offrant des destinations exotiques, des séjours personnalisés et des expériences inoubliables.</p>
            <a href="#reserver">Reservez-maintenant</a>
        </div>
    </div>





    <!-- login -->
    <div class="body">
        <form class="form" method="post" action="login.php">
            <div class="close-button ">
                <img src="images/close.png" alt="Close" class="close" width="20px">
            </div>
            <p class="title">Veuillez se connecter </p>
            <p class="message"></p>
            <div class="flex">
                <label>
                    <input required="" placeholder="" type="text" class="input" name="identifiant">
                    <span>Identifier</span>
                </label>
                <label>
                    <input required="" placeholder="" type="password" class="input" name="mdp">
                    <span>Mot de passe</span>
                </label>
            </div>
            <div style="color: red; font-weight: bold;"><?php echo $error_message; ?></div>

            <button class="button submit" type="submit">
                <span class="button__text">Valider</span>
                <span class="button__icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="svg">
                        <path d="M20.285,2.861c-1.291-1.292-3.385-1.292-4.676,0L8.004,10.466l-3.613-3.613c-1.292-1.292-3.385-1.292-4.676,0c-1.292,1.292-1.292,3.385,0,4.676l6.612,6.613c1.292,1.291,3.385,1.291,4.676,0L20.285,7.537C21.577,6.245,21.577,4.152,20.285,2.861z"></path>
                    </svg>
                </span>
            </button>
            <p class="signin">Vous n'avez pas de compte <a href="Testinscription.php" style="font-size: 0.9rem;">Sign up</a></p>
        </form>
    </div>







    <!-- destinations -->
    <div class="container mt-4 reserver" id="reserver" class="reserver">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <form class="booking-form d-flex align-items-center" action="#" method="post">
                <input type="text" name="depart" class="form-control me-2" placeholder="Départ">
                <select name="destination" class="form-control me-2">
                    <option value="" disabled selected>Destination</option>
                    <option value="Dubaï">Dubaï</option>
                    <option value="Islande">Islande</option>
                    <option value="Italie">Italie</option>
                    <option value="Égypte">Égypte</option>
                    <option value="Los Angeles">Los Angeles</option>
                    <option value="Monaco">Monaco</option>
                    <option value="Paris">Paris</option>
                    <option value="Thaïlande">Thaïlande</option>
                    <option value="Tokyo">Tokyo</option>
                </select>
                
                <a href="#reserver"><button type="submit" class=" btn-search " id="#reserver">rechercher</button></a>
            </form>
        </div>
    </div>
</div>





<!-- php destination -->
<section class="destinations" id="destinations">
<div class="container">
<div class="row" style="margin-top: 20px;">

<?php
include_once("Testconnexion.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Vérifier si le champ destination est rempli
    if (isset($_POST['destination'])) {
        $destination = $_POST['destination'];

        $sql = "SELECT nom_destination, description, prix, image_dest FROM Destinations WHERE nom_destination = :destination";
        $stmt = $connexion->prepare($sql);
        $stmt->bindParam(':destination', $destination);
        $stmt->execute();

        $destinations = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($destinations)) {
            echo '<div id="destinations-section" class="main-txt"><h1>Available <span>Destinations</span></h1><div class="row" style="margin-top: 30px;">';
            foreach ($destinations as $destination) {
                echo '<div class="col-md-4 py-3 py-md-0">';
                echo '<div class="card">';
                echo '<img src="' . htmlspecialchars($destination['image_dest']) . '" alt="' . htmlspecialchars($destination['nom_destination']) . '">';
                echo '<div class="card-body">';
                echo '<h3>' . htmlspecialchars($destination['nom_destination']) . '</h3>';
                echo '<p>' . htmlspecialchars($destination['description']) . '</p>';
                echo '<div class="star">';
                echo '<i class="fa-solid fa-star checked"></i>';
                echo '<i class="fa-solid fa-star checked"></i>';
                echo '<i class="fa-solid fa-star checked"></i>';
                echo '<i class="fa-solid fa-star checked"></i>';
                echo '<i class="fa-solid fa-star "></i>';
                echo '</div>';
                echo '<h6>Price: <strong>' . htmlspecialchars($destination['prix']) . ' DH</strong></h6><br>';
                echo '<a href="Ajoutclients.php" id="#reserver" class="btn btn-outline-warning">Réservez</a>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
            echo '</div></div>';
        } else {
            echo '<div id="destinations-section" class="mt-5"><p>No destinations available for the selected choice.</p></div>';
        }
    } else {
        echo '<div id="destinations-section" class="mt-5"><p>Merci de selectionner une destination.</p></div>';
    }
}
?>
</div>
    </div>
</section>

















    <!-- services -->
    <section class="services" id="services">
        <div class="container">

            <div class="main-txt">
                <h1><span>S</span>ervices</h1>
            </div>

            <div class="row" style="margin-top: 30px;">

                <div class="col-md-4 py-3 py-md-0">

                    <div class="card">
                        <i class="fas fa-hotel"></i>
                        <div class="card-body">
                            <h3>Affordable Hotel</h3>
                            <p>Hôtel abordable offrant un séjour confortable à un prix accessible .</p>
                        </div>
                    </div>

                </div>
                <div class="col-md-4 py-3 py-md-0">

                    <div class="card">
                        <i class="fas fa-box icon-example"></i>
                        <div class="card-body">
                            <h3>Food & Drinks</h3>
                            <p>Un assortiment délicieux de plats et de boissons pour satisfaire tous</p>
                        </div>
                    </div>

                </div>
                <div class="col-md-4 py-3 py-md-0">

                    <div class="card">
                        <i class="fas fa-bullhorn"></i>
                        <div class="card-body">
                            <h3>Safty Guide</h3>
                            <p> Des conseils pratiques pour assurer la sécurité et le bien-être de tous.</p>
                        </div>
                    </div>

                </div>

            </div>

            <div class="row" style="margin-top: 30px;">

                <div class="col-md-4 py-3 py-md-0">

                    <div class="card">
                        <i class="fas fa-globe-asia"></i>
                        <div class="card-body">
                            <h3>Around The World</h3>
                            <p>Une exploration captivante des cultures et des merveilles du monde entier.</p>
                        </div>
                    </div>

                </div>
                <div class="col-md-4 py-3 py-md-0">

                    <div class="card">
                        <i class="fas fa-plane"></i>
                        <div class="card-body">
                            <h3>Fastest Travel</h3>
                            <p>Rapidité et efficacité pour des voyages sans perte de temps.</p>
                        </div>
                    </div>

                </div>
                <div class="col-md-4 py-3 py-md-0">

                    <div class="card">
                        <i class="fas fa-hiking"></i>
                        <div class="card-body">
                            <h3>Adventures</h3>
                            <p>Découvertes excitantes et défis inoubliables pour les aventuriers en quête d'adrénaline.</p>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>
    <script>
        function showLoginForm() {
            document.querySelector(".body").style.display = "flex";
        }

        // Fonction pour masquer le formulaire de connexion
        function hideLoginForm() {
            document.querySelector(".body").style.display = "none";
        }

        // Écouteur d'événement pour le clic sur le bouton
        document.getElementById("button").addEventListener("click", showLoginForm);

        // Écouteur d'événement pour le clic sur l'image "close"
        document.querySelector(".close").addEventListener("click", hideLoginForm);
    </script>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7ozIR5DbsHgPkrwev+1L3GJL/Uqqr8IP5Iy" crossorigin="anonymous"></script>

</html>
