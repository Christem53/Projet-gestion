<?php
session_start();
// traitement.php
require 'config/database.php';
require 'config/functions.php';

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

        $message = "<span style='color:green;'>Commande enregistrée avec succès. Montant total : " . number_format($total, 2) . " FCFA</span>";
    } catch (Exception $e) {
        $db->rollBack();
        $message = "<span style='color:red;'>Erreur : " . $e->getMessage() . "</span>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
	<title>SDF | Gestion de stocks</title>
</head>
<body>

	<h4 style="text-align: center; font-size: 20px"><?php echo $message ?></h4><br>
	<center><a href="index" style="text-decoration: none; font-size: 30px;">Accueil</a></center>

</body>
</html>

    
