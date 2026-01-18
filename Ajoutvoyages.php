<?php
session_start();
// Inclure le fichier de connexion
include_once("Testconnexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST["numero_cin"]) && !empty($_POST["depart"]) && !empty($_POST["destination"]) && !empty($_POST["date_depart"]) && !empty($_POST["date_retour"]) && !empty($_POST["nombre_adultes"]) && isset($_POST["nombre_enfants"])) {
        $query = "INSERT INTO Voyages (numero_cin, depart, destination_name, date_depart, date_retour, nombre_adultes, nombre_enfants) VALUES (:numero_cin, :depart, :destination, :date_depart, :date_retour, :nombre_adultes, :nombre_enfants)";
        $pdostmt = $connexion->prepare($query);
        
        $date_depart=$_POST["date_depart"];
        $_SESSION["date_depart"] = $date_depart;
        $pdostmt->execute([
            'numero_cin' => $_POST["numero_cin"],
            'depart' => $_POST["depart"],
            'destination' => $_POST["destination"],
            'date_depart' => $date_depart,
            'date_retour' => $_POST["date_retour"],
            'nombre_adultes' => $_POST["nombre_adultes"],
            'nombre_enfants' => $_POST["nombre_enfants"]
        ]);
        $pdostmt->closeCursor();

        header("Location:reservations.php");
        exit();
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>formulaire de voyage</title>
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
          <h1>Formulaire de<span>voyage</span></h1>
        </div>
        
        <div class="row">

         

          <div class="col-md-6 py-3 py-md-0 mx-auto">
            <form method="post" >
            <h1>
                    Votre ID est <span style="color:red"> <?php echo $_SESSION['Id'] ?> </span>
            </h1>
            <label for="numero_cin" class="form-label">Id de clients (CIN) :</label>
              <input type="text" class="form-control"  name="numero_cin" value="<?php echo $_SESSION['Id'] ?>" readonly><br>
              
              <label for="depart" class="form-label">Départ (ville actuelle) :</label>
              <input type="text" class="form-control" placeholder="casablanca" name="depart" required><br>

              <label for="destination" class="form-label">Destination :</label>
                <select class="form-control" id="destination" name="destination" required>
                <option value="" disabled selected>Sélectionner une destination</option>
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

              <label for="date_depart" class="form-label">Date d'allée :</label>
              <input type="date" class="form-control"  name="date_depart" required><br>
              
              <label for="date_retour" class="form-label">Date de retour :</label>
              <input type="date" class="form-control" placeholder="casablanaca" name="date_retour" required><br>
              
              <label for="nombre_adultes" class="form-label">Les adultes :</label>
              <input type="number" class="form-control" min="1" max="20" value="1" name="nombre_adultes" required><br>
              
              <label for="nombre_enfants" class="form-label">Les enfants :</label>
              <input type="number" class="form-control" min="0" max="10" value="0" name="nombre_enfants" required><br>
              
              <input type="submit" value="Valider" class="submit" required>

            </form>
          </div>

        </div>
      </div>
    </section>
