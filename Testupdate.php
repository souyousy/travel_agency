<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
    <?php
    include_once("Testconnexion.php");

    if (!empty($_GET["id"])) {
        $destination_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
        
        $query = "SELECT identifiant, nom, prenom, telephone, email, mdp FROM utilisateur WHERE identifiant = :identifiant";
        $pdostmt = $connexion->prepare($query);
        $pdostmt->execute(["identifiant" => $destination_id]);
        $ligne = $pdostmt->fetch(PDO::FETCH_ASSOC);
        
        $pdostmt->closeCursor();
    }
    ?>
</head>

<body>

    <section class="form" style="width : 15%; height : 20%; margin-left : 40%; margin-top : 15%;">
        <form class="row g-3" method="POST">
            <input type="hidden" name="identifiant" value=<?php echo $ligne["identifiant"] ?>>
            <div class="col-md-6">
                <label for="nom" class="form-label">nom : </label>
                <br>
                <input type="text" class="form-control" id="nom" name="nom" value=<?php echo $ligne["nom"] ?>>
            </div>
            <div class="col-md-6">
                <label for="prenom" class="form-label">Prenom : </label>
                <br>
                <input type="text" class="form-control" id="prenom" name="prenom" value=<?php echo $ligne["prenom"] ?>>
            </div>
            <div class="col-12">
                <label for="telephone" class="form-label">Telephone :06-11-12-13-14</label>
                <input type="number" class="form-control" id="telephone" name="telephone" pattern="[0-9]{10}" value=<?php echo $ligne["telephone"] ?>>
            </div>
            <div class="col-12">
                <label for="email" class="form-label">email : </label>
                <br>
                <input type="text" class="form-control" id="email" name="email" value=<?php echo $ligne["email"] ?>>
            </div>
            <div class="col-12">
                <label for="mdp" class="form-label">Nouveau mot de passe  : </label>
                <br>
                <input type="text" class="form-control" id="mdp" name="mdp" value=<?php echo $ligne["mdp"] ?>>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-success">Modifier</button>
                &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
                <button type="reset" class="btn btn-danger ">Reset</button>
            </div>

        </form>

    </section>


</body>

</html>






<?php
if (!empty($_POST)) {
    $query = "UPDATE utilisateur SET nom=:nom, prenom=:prenom, telephone=:telephone, email=:email,mdp=:mdp  WHERE identifiant=:identifiant";
    $pdostmt = $connexion->prepare($query);
    $pdostmt->execute([
        "nom" => $_POST["nom"],
        "prenom" => $_POST["prenom"],
        "telephone" => $_POST["telephone"],
        "email" => $_POST["email"],  
        "mdp" => $_POST["mdp"],  
        "identifiant" => $_POST["identifiant"]
    ]);
    $pdostmt->closeCursor();
    header("Location: packs.php");
}
?>