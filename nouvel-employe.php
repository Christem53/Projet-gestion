<?php  
session_start();
require 'config/database.php';

if (!isset($_SESSION['login']) and !isset($_SESSION['mdp'])) {
  session_destroy();
  header('location:http://localhost/gestion_stock/connexion');
}

$message = "";

if (isset($_POST['btn_enregistrer'])) {
    $sql = "INSERT INTO utilisateur VALUES(NULL,:nom,:numero,:login,:mdp,:role,'Actif')";
    $req = $db->prepare($sql);
    $req->bindParam(":nom", $_POST['nom_employe']);
    $req->bindParam(":numero", $_POST['numero']);
    $req->bindParam(":login", $_POST['login']);
    $req->bindParam(":mdp", $_POST['mdp']);
    $req->bindParam(":role", $_POST['role']);
    $ok = $req->execute();
    if ($ok == true) {
        $message = "<span style='color: green'>Enregistrement réussi !!!</span>";
    }else{
        $message = "<span style='color: red'>Echec !!!</span>";
    }
}

?>

<?php require 'config/header.php'?>
  <body class="skin-blue">
  	<div class="wrapper">

    <?php require 'config/dashboard.php'?>

      <!-- Right side column. Contains the navbar and content of the page -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1>
            Nouvel employé
          </h1>
        </section>

    <section class="content">

                    <h4 style="text-align: center; font-size: 20px"><?php echo $message ?></h4>

                    <!-- Formulaire -->
                    <form method="POST" enctype="multipart/form-data">
                        <div class="box-body">

                            <!-- Nom de l'employé -->
                            <div class="form-group">
                                <label for="nom_produit">Nom & prénom(s)</label>
                                <input type="text" class="form-control" name="nom_employe" required>
                            </div>

                            <!-- NUméro -->
                            <div class="form-group">
                                <label for="numero">Numéro</label>
                                <input type="text" class="form-control" name="numero" required>
                            </div>


                            <!-- Login -->
                            <div class="form-group">
                                <label for="login">Login</label>
                                <input type="text" class="form-control" name="login" required>
                            </div>

                            <!-- Mot de passe -->
                            <div class="form-group">
                                <label for="mdp">Mot de passe</label>
                                <input type="password" class="form-control" name="mdp" required>
                            </div>

                            <!-- Rôle -->
                            <div class="form-group">
                                <label for="role">Rôle</label>
                                <select class="form-control" name="role">
                                    <option class="form-control" value="">===Sélectionner le rôle===</option>
                                    <option class="form-control" value="Employe">Employe</option>
                                    <option class="form-control" value="Gestionnaire">Gestionnaire</option>
                                </select>
                            </div>


                        </div>

                        <!-- Boutons -->
                        <center>
	                        <div class="box-footer">
	                            <button type="submit" class="btn btn-success" style="padding: 10px" name="btn_enregistrer">Enregistrer</button>
	                        </div>
                        </center>

                    </form>

    </section>
</div>

    </div><!-- ./wrapper -->

    <?php require 'config/footer.php'?>