

<?php
include_once ("Testconnexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (!empty($_FILES["image"]["name"])) {
    if ($_FILES["image"]["error"] == UPLOAD_ERR_OK) {
      $uploadDir = 'images/';
      $filename = basename($_FILES["image"]["name"]);
      $targetFilePath = $uploadDir . $filename;

      if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
        $numero_cin = $_POST["numero_cin"];
        $npom = $_POST["npom"];
        $numeroT = $_POST["numeroT"];
        $email = $_POST["email"];
        $adresse = $_POST["adresse"];
        $imagePath = $targetFilePath;

        $query = "INSERT INTO Clients(numero_cin, nom_et_prenom, telephone, email, adresse, cin_recto) VALUES (:numero_cin, :npom, :numeroT, :email, :adresse, :image)";
        $pdostmt = $connexion->prepare($query);

        session_start();
        $_SESSION['Id'] = $numero_cin;
        $_SESSION['mail'] = $email;
        $_SESSION['tel'] = $numeroT;

        $pdostmt->execute([
          ":numero_cin" => $numero_cin,
          ":npom" => $npom,
          ":numeroT" => $numeroT,
          ":email" => $email,
          ":adresse" => $adresse,
          ":image" => $imagePath
        ]);

        $pdostmt->closeCursor();
        header("Location:Ajoutvoyages.php");
        exit;
      } else {
        echo "Erreur lors du téléchargement du fichier.";
      }
    } else {
      echo "Erreur lors du téléchargement du fichier.";
    }
  }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>formulaire d'Ajoutclient</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Section Book Start */
.book{
    background: #f9f9f9;
    padding: 50px;
}
.main-text h1{
    text-align: center;
    text-shadow: 0px 1px 1px black;
    font-weight: 600;
}
.main-text h1 span{
    color: #ffa500;
}
.book .card{
    border-radius: 10px;
    box-shadow: 0px 5px 5px -6px black;
}
.book .row{
    margin-top: 30px;
}
.book form input{
    padding: 10px;
    color: black;
    border: none;
    outline: none;
    font-size: 15px;
    border-radius: 10px;
    box-shadow: 0px 5px 5px -6px black;
}
.book form textarea{
    border: none;
    border-radius: 10px;
    resize: none;
    box-shadow: 0px 5px 5px -6px black;
    height: 200px;
}
.book .submit{
    width: 160px;
    font-size: 16px;
    font-weight: 550;
    background: #ffa500;
    color: white;
    margin-top: 10px;
    transition: 0.5s;
}
.book .submit:hover{
    width: 170px;
}
@media (max-width:765px){
    .book{
        padding: 0;
    }
    .main-text h1{
        padding: 20px;
    }
}
/* Section Book End */
  </style>
</head>
<body>

<section class="book" id="book">
      <div class="container">

        <div class="main-text">
          <h1>Formulaire d'<span>AjoutClient</span></h1>
        </div>
        
        <div class="row">

         

          <div class="col-md-6 py-3 py-md-0 mx-auto">
            <form method="POST" enctype="multipart/form-data">
            <label for="numero_cin" class="form-label">Id de clients (CIN) :</label>
              <input type="text" class="form-control" placeholder="ee658" name="numero_cin" required><br>

              <label for="npom" class="form-label">Nom et Prenom :</label>
              <input type="text" class="form-control" placeholder="Ahmed Ahmed" name="npom" required><br>

              <label for="numeroT" class="form-label">Numero de telephone :</label>
              <input type="number" class="form-control" placeholder="respecter le format 06 11 12 13 14" name="numeroT"  pattern="[0-9]{10}" required><br>

              <label for="email" class="form-label">Email :</label>
              <input type="email" class="form-control" placeholder="aaaaaa@gmail.com" name="email" required><br>
              
              <label for="adresse" class="form-label">Adresse :</label>
              <input type="text" class="form-control" placeholder="casablanaca" name="adresse" required><br>
              
              <label for="image" class="form-label">CIN recto :</label>
              <input type="file" class="form-control" placeholder="Cin " name="image" required><br>
              
              <input type="submit" value="Valider" class="submit" required>

            </form>
          </div>

        </div>
      </div>
    </section>

</body>
</html>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>











    