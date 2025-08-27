<?php  
session_start();
require 'config/database.php';

if (!isset($_SESSION['login']) and !isset($_SESSION['mdp'])) {
  session_destroy();
  header('location:http://localhost/gestion_stock/connexion');
}

$message = "";

if (isset($_POST['btn_enregistrer'])) {
    $sql = "INSERT INTO produit VALUES(NULL,:nom,:prix,:quantite,:stock,:description,'Actif')";
    $req = $db->prepare($sql);
    $req->bindParam(":nom", $_POST['nom_produit']);
    $req->bindParam(":prix", $_POST['prix']);
    $req->bindParam(":quantite", $_POST['quantite']);
    $req->bindParam(":stock", $_POST['stock_mini']);
    $req->bindParam(":description", $_POST['description']);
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
            Nouveau produit
          </h1>
        </section>

    <section class="content">

                    <!-- Formulaire -->
                    <h4 style="text-align: center; font-size: 20px"><?php echo $message ?></h4>
                    
                    <form method="POST" >
                        <div class="box-body">

                            <!-- Nom du produit -->
                            <div class="form-group">
                                <label for="nom_produit">Nom du produit</label>
                                <input type="text" class="form-control" name="nom_produit" placeholder="Ex: Ordinateur HP" required>
                            </div>

                            <!-- Prix unitaire -->
                            <div class="form-group">
                                <label for="prix">Prix unitaire (FCFA)</label>
                                <input type="number" class="form-control" name="prix" placeholder="Ex: 100000" min="0" required>
                            </div>


                            <!-- Quantité -->
                            <div class="form-group">
                                <label for="quantite">Quantité</label>
                                <input type="number" class="form-control" name="quantite" placeholder="Ex: 50" min="1" required>
                            </div>

                            <!-- Stock minimum -->
                            <div class="form-group">
                                <label for="quantite">Stock minimum</label>
                                <input type="number" class="form-control" name="stock_mini" placeholder="Ex: 10" min="1" required>
                            </div>


                            <!-- Description -->
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3" placeholder="Description du produit"></textarea>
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