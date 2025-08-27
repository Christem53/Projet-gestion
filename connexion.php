<?php
session_start();
require 'config/database.php';

$message = "";
if (isset($_POST['btn_connexion'])) {
	$sql = 'SELECT * FROM utilisateur WHERE login=:login and mdp=:mdp';
	$req = $db->prepare($sql);
	$req->bindParam(':login', $_POST['login']);
	$req->bindParam(':mdp', $_POST['mdp']);
	$req->execute();
	$sol = $req->fetchAll();
	if ($sol == true) {
		$_SESSION['id_utilisateur'] = $sol[0]['id_utilisateur'];
		$_SESSION['nom'] = $sol[0]['nom'];
		$_SESSION['numero'] = $sol[0]['numero'];
		$_SESSION['login'] = $sol[0]['login'];
		$_SESSION['mdp'] = $sol[0]['mdp'];
		$_SESSION['role'] = $sol[0]['role'];
		$_SESSION['etat'] = $sol[0]['etat'];

		if ($_SESSION['etat'] == "Actif") {
			
			header("location:http://localhost/gestion_stock/index");

		} else {
			$message = "<span style='color: orange'>Votre compte est inactif</span>";
		}

	} else {
		$message = "<span style='color: red'>Login ou mot de passe incorrects</span>";
	}
	if (!isset($_SESSION['login']) and !isset($_SESSION['mdp'])) {
		session_destroy();
		header('location:http://localhost/gestion_stock/connexion');
	}

}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SDF | Gestion de stocks</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="icon" href="" type="image/svg+xml" />
</head>
<body class="gradient-background">
    <div class="auth-container">
        <div class="auth-card">
         <h4 style="text-align: center; font-size: 20px"><?php echo $message ?></h4>
            <h1 class="auth-title">Bienvenue chez SDF</h1>
            <p class="auth-subtitle">Accédez à votre espace personnel</p>
            
            <form id="login-form" class="auth-form" method="post">
                <div class="form-group">
                    <label for="login">Login</label>
                    <input type="text" name="login" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" name="mdp" required>
                </div>
                
                <button type="submit" class="auth-button" name="btn_connexion">Se connecter</button>
            </form>
            
            <div class="auth-footer">
                <p>Pas encore inscrit ? <a href="nouvel-employe">Inscrivez-vous ici</a></p>
                <p><a href="#" class="forgot-password">Mot de passe oublié ?</a></p>
            </div>
        </div>
    </div>
</body>
</html>
