<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Listeclients</title>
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
            background-color:  #d0d0d1;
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
                <li><a href="listereservations.php">Résérvations</a></li>
                <li><a href="listes_reservationsannules.php">Résérvts annulées</a></li>
                <li><a href="listes_dest.php">Gestion</a></li> 
                <li><a href="logout.php">deconnecter</a></li> 

            </ul>
        </nav>
    </header>

<h1 class="mt-5"> Listes des clients</h1>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>

<br>
<br>
<br>

<?php

include_once("Testconnexion.php");
$count=0;

$query="SELECT numero_cin,nom_et_prenom,telephone,email,adresse,cin_recto from Clients";
$pdostmt=$connexion->prepare($query);
$pdostmt->execute();
?>
<table id="example" class="table table-striped" style="width:100%">
        <thead>
            <tr>
                <th>ID de client</th>
                <th>Nom et Prenom</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Adresse</th>
                <th>CIN</th>
            </tr>
        </thead>

<?php
while ($ligne=$pdostmt->fetch(PDO::FETCH_ASSOC)):
  $count++;
?>

<tr>
    <td> <?php echo $ligne["numero_cin"]; ?></td>
    <td> <?php echo $ligne["nom_et_prenom"]; ?></td>
    <td> <?php echo $ligne["telephone"] ;?></td>
    <td> <?php echo $ligne["email"] ;?></td>
    <td> <?php echo $ligne["adresse"] ;?></td>
    <td> <img height="60px" width="60px" src=<?php echo $ligne["cin_recto"] ;?>></td>
    
        

</tr>

<?php
endwhile;
?>
</table>
<?php
  // include_once("footer.php");
?>
</body>
</html>