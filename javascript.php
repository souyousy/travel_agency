<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>listereservations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fira+Code&display=swap');
        body {
            font-family: 'Fira Code', monospace;
            font-size: 1.8rem; /* Ajustez la taille de la police selon vos besoins */
        }

        html {
            font-size: 62.5%;
        }

        li {
            font-size: 2rem;
        }

        a {
            color: #ffffff;
            text-decoration: none;
            font-size: 2rem;
        }

        /* HEADER */
        .main-head {
            color: #000000;
            background-color: #d0d0d1;
            width: 80%;
            margin: 10px auto;
            border-radius: 20px;
        }

        nav {
            min-height: 10vh;
            display: flex;
            align-items: center;
            width: 100%;
            margin: auto;
            padding: 2rem;
            min-height: 10vh;
        }

        nav ul {
            display: flex;
            flex: 1 1 40rem;
            justify-content: space-around;
            align-items: center;
            list-style: none;
        }

        nav ul li a {
            text-decoration: none;
            color: black; 
            padding: 30px;
            font-family: 'Fira Code', monospace;
            font-weight: bold;
            transition: color 0.3s; /* Ajouter la transition pour la couleur du texte */
        }

        nav ul li a:hover {
            color: #ffa500;
        }
    </style>
</head>

<body>
<header class="main-head">
    <nav>
        <ul>
            <li><a href="TestListesUtilisateurs.php">Utilisateurs</a></li>
            <li><a href="ListeClients.php">Clients</a></li>
            <li><a href="Listevoyages.php">Voyages</a></li>
            <li><a href="listereservations.php">Réservations</a></li>
            <li><a href="listes_reservationsannules.php">Résérvts annulées</a></li>
            <li><a href="listes_dest.php">Gestion</a></li> 
        </ul>
    </nav>
</header>

<h1 class="mt-5">Listes des reserveurs </h1>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>

<br>
<br>
<br>

<?php
$count=0;
include_once("Testconnexion.php");

$query = "SELECT reservation_id,numero_cin,date_reservation,nombre_chambres,type_chambre,commentaire from  Reservations ";

$pdostmt = $connexion->prepare($query); 
$pdostmt->execute();

session_start();

               
?>


<table id="example" class="table table-striped" style="width:100%">
    <thead>
        <tr>
            <th>ID de reservation</th>
            <th>ID de client</th>
            <th>Date de reservation</th>
            <th>Nombre des chambres</th>
            <th>Type des chambres</th>
            <th>Demandes Spéciales</th>
            
        </tr>
    </thead>
    <tbody>
    <?php while ($ligne = $pdostmt->fetch(PDO::FETCH_ASSOC)):
          $count++;
          ?>
        <tr>
            <td><?php echo $ligne["reservation_id"]; ?></td>
            <td><?php echo $ligne["numero_cin"]; ?></td>
            <td><?php echo $ligne["date_reservation"]; ?></td>
            <td><?php echo $ligne["nombre_chambres"]; ?></td>
            <td><?php echo $ligne["type_chambre"]; ?></td>
            <td><?php echo $ligne["commentaire"]; ?></td>
            <td>
                    <a href="delresertannule.php?delete_id=<?php echo $ligne["reservation_id"]; ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette réservation ?');">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="24" height="24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <path d="M19 6h-4V5c0-1.1-.9-2-2-2h-4c-1.1 0-2 .9-2 2v1H5c-.55 0-1 .45-1 1v2c0 .55.45 1 1 1v12c0 .55.45 1 1 1h12c.55 0 1-.45 1-1V10c.55 0 1-.45 1-1v-2c0-.55-.45-1-1-1zm-9-1h4v1h-4V5zm5 14H9v-7h6v7zm2-9H7V9h10v1z" />
                    </svg>
                    </a>
                </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
</body>
</html>



























<?php
include_once("Testconnexion.php");
$count=0;
// Requête pour récupérer les réservations annulées avec les informations des voyages correspondants
$query = "
    SELECT 
        Reservations.reservation_id,
        Reservations.numero_cin,
        Reservations.voyage_id,
        Reservations.date_reservation,
        Voyages.date_depart
    FROM 
        Reservations
    JOIN 
        Voyages
    ON 
        Reservations.voyage_id = Voyages.voyage_id
    WHERE 
        Voyages.date_depart < CURDATE()";

$pdostmt = $connexion->prepare($query); 
$pdostmt->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>listereservationsannules</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fira+Code&display=swap');
        body {
            font-family: 'Fira Code', monospace;
            font-size: 1.8rem; /* Ajustez la taille de la police selon vos besoins */
        }

        html {
            font-size: 62.5%;
        }

        li {
            font-size: 2rem;
        }

        a {
            color: #ffffff;
            text-decoration: none;
            font-size: 2rem;
        }

        /* HEADER */
        .main-head {
            color: #000000;
            background-color: #d0d0d1;
            width: 80%;
            margin: 10px auto;
            border-radius: 20px;
        }

        nav {
            min-height: 10vh;
            display: flex;
            align-items: center;
            width: 100%;
            margin: auto;
            padding: 2rem;
            min-height: 10vh;
        }

        nav ul {
            display: flex;
            flex: 1 1 40rem;
            justify-content: space-around;
            align-items: center;
            list-style: none;
        }

        nav ul li a {
            text-decoration: none;
            color: black; 
            padding: 30px;
            font-family: 'Fira Code', monospace;
            font-weight: bold;
            transition: color 0.3s; /* Ajouter la transition pour la couleur du texte */
        }

        nav ul li a:hover {
            color: #ffa500;
        }
    </style>
</head>

<body>
    <header class="main-head">
        <nav>
            <ul>
                <li><a href="TestListesUtilisateurs.php">Utilisateurs</a></li>
                <li><a href="ListeClients.php">Clients</a></li>
                <li><a href="Listevoyages.php">Voyages</a></li>
                <li><a href="listereservations.php">Réservations</a></li>
                <li><a href="listes_reservationsannules.php">Résérvts annulées</a></li>
                <li><a href="listes_dest.php">Gestion</a></li> 

            </ul>
        </nav>
    </header>

    <h1 class="mt-5">Listes des réservations annulées</h1>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>

    <br><br><br>

    <table id="example" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th>ID de réservation</th>
                <th>ID de voyage</th>
                <th>ID de client</th>
                <th>Date d'expiration</th>
                <th>Date de réservation</th>
                
            </tr>
        </thead>
        <tbody>
        <?php while ($ligne = $pdostmt->fetch(PDO::FETCH_ASSOC)):
              $count++;
              ?>
            <tr>
                <td><?php echo $ligne["reservation_id"]; ?></td>
                <td><?php echo $ligne["voyage_id"]; ?></td>
                <td><?php echo $ligne["numero_cin"]; ?></td>
                <td><?php echo $ligne["date_depart"]; ?></td>
                <td><?php echo $ligne["date_reservation"]; ?></td>
                <td>
                    <a href="delresertannule.php?delete_id=<?php echo $ligne["reservation_id"]; ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette réservation ?');">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="24" height="24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <path d="M19 6h-4V5c0-1.1-.9-2-2-2h-4c-1.1 0-2 .9-2 2v1H5c-.55 0-1 .45-1 1v2c0 .55.45 1 1 1v12c0 .55.45 1 1 1h12c.55 0 1-.45 1-1V10c.55 0 1-.45 1-1v-2c0-.55-.45-1-1-1zm-9-1h4v1h-4V5zm5 14H9v-7h6v7zm2-9H7V9h10v1z" />
                    </svg>
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>