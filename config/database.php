<?php

//Connexion à la base de données
$host = "localhost";
$dbname = "stock_db";
$user = "root";
$pass = "";

try {
	$db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
	die("Erreur de connexion : " . $e->getMessage());
}
