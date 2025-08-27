<?php  
session_start();
require 'config/database.php';

if (!isset($_SESSION['login']) and !isset($_SESSION['mdp'])) {
  session_destroy();
  header('location:http://localhost/gestion_stock/connexion');
}

$message = "";

if (isset($_SESSION['id_utilisateur'])){
	$req = $db->prepare('SELECT * FROM utilisateur WHERE id_utilisateur=:id');
	$req->bindParam(':id', $_SESSION['id_utilisateur']);
	$req->execute();
	$sql=$req->fetchAll();
	if($sql==true){
		$id_utilisateur= $sql[0]["id_utilisateur"];
		$nom= $sql[0]["nom"];
		$numero= $sql[0]["numero"];
		$login= $sql[0]["login"];
		$mdp= $sql[0]["mdp"];
		$role= $sql[0]["role"];
		$etat= $sql[0]["etat"];
	}else{
		$message= "<span style='color: red'>Aucun résultat !</span>";
	}

}


if (isset($_POST['btn_modifier'])){

	$req = $db->prepare('UPDATE utilisateur SET id_utilisateur=:id,nom=:nom,numero=:numero,login=:login,mdp=:mdp WHERE id_utilisateur=:id');
	$req->bindParam(':id', $_SESSION['id_utilisateur']);
    $req->bindParam(':nom', $_POST['nom']);
    $req->bindParam(':numero', $_POST['numero']);
    $req->bindParam(':login',$_POST['login']);
    $req->bindParam(':mdp', $_POST['mdp']);
	$sql=$req->execute();
	if($sql==true){
		$message= "<span style='color: green'>Modification effectuée avec succès</span>";

	}else{
		$message= "<span style='color: red'>Echec !!!</span>";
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
            Mon profil
          </h1>
        </section>

    <section class="content">

                    <h4 style="text-align: center; font-size: 20px"><?php echo $message ?></h4>

                    <!-- Formulaire -->
                    <form method="POST">
                        <div class="box-body">

                            <!-- Nom de l'employé -->
                            <div class="form-group">
                                <label for="nom_produit">Nom & prénom(s)</label>
                                <input type="text" class="form-control" name="nom" value="<?php echo $nom ?>" required>
                            </div>

                            <!-- NUméro -->
                            <div class="form-group">
                                <label for="numero">Numéro</label>
                                <input type="text" class="form-control" name="numero" value="<?php echo $numero ?>" required>
                            </div>


                            <!-- Login -->
                            <div class="form-group">
                                <label for="login">Login</label>
                                <input type="text" class="form-control" name="login" value="<?php echo $login ?>" required>
                            </div>

                            <!-- Mot de passe -->
                            <div class="form-group">
                                <label for="mdp">Mot de passe</label>
                                <input type="password" class="form-control" name="mdp" value="<?php echo $mdp ?>" required>
                            </div>


                        </div>

                        <!-- Boutons -->
                        <center>
	                        <div class="box-footer">
	                            <button type="submit" class="btn btn-primary" style="padding: 10px" name="btn_modifier">Modifier</button>
	                        </div>
                        </center>

                    </form>

    </section>
</div>

    </div><!-- ./wrapper -->

    <?php require 'config/footer.php'?>