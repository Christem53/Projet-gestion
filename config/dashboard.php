<?php  


if (isset($_POST['deco'])) {
  session_destroy();
  header("location:http://localhost/gestion_stock/connexion");
}

if ($_SESSION['role'] == "Employe") {
?>
    <style type="text/css">
      #employe{
        display: none;
      }
    </style>
<?php   
}

if ($_SESSION['role'] == "Gestionnaire") {
?>
    <style type="text/css">
      #gestion{
        display: none;
      }
    </style>
<?php   
}


?>
      <header class="main-header">
        <!-- Logo -->
        <a href="#" class="logo"><b>SDF</b></a>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
          <!-- Sidebar toggle button-->
          <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">

              <!-- User Account: style can be found in dropdown.less -->
              <li class="dropdown user user-menu">
                <form action="" method="post">
                    <!-- <button class="btn btn-block btn-danger btn-lg">Déconnexion</button> -->
                    <button name="deco" class="btn btn-block btn-primary btn-lg" style="margin-top: 2px; border: none; padding: 10px" onclick="return confirm('Voulez-vous vous déconnecter?')">Déconnexion</button>
                </form>

              </li>
            </ul>
          </div>
        </nav>
      </header>
      <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="pull-left image">
             <!--  <img src="dist/img/user2-160x160.jp" class="img-circle" alt="User Image" /> -->
            </div>
            <div class="pull-left info">
              <p style="text-align: center;">Bienvenue</p>
              <p style="color: aqua; margin-top: 5px;"><?php echo $_SESSION['nom']; ?></p>
            </div>
          </div>
          <!-- search form -->

          <!-- /.search form -->
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">
            <li class="treeview">
              <a href="index">
                <i class="fa fa-dashboard"></i> <span>Tableau de bord</span>
              </a>
            </li>
            <li class="treeview">
              <a href="#">
                <i class="fa fa-fw fa-refresh"></i>
                <span>Produit</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li id="gestion"><a href="nouveau-produit"><i class="fa fa-circle-o"></i> Nouveau Produit</a></li>
                <li><a href="liste-produit"><i class="fa fa-circle-o"></i> Liste des produits</a></li>
              </ul>
            </li>
            <li class="treeview">
              <a href="#">
                <i class="fa fa-pie-chart"></i>
                <span>Stock</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li id="gestion"><a href="nouveau-stock"><i class="fa fa-circle-o"></i> Nouveau stock</a></li>
                <li><a href="liste-achat"><i class="fa fa-circle-o"></i> Entrée produit</a></li>
                <li><a href="liste-vente"><i class="fa fa-circle-o"></i> Sortie produit</a></li>
              </ul>
            </li>
            <li class="treeview">
              <a href="#">
                <i class="fa fa-fw fa-shopping-cart"></i>
                <span>Commande</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li id="gestion"><a href="nouvelle-commande"><i class="fa fa-circle-o"></i> Nouvelle commande</a></li>
                <li><a href="liste-commande"><i class="fa fa-circle-o"></i> Liste des commandes</a></li>
              </ul>
            </li>
            <li class="treeview" id="employe">
              <a href="#">
                <i class="fa fa-fw fa-group"></i> <span>Employes</span>
                <i class="fa fa-angle-left pull-right"></i>
              </a>
              <ul class="treeview-menu">
                <li><a href="nouvel-employe"><i class="fa fa-circle-o"></i> Nouvel employe</a></li>
                <li><a href="liste-employe"><i class="fa fa-circle-o"></i> Liste des employes</a></li>
              </ul>
            </li>
            <li class="treeview">
              <a href="profil">
                <i class="fa fa-user"></i>
                <span>Profil</span>
              </a>

            </li>
          </ul>
        </section>
        <!-- /.sidebar -->
      </aside>