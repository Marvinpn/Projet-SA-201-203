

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
    <title>Ma convention</title>
    <link rel="stylesheet" href="convention.css">
</head>
<body>
 <nav class="navbar">
    <div class="nav-logo">Stage<span>MMI</span></div> 
  </nav>
<aside class="sidebar">
        <ul class="sidebar-nav">
      <li><a href="dashboard.php"> Dashboard</a></li>
      <li><a href="offres.html">Offres de stage</a></li>
      <li><a href="convention.html" class="active"> Ma convention</a></li>
      <li><a href="mon-stage.html"> Mon stage</a></li>
      <li><a href="evaluation.html">Évaluations</a></li>
      <li><a href="signalement.html"> Signalement</a></li>
      <li><a href="historique.html"> Historique</a></li>
    </ul>
    <div class="sidebar-user">
                <li><a href="deconnexion.php"> Déconnexion</a></li>

      <div class="user-info">
        <div class="user-name"><?php echo $_SESSION['prenom']. " ". $_SESSION['nom'];?></div>
        <div class="user-role">Étudiant MMI</div>
      </div>
    </div>
  </aside>

<div class="main"> <h1>Ma convention de stage</h1>
    <p>Voici les détails de ma convention de stage :</p>

    <div class="convention-statut">
        <div class="statut-icon">a modifier</div>
        <div class="statut-text"><h3>Convention validée</h3></div>
     </div>

    <div class="grid-2">
        <div class ="card">
            <div class="card-title">Information sur l'entreprise</div>
            <div class="info-card">
                <p class="info-label">Nom de l'entreprise </p>
                <p class="info-value">à modifier</p>
            </div>
         <div class="info-card">
                <p class="info-label">Sujet </p>
                <p class="info-value"> à modifier</p>
            </div>
         <div class="info-card">
                <p class="info-label">Date de début </p>
                <p class="info-value">à modifier</p>
            </div>
         <div class="info-card">
                <p class="info-label">Date de fin</p>
                <p class="info-value">à modifier</p> 
            </div>
        <div class="info-card">
                <p class="info-label">Durée </p>
                <p class="info-value">à modifier</p>
            </div>
        </div>

   
        <div class ="card">
            <div class="card-title"> Parties signataires</div>
            <div class="info-card">
                <p class="info-label">Étudiant </p>
                <p class="info-value">à modifier</p>
            </div>
            <div class="info-card">
                <p class="info-label">Entreprise </p>
                <p class="info-value">à modifier</p>
            </div>
            <div class="info-card">
                <p class="info-label"> Maitre de stage </p>
                <p class="info-value">à modifier</p>
            </div>
            <div class="info-card">
                <p class="info-label"> Tuteur  </p>
                <p class="info-value">à modifier</p>
            </div>
            <div class="info-card">
                <p class="info-label"> Administration </p>
                <p class="info-value">à modifier</p>
            </div>
        </div>
    </div>

        <div class ="card">
            <div class="card-title">Maitre de stage</div>
            <div class="grid-3">
                <div class="info-grid-3">
                    <p class="info-cul-label">Nom Prenom </p>
                    <p class="info-cul-value">à modifier</p>
                </div>
                <div class="info-grid-3">
                    <p class="info-cul-label">Poste </p>
                    <p class="info-cul-value">à modifier</p>
                </div>
                <div class="info-grid-3">
                    <p class="info-cul-label">Téléphone </p>
                    <p class="info-cul-value">à modifier</p>
                </div>
            </div>
        </div>
    </div>


</body>

</html>