<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>listeutilisateurs </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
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

       

        
        @import url('https://fonts.googleapis.com/css2?family=Fira+Code&display=swap');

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


        .mama{
          background-color:black;
          color:white;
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



<h1 class="mt-5" >Listes des Utilisateurs</h1>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>

<br>
<br>
<br>




  <?php

  $count = 0;

  include_once("Testconnexion.php");

  $query = "select identifiant, nom, prenom, telephone, email, mdp from utilisateur";

  $pdostmt = $connexion->prepare($query);

  $pdostmt->execute();
   
?>



<table id="example" class="table table-striped" style="width:100%">
    <thead>
      <tr class="mama">
        <th>Identifiant</th>
        <th>Nom</th>
        <th>Prenom</th>
        <th>Téléphone</th>
        <th>email</th>
        <th>Mot de passe</th>
        <th></th>
        <th></th>
      </tr>
    </thead>
    <tbody>
    <?php
    while ($ligne = $pdostmt->fetch(PDO::FETCH_ASSOC)) :
      $count++;
    ?>
      <tr>
        <td> <?php echo $ligne["identifiant"]; ?></td>
        <td> <?php echo $ligne["nom"]; ?></td>
        <td> <?php echo $ligne["prenom"]; ?></td>
        <td> <?php echo $ligne["telephone"]; ?></td>
        <td> <?php echo $ligne["email"]; ?></td>
        <td> <?php echo $ligne["mdp"]; ?></td>
        <td>
        <a href="Testupdate.php?id=<?php echo $ligne["identifiant"] ?>" class="btn btn-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="23" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
              <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z" />
            </svg>
          </a>
        </td>
        <td>
          <!-- Bouton au lieu de lien pour Supprimer -->

            <a href="TestDelete.php?id=<?php echo $ligne["identifiant"]; ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')" class="btn btn-danger">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="24" height="24">
                    <path d="M0 0h24v24H0z" fill="none" />
                    <path d="M19 6h-4V5c0-1.1-.9-2-2-2h-4c-1.1 0-2 .9-2 2v1H5c-.55 0-1 .45-1 1v2c0 .55.45 1 1 1v12c0 .55.45 1 1 1h12c.55 0 1-.45 1-1V10c.55 0 1-.45 1-1v-2c0-.55-.45-1-1-1zm-9-1h4v1h-4V5zm5 14H9v-7h6v7zm2-9H7V9h10v1z" />
                    </svg>
            </a>


          </div>
          </div>
          </div>
        </td>
      </tr>
    <?php
    endwhile;
    ?>
  </table>
  
</body>

</html>















