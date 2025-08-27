<?php  

session_start();
//Connexion à la base de données
$host = "localhost";
$dbname = "stock_db";
$user = "root";
$pass = "";
$db = mysqli_connect($host, $user, $pass, $dbname);
// Vérification de la connexion
if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['login']) and !isset($_SESSION['mdp'])) {
  session_destroy();
  header('location:http://localhost/gestion_stock/connexion');
}

// Requête pour obtenir la somme des produits
$sql = "SELECT COUNT(*) AS total_produits FROM produit";
$result = mysqli_query($db, $sql);

// Affichage du résultat
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $message= $row["total_produits"];
} else {
    $message= "Aucun produit trouvé dans la base de données.";
}

// Requête pour obtenir la somme des commandes
$sql1 = "SELECT COUNT(*) AS total_commandes FROM commande ";
$result1 = mysqli_query($db, $sql1);

// Affichage du résultat
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result1);
    $message1= $row["total_commandes"];
} else {
    $message1= "Aucune commande trouvé dans la base de données.";
}

// Requête pour obtenir le nombre d'employés
$sql2 = "SELECT COUNT(*) AS total_employes FROM utilisateur WHERE role='Employe' ";
$result2 = mysqli_query($db, $sql2);

// Affichage du résultat
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result2);
    $message2= $row["total_employes"];
} else {
    $message2= "Aucune employe trouvé dans la base de données.";
}

// Requête pour obtenir le nombre d'employés
$sql3 = "SELECT SUM(montant_total) AS montant_jour FROM commande";
$result3 = mysqli_query($db, $sql3);

// Affichage du résultat
if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result3);
    $message3= $row["montant_jour"];
} else {
    $message3= 0;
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
            SDF
            <small>Societe Demba et fils</small>
          </h1>
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-dashboard"></i> SDF</a></li>
            <li class="active">Societe Demba et fils</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <!-- Small boxes (Stat box) -->
          <div class="row">
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-aqua">
                <div class="inner">
                  <h3><?php echo $message ?></h3>
                  <p>Produits</p>
                </div>
                <div class="icon">
                  <i class="ion ion-bag"></i>
                </div>
                <a href="liste-produit" class="small-box-footer">Voir liste des produits <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-green">
                <div class="inner">
                  <h3><?php echo $message1 ?></h3>
                  <p>Commandes effectuées</p>
                </div>
                <div class="icon">
                  <i class="ion ion-stats-bars"></i>
                </div>
                <a href="liste-commande" class="small-box-footer">Voir liste des commandes <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-yellow">
                <div class="inner">
                  <h3><?php echo $message2 ?></h3>
                  <p>Employés</p>
                </div>
                <div class="icon">
                  <i class="ion ion-person-add"></i>
                </div>
                <a href="liste-employe" class="small-box-footer">Voir liste des employés <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-red">
                <div class="inner">
                  <h3><?php echo number_format($message3, 0) ?> F</h3>
                  <p>Montant du jour</p>
                </div>
                <div class="icon">
                  <i class="ion ion-pie-graph"></i>
                </div>
                <a href="#" class="small-box-footer">Montant de la journée <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
          </div><!-- /.row -->
          <!-- Main row -->


      <!-- <footer class="main-footer">
        <div class="pull-right hidden-xs">
          <b>Version</b> 2.0
        </div>
        <strong>Copyright &copy; 2014-2015 <a href="http://almsaeedstudio.com">Almsaeed Studio</a>.</strong> All rights reserved.
      </footer> -->
    </div><!-- ./wrapper -->

<?php require 'config/footer.php'?>