<?php  
session_start();
require 'config/database.php';
require 'config/functions.php';

//Liste des produits
$produit = $db->prepare("SELECT * FROM produit");
$produit->execute();
$prod = $produit->fetchAll();


//Employé saisissant la commande
if (isset($_SESSION['id_utilisateur'])){
	$req = $db->prepare('SELECT * FROM utilisateur WHERE id_utilisateur=:id');
	$req->bindParam(':id', $_SESSION['id_utilisateur']);
	$req->execute();
	$sql=$req->fetchAll();
	if($sql==true){
		$id_utilisateur= $sql[0]["id_utilisateur"];
	}

}

//Gestion de la commande
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_utilisateur = $_SESSION['id_utilisateur'];
    $ids_produit = $_POST['id_produit'];
    $quantites = $_POST['quantite'];

    $db->beginTransaction();

    try {
        // Insert commande sans montant total initialement
        $sql = "INSERT INTO commande (date_commande, montant_total, id_utilisateur) VALUES (NOW(), 0, ?)";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id_utilisateur]);
        $id_commande = $db->lastInsertId();

        $total = 0;

        for ($i = 0; $i < count($ids_produit); $i++) {
            $id_produit = $ids_produit[$i];
            $quantite = $quantites[$i];

            // Vérifier stock dispo
            $stock = $db->prepare("SELECT stock, prix_unitaire FROM produit WHERE id_produit = ?");
            $stock->execute([$id_produit]);
            $res = $stock->fetch();

            if (!$res || $res['stock'] < $quantite) {
                throw new Exception("Stock insuffisant pour le produit ID $id_produit");
            }

            $prix_unitaire = $res['prix_unitaire'];
            $prix_vente = $prix_unitaire * $quantite;
            $total += $prix_vente;

            // Insertion ligne commande
            $sql2 = "INSERT INTO ligne_commande (id_commande, id_produit, quantite, prix_vente) VALUES (?, ?, ?, ?)";
            $stmt2 = $db->prepare($sql2);
            $stmt2->execute([$id_commande, $id_produit, $quantite, $prix_unitaire]);

            // Mise à jour stock + sortie
            update($db, $id_produit, $quantite, 'sortie', "Vente commande #$id_commande");
        }

        // Mise à jour montant total commande
        $sql3 = "UPDATE commande SET montant_total = ? WHERE id_commande = ?";
        $stmt3 = $db->prepare($sql3);
        $stmt3->execute([$total, $id_commande]);

        $db->commit();

        $message = "<span style='color:green;'>Commande enregistrée avec succès. Montant total : " . $total . " FCFA</span>";
    } catch (Exception $e) {
        $db->rollBack();
        $message = "<span style='color:red;'>Erreur : " . $e->getMessage() . "</span>";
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
            Nouvelle commande
          </h1>
        </section>

    <section class="content">


    				<h4 style="text-align: center; font-size: 20px"><?php echo $message ?></h4>
                    <!-- Formulaire -->
                    <form method="POST">
                        <div class="box-body">
                            <!-- Nom du produit -->
                            <div id="lignes">
                            	<div class="ligne">
		                            <div class="form-group">
		                                <label for="id_produit">Produit</label>
		                                <select class="form-control" name="id_produit[]" id="produit">
		                                	<option class="form-control" value="">===Sélectionner un produit===</option>
		                                	<?php  
		                                		if (!empty($prod)) {
		                                			foreach ($prod as $value) {
		                                	?>
		                                	<option class="form-control" value="<?php echo $value['id_produit'] ?>"><?php echo $value['nom_produit'] ?> | Prix : <?php echo $value['prix_unitaire'] ?></option>
		                               	 	<?php }} ?>
		                                </select>
		                             </div>


		                            <!-- Quantité -->
		                            <div class="form-group">
		                                <label for="quantite">Quantité</label>
		                                <input type="number" class="form-control" id="quantite" name="quantite[]" min="1" required>
		                            </div>
		                        </div>

                        	</div>

                        	<!-- Montant total -->
		                    <!-- <div class="form-group">
		                        <label for="quantite">Montant total</label>
		                        <input type="number" class="form-control" name="montant[]" id="montant" min="1" required>
		                    </div> -->

                        	<!-- saisi par -->
		                    <div class="form-group">
		                        <label for="quantite">Saisi par</label>
		                        <input type="number" class="form-control" name="user" value="<?php echo $id_utilisateur ?>" min="1" disabled>
		                    </div>

                    	</div>

                        <!-- Boutons -->
                        <center>
                        	<div class="box-footer">
	                            <button type="submit" class="btn btn-primary" style="padding: 10px" onclick="ajouterLigne()"> + Ajouter produit</button>
	                        </div>
	                        <div class="box-footer">
	                            <button type="submit" class="btn btn-success" style="padding: 10px" name="btn_enregistrer">Enregistrer</button>
	                        </div>
                        </center>

                    </form>

    </section>
</div>

    </div><!-- ./wrapper -->

    <script>
		function ajouterLigne() {
		    const container = document.getElementById('lignes');
		    const div = document.createElement('div');
		    div.classList.add('ligne');
		    div.innerHTML = `
		        <div class="form-group">
		            <label for="id_produit">Produit</label>
		            <select class="form-control" name="id_produit[]" id="produit">
		            <option class="form-control" value="">===Sélectionner un produit===</option>
		            <?php foreach ($prod as $value): ?>
		            <option class="form-control" value="<?php echo $value['id_produit'] ?>"><?php echo $value['nom_produit'] ?> | Prix : <?php echo $value['prix_unitaire'] ?></option>
		            <?php endforeach; ?>
		            </select>

		        </div>

		        <div class="form-group">
		            <label for="quantite">Quantité</label>
		            <input type="number" class="form-control" name="quantite[]" min="1" required>
		        </div>
		    `;
		    container.appendChild(div);
		}
	</script>


<script type="text/javascript">
  // Fonction pour calculer le montant
    function calculerMontant() {
        var prix = parseInt(document.getElementById('prix').value);
        var quantite = parseInt(document.getElementById('quantite').value);

        montant = (prix * quantite);

        // Mettre à jour la valeur de l'input "montant"
        document.getElementById('montant').value = montant; // Formatage à deux décimales
    }

    // Appeler la fonction lorsque les valeurs changent
    document.getElementById('prix').addEventListener('input', calculerMontant);
    document.getElementById('quantite').addEventListener('input', calculerMontant);

    </script>


    <?php require 'config/footer.php'?>