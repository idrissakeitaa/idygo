<?php
// Ici plus tard tu mettras les vraies stats depuis la BDD
$total = 5;
$pending = 1;
$approved = 3;
$rejected = 1;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Admin – Tableau de bord</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- CSS Admin -->
  <link rel="stylesheet" href="/idygo/assets/css/admin.css">
</head>

<body>

<div class="admin-layout">

  <?php include 'sidebar.php'; ?>

  <main class="admin-content">

    <h1 class="page-title">Tableau de bord</h1>
    <p class="page-subtitle">
      Bienvenue dans votre espace d'administration IdyGo
    </p>

    <!-- STATS -->
    <div class="stats-grid">

      <div class="stat-card">
        <p>Total Candidatures</p>
        <h3><?= $total ?></h3>
      </div>

      <div class="stat-card warning">
        <p>En attente</p>
        <h3><?= $pending ?></h3>
      </div>

      <div class="stat-card success">
        <p>Approuvées</p>
        <h3><?= $approved ?></h3>
      </div>

      <div class="stat-card danger">
        <p>Refusées</p>
        <h3><?= $rejected ?></h3>
      </div>

    </div>

    <!-- TABLE -->
    <div class="table-card mt-4">
      <div class="table-header">
        <div>
          <h4>Candidatures récentes</h4>
          <small>Les dernières demandes reçues</small>
        </div>
        <a href="applications.php" class="btn btn-outline-primary btn-sm">
          Voir tout →
        </a>
      </div>

      <table class="table align-middle">
        <thead>
          <tr>
            <th>Nom</th>
            <th>Pays</th>
            <th>Service</th>
            <th>Statut</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>Jean Mamadou Samake</strong></td>
            <td>Mali</td>
            <td>Inscription</td>
            <td><span class="badge success">Approuvée</span></td>
            <td>18/01/2026</td>
          </tr>
          <tr>
            <td><strong>Idrissa Keita</strong></td>
            <td>Mali</td>
            <td>Inscription</td>
            <td><span class="badge success">Approuvée</span></td>
            <td>18/01/2026</td>
          </tr>
          <tr>
            <td><strong>Mamadou Diallo</strong></td>
            <td>Sénégal</td>
            <td>Inscription Universitaire</td>
            <td><span class="badge danger">Refusée</span></td>
            <td>15/01/2026</td>
          </tr>
        </tbody>
      </table>
    </div>

  </main>

</div>

</body>
</html>
