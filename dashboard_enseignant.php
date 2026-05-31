



<?php

session_start();
if (!isset($_SESSION['connecte']) || $_SESSION['connecte'] !== true) {
    header("location: connexion.html");
    exit();
}

require 'connexion.php';


try {
    $req = $bdd->prepare("SELECT COUNT(*) as total FROM etudiant");
    $req->execute();
    $nb_etudiants = $req->fetch()['total'];

    $req = $bdd->prepare("SELECT COUNT(*) as total FROM stage");
    $req->execute();
    $nb_stage = $req->fetch()['total'];

    $req = $bdd->prepare("SELECT COUNT(*) as total FROM problemes ");
    $req->execute();
    $nb_signalement = $req->fetch()['total'];

    $req = $bdd->prepare("SELECT COUNT(*) as total FROM offres_stages");
    $req->execute();
    $nb_offre = $req->fetch()['total'];




} catch (PDOException $e) {
    echo "Erreur lors de la connexion : " . $e->getMessage();
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard_enseignant.css">
</head>
<body>
  <nav class="navbar">
    <div class="nav-logo">Stage<span>MMI</span></div>    
  </nav>
  

  <aside class="sidebar">
    <ul class="sidebar-nav">
      <li><a href="Dashboard.html" class="active"> Dashboard</a></li>
      <li><a href="stagiaires.html">Mes stagiaires</a></li>
      <li><a href="visite.php">Visites de suivi</a></li>
      <li><a href="evaluation-enseignant.html">Évaluations</a></li>
      <li><a href="signalement-enseignant.html">Signalement</a></li>
    </ul>
     <div class="sidebar-user">
              <li><a href="deconnexion.php"> Déconnexion</a></li>

      <div class="user-info">
        <div class="user-name"> <?php echo $_SESSION['prenom']. " ". $_SESSION['nom'];?></div>
        <div class="user-role">Enseignant</div>
      </div>
    </div>
  </aside>

  

<div class="main">



    <h1>Bienvenue sur votre <span class="dashboard">dashboard</span></h1>
    <p>Voici un aperçu de vos activités récentes et de vos statistiques.</p>
    <div class="topbar">
      <span class="topbar-title">Dashboard</span>
      <span class="topbar-info"> Année 2025-2026</span>
    </div>



  <div class="Bannière">
    <div>
      <h2>Bienvenue,<?php echo $_SESSION['prenom']. " ". $_SESSION['nom'];?></h2>
      <p>Voici un aperçu de vos activités récentes et de vos statistiques.</p>
    </div>

  </div>




  <div class="stats">
    <div class="stat-card">
      <span class="stat">Stagiaire suivis</span>
      <span class="stat-value"><?php echo $nb_stage;?></span>
    </div>

    <div class="stat-card">
      <span class="stat">Visites à faire</span>
      <span class="stat-value"><?php echo $nb_stage;?></span>
    </div>

    <div class="stat-card">
      <span class="stat">Problemes traités</span>
      <span class="stat-value"><?php echo $nb_signalement;?></span>
     </div>
  </div>

 
    <div class="quick-actions">
      <a href="stagiaires.html" class="quick-action">
        <div class="stat">Mes stagiaires</div>
        <span class="stat-value"><?php echo $nb_etudiants;?></span>

        
      </a>

      <a href="visite.html" class="quick-action">
        <div class="stat">Visites de suivi</div>
        <span class="stat-value"><?php echo $nb_offre;?></span>

      </a>

      <a href="signalement_enseignant.html" class="quick-action">
        <div class="stat">Problemes traités</div>
        <span class="stat-value"><?php echo $nb_signalement;?></span>

      </a>
    </div>
</div>
</body>
</html>
