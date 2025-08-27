<?php

function update($db, $id_produit, $quantite, $type = 'sortie', $fournisseur = '',$saisi_par='') {
    if ($type === 'entree') {
        $sql = "UPDATE produit SET stock = stock + ? WHERE id_produit = ?";
    } else {
        $sql = "UPDATE produit SET stock = stock - ? WHERE id_produit = ?";
    }
    $stmt = $db->prepare($sql);
    $stmt->execute([$quantite, $id_produit]);

    if ($type === 'entree') {
        $sql2 = "INSERT INTO entrees_stock VALUES (NULL, ?, ?, NOW(), ?, ?)";
        $stmt2 = $db->prepare($sql2);
        $stmt2->execute([$id_produit, $quantite, $fournisseur, $saisi_par]);
    } else {
        $sql2 = "INSERT INTO sorties_stock VALUES (NULL, ?, ?, NOW(), ?)";
        $stmt2 = $db->prepare($sql2);
        $stmt2->execute([$id_produit, $quantite, $fournisseur]);
    }
}

function verifierStock($db) {
    $sql = "SELECT * FROM produit WHERE stock <= stock_min";
    $stmt = $db->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
