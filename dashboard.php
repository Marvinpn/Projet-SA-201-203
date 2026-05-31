

<?php
session_start();
if (!isset($_SESSION['connecte']) || $_SESSION['connecte'] !== true) {
    header("location: connexion.html");
    exit();
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="Dashboard.css">
</head>
<body>
  <nav class="navbar">
    <div class="nav-logo">Stage<span>MMI</span></div>    
  </nav>
  

  <aside class="sidebar">
    <ul class="sidebar-nav">
      <li><a href="dashboard.php" class="active"> Dashboard</a></li>
      <li><a href="#">Offres de stage</a></li>
      <li><a href="convention.html">Ma convention</a></li>
      <li><a href="#">Mon stage</a></li>
      <li><a href="evaluation.html">Évaluations</a></li>
      <li><a href="signalement.html">Signalement</a></li>
      <li><a href="#">Historique</a></li>
    </ul>
     <div class="sidebar-user">
              <li><a href="deconnexion.php"> Déconnexion</a></li>

      <div class="user-info">
        <div class="user-name"> <?php echo $_SESSION['prenom']. " ". $_SESSION['nom'];?></div>
        <div class="user-role">Étudiant MMI</div>
      </div>
    </div>
  </aside>

  

<div class="main">



    <h1>Bienvenue sur votre <span class="dashboard">dashboard</span></h1>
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
      <span class="stat">Durée du stage</span>
      <span class="stat-value">"fdvssdc"</span>
    </div>

    <div class="stat-card">
      <span class="stat">Note finale</span>
      <span class="stat-value">"fdvssdc"</span>
    </div>

    <div class="stat-card">
      <span class="stat">Visites planifiées</span>
      <span class="stat-value">"fdvssdc"</span>
     </div>
  </div>

 
    <div class="quick-actions">
      <a href="offres.html" class="quick-action">
        <div class="stat">Voir les stages</div>
        
      </a>

      <a href="#" class="quick-action">
        <div class="stat">Mon stage</div>
      </a>

      <a href="evaluation.html" class="quick-action">
        <div class="stat">Mes notes</div>
      </a>
    </div>
</div>
</body>
</html>
