<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Listevoyages</title>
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
            width: 100%;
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
            <li><a href="logout.php">deconnecter</a></li> 


        </ul>
    </nav>
</header>

<h1 class="mt-5">Listes des voyageurs </h1>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>

<br>
<br>
<br>

<?php
$count=0;

include_once("Testconnexion.php");

$query = "SELECT voyage_id, numero_cin ,depart,destination_name,date_depart,date_retour,nombre_adultes,nombre_enfants from Voyages ";

$pdostmt = $connexion->prepare($query); 
$pdostmt->execute();

session_start();
                
?>


<table id="example" class="table table-striped" style="width:100%">
    <thead>
        <tr>
            <th>ID de voyage</th>
            <th>ID de client</th>
            <th>Départ</th>
            <th>Nom de destination</th>
            <th>Date de départ</th>
            <th>Date de retour</th>
            <th>Nombre des adultes</th>
            <th>Nombre des enfants</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($ligne = $pdostmt->fetch(PDO::FETCH_ASSOC)):
          $count++;
        ?>
        <tr>
            <td><?php echo $ligne["voyage_id"]; ?></td>
            <td><?php echo $ligne["numero_cin"]; ?></td>
            <td><?php echo $ligne["depart"]; ?></td>
            <td><?php echo $ligne["destination_name"]; ?></td>
            <td><?php echo $ligne["date_depart"]; ?></td>
            <td><?php echo $ligne["date_retour"]; ?></td>
            <td><?php echo $ligne["nombre_adultes"]; ?></td>
            <td><?php echo $ligne["nombre_enfants"]; ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
</body>
</html>
