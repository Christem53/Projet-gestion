<?php  
session_start();
require 'config/database.php';
require 'config/functions.php';

$message = "";
if (!isset($_SESSION['login']) and !isset($_SESSION['mdp'])) {
  session_destroy();
  header('location:http://localhost/gestion_stock/connexion');
}

$req = $db->prepare("SELECT * FROM produit");
$req->execute();
$sql = $req->fetchAll();

if (isset($_POST['btn_enregistrer'])) {
    $produit = $_POST['produit'];
    $quantite = $_POST['quantite'];
    $fournisseur = $_POST['fournisseur'];
    $saisi_par = $_SESSION['nom'];

    update($db, $produit, $quantite, 'entree', $fournisseur, $saisi_par);

    $message = "<span style='color: green'>Stock enregistré !!!</span>";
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
            Nouveau stock
          </h1>
        </section>

    <section class="content">

                    <h4 style="text-align: center; font-size: 20px"><?php echo $message ?></h4>
                    <!-- Formulaire -->
                    <form method="POST" >
                        <div class="box-body">

                            <!-- Nom du produit -->
                            <div class="form-group">
                                <label for="id_produit">Produit</label>
                                <select class="form-control" name="produit" required>
                                	<option class="form-control" value="">===Sélectionner un produit===</option>
                                    <?php  
                                        if (!empty($sql)) {
                                            foreach ($sql as $value) {
                                    ?>
                                	<option class="form-control" value="<?php echo $value['id_produit'] ?>"><?php echo $value['nom_produit'] ?> | <?php echo $value['stock'] ?> restants </option>
                                    <?php }} ?>
                                </select>
                             </div>

                            <!-- Quantité -->
                            <div class="form-group">
                                <label for="quantite">Quantité achetée</label>
                                <input type="number" class="form-control" name="quantite" placeholder="Ex: 50" min="1" required>
                            </div>

                            <!-- Fournisseur -->
                            <div class="form-group">
                                <label for="nom_produit">Fournisseur</label>
                                <input type="text" class="form-control" name="fournisseur" placeholder="Ex: M. Koné" required>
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