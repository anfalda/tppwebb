<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Résultats - Portail Hajj 2026</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<!-- NAVBAR -->
<nav>
  <div class="nav-logo">
    <div class="ar">وزارة الشؤون الدينية والأوقاف</div>
  </div>
  <div class="nav-links">
    <a href="index.php">Accueil</a>                      
    <a href="informations.php">Informations</a>  
    <a href="resultats.php" class="active">Résultats</a>                   
    <a href="connexion.php">Connexion</a>                  
    <a href="inscription.php" class="btn-inscription">Inscription</a>  
  </div>
</nav>

<div class="resultats-hero">
  <div>
    <div class="resultats-label">Archives Officielles</div>
    <h1>Résultats du Tirage au Sort du Hajj</h1>
    <p>Consultez en toute transparence l'historique des sessions précédentes et vérifiez votre statut pour la session actuelle 2026.</p>
  </div>
  <div class="resultats-kaaba"></div>
</div>

<div class="sessions-card">
  <div class="sessions-header">
    <h3>Historique des Sessions</h3>
  </div>
  <table style="width:100%; border-collapse: collapse;">
    <thead>
      <tr><th>Session / Année</th><th>Date du Tirage</th><th>Participants</th><th>Liste des Gagnants</th></tr>
    </thead>
    <tbody>
    <?php
    require_once 'includes/config.php';
    $conn = getConnection();
    // Afficher uniquement les sessions dont l'état est 'effectue' ou 'inscriptions_ouvertes'
    // Cela exclut automatiquement la session 2027 (planifie)
    $tirages = $conn->query("
        SELECT t.*, 
               (SELECT COUNT(*) FROM inscrits WHERE id_tirage = t.id_tirage) as nb_inscrits,
               (SELECT COUNT(*) FROM resultats WHERE id_tirage = t.id_tirage) as nb_gagnants
        FROM tirage t 
        WHERE t.etat_tirage IN ('effectue', 'inscriptions_ouvertes')
        ORDER BY t.date_tirage DESC
    ");
    while($t = $tirages->fetch_assoc()):
        $annee = date('Y', strtotime($t['date_tirage']));
    ?>
    <tr>
      <td><strong>Session Hajj <?php echo $annee; ?></strong></td>
      <td><?php echo date('d M Y', strtotime($t['date_tirage'])); ?></td>
      <td><span class="badge-candidats"><?php echo number_format($t['nb_inscrits']); ?> Candidats</span></td>
      <td><a href="liste_gagnants.php?id=<?php echo $t['id_tirage']; ?>" class="link-consult">👁 Consulter la liste</a></td>
    </tr>
    <?php endwhile; ?>
  </table>
 </div>



<!-- Footer -->
<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <div class="footer-logo-text">
        <span class="ar">وزارة الشؤون الدينية والأوقاف</span>
      </div>
      <p>Institution publique au service des citoyens pour l'organisation et la gestion des affaires religieuses et du Hajj.</p>
    </div>
    <div class="footer-col">
      <h4>Liens Utiles</h4>
      <a>Mentions Légales</a>
      <a>Contact</a>
      <a>Politique de Confidentialité</a>
      <a>Aide</a>
    </div>
    <div class="footer-col">
      <h4>Suivez-nous</h4>
     <div class="footer-social">
 <a href="https://www.marw.dz" target="_blank" class="social-btn">
  <img src="https://cdn-icons-png.flaticon.com/512/841/841364.png" alt="Website">
</a>

  <a href="https://www.facebook.com" target="_blank" class="social-btn">
    <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook">
  </a>

  <a href="https://twitter.com" target="_blank" class="social-btn">
    <img src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="Twitter">
  </a>
</div>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2026 Ministère des Affaires Religieuses et des Wakfs. Tous droits réservés.</p>
  </div>
</footer>

</tbody>
</html>