<?php
include_once("Testconnexion.php");

$error_message = ""; // Initialize an empty error message

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST["identifiant"]) && !empty($_POST["mdp"])) {
        // Vérification dans la base de données
        $query = "SELECT * FROM utilisateur WHERE identifiant = :identifiant AND mdp = :mdp";
        $pdostmt = $connexion->prepare($query);
        $pdostmt->execute([
            "identifiant" => $_POST["identifiant"],
            "mdp" => $_POST["mdp"]
        ]);

        if ($pdostmt->fetch()) {
            // Si l'utilisateur est trouvé dans la base de données, redirigez vers la page de menu
            header("Location: packs.php");
            exit();
        } else {
            // Si l'utilisateur n'est pas trouvé dans la base de données, vérifiez les identifiants spécifiés
            $identifiant_valide = "admin147"; // Remplacez "votre_identifiant" par l'identifiant valide
            $mdp_valide = "147"; // Remplacez "votre_mot_de_passe" par le mot de passe valide

            if ($_POST["identifiant"] === $identifiant_valide && $_POST["mdp"] === $mdp_valide) {
                // Si les identifiants spécifiés sont corrects, redirigez vers la page de menu
                header("Location: menu.php");
                exit();
            } else {
              $error_message = "identifiant ou mot de passe incorrecte";
          }
      }
    } else {
        $error_message = "Veuillez remplir tous les champs.";
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background-image: url(./images/desert.jpg);
      margin: 0;
    }

    .form {
      display: flex;
      flex-direction: column;
      gap: 6px;
      max-width: 450px;
      background-color: rgba(255, 255, 255, 0.8);
      padding: 20px;
      border-radius: 20px;
      border: 2px solid rgba(0, 0, 0, 0.1);
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .title {
      font-size: 28px;
      color:rgb(184, 134, 11);
      font-weight: 600;
      letter-spacing: -1px;
      position: relative;
      display: flex;
      align-items: center;
      padding-left: 30px;
    }

    .title::before, .title::after {
      position: absolute;
      content: "";
      height: 16px;
      width: 16px;
      border-radius: 50%;
      left: 0px;
      background-color: rgb(218, 165, 32);
    }

    .title::before {
      width: 18px;
      height: 18px;
      background-color: rgb(218, 165, 32);
    }

    .title::after {
      width: 18px;
      height: 18px;
      animation: pulse 1s linear infinite;
    }

    .signin {
      color: rgba(88, 87, 87, 0.822);
      font-size: 14px;
    }

    .signin {
      text-align: center;
    }

    .signin a {
      color: royalblue;
    }

    .signin a:hover {
      text-decoration: underline royalblue;
    }

    .flex {
      display: flex;
      width: 100%;
      gap: 6px;
    }

    .form label {
      position: relative;
    }

    .form label .input {
      width: 100%;
      padding: 10px 10px 20px 10px;
      outline: 0;
      border: 1px solid rgba(105, 105, 105, 0.397);
      border-radius: 10px;
    }

    .form label .input + span {
      position: absolute;
      left: 10px;
      top: 15px;
      color: grey;
      font-size: 0.9em;
      cursor: text;
      transition: 0.3s ease;
    }

    .form label .input:placeholder-shown + span {
      top: 15px;
      font-size: 0.9em;
    }

    .form label .input:focus + span, .form label .input:valid + span {
      top: 30px;
      font-size: 0.7em;
      font-weight: 600;
    }

    .form label .input:valid + span {
      color: green;
    }

    

    

    @keyframes pulse {
      from {
        transform: scale(0.9);
        opacity: 1;
      }

      to {
        transform: scale(1.8);
        opacity: 0;
      }
    }




    .button {
      position: relative;
      width: 200px;
      height: 40px;
      cursor: pointer;
      display: flex;
      margin: 20px auto 0;
      align-items: center;
      border: 1px  #17795E;
      background-color: rgb(184, 134, 11);
      overflow: hidden;
      padding: 5px;
      border-radius: 10px;
    }

    .button, .button__icon, .button__text {
      transition: all 0.3s;
    }

    .button .button__text {
      transform: translateX(22px);
      color: #fff;
      font-weight: 600;
    }

    .button .button__icon {
      position: absolute;
      transform: translateX(109px);
      height: 100%;
      width: 90px;
      background-color: rgb(218, 165, 32);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .button .svg {
      width: 20px;
      fill: #fff;
    }

    .button:hover {
      background-color: rgb(218, 165, 32);
    }

    .button:hover .button__text {
      color: transparent;
    }

    .button:hover .button__icon {
      width: 200px;
      transform: translateX(0);
    }

    .button:active .button__icon {
      background-color: #146c54;
    }

    .button:active {
      border: 1px solid #146c54;
    }
   
    .error-message{
      color:red;
      font-weight:bold;
    }
  </style>
</head>
<body>


<div class="body">
<form class="form" method="post"> 
   
  <p class="title">Veuillez se connecter </p>
    <p class="message"></p>
    <div class="flex">
      <label>
      <input required="" placeholder="" type="text" class="input"  name="identifiant">
      <span>Identifier</span>
      </label>
      <label>
      <input required="" placeholder="" type="password" class="input" name="mdp">
      <span>Mot de pass</span>
      </label>
      </div>
      <div class="error-message"><?php echo $error_message; ?></div>

  <!-- <button class="submit">Submit</button> -->
    <button class="button submit" type="submit" onclick="return Validation(document.getElementById('capchat').value)">
    <span class="button__text">Valider</span>
    <span class="button__icon">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="svg">
    <path d="M20.285,2.861c-1.291-1.292-3.385-1.292-4.676,0L8.004,10.466l-3.613-3.613c-1.292-1.292-3.385-1.292-4.676,0c-1.292,1.292-1.292,3.385,0,4.676l6.612,6.613c1.292,1.291,3.385,1.291,4.676,0L20.285,7.537C21.577,6.245,21.577,4.152,20.285,2.861z"></path>
    </svg>
    </span>
    </button>
    <p class="signin">Vous n'avez pas un compte <a href="Testinscription.php">Sign up</a></p>
    
  </form>
  </div>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>

</body>
</html>
