<?php
require_once('../scripts/auth.php');
require_once('../config/db.php');

if (!isAdminLoggedIn()) {
    header('Location: index.php');
    exit;
}

$total = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM applications WHERE status='pending'")->fetchColumn();
$approved = $pdo->query("SELECT COUNT(*) FROM applications WHERE status='approved'")->fetchColumn();
$rejected = $pdo->query("SELECT COUNT(*) FROM applications WHERE status='rejected'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin IdyGo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/idygo/assets/css/custom.css">
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <aside class="col-md-2 sidebar">
            <h4 class="text-white text-center mb-4">IdyGo Admin</h4>
            <a class="active" href="dashboard.php">Dashboard</a>
            <a href="applications.php">Candidatures</a>
            <a href="logout.php">Déconnexion</a>
        </aside>

        <!-- CONTENT -->
        <main class="col-md-10 p-5">

            <h2 class="mb-4">Tableau de bord</h2>

            <div class="row g-4 mb-5">
                <div class="col-md-3">
                    <div class="stat-card">
                        <h6>Total</h6>
                        <h2><?= $total ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <h6>En attente</h6>
                        <h2><?= $pending ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <h6>Approuvées</h6>
                        <h2><?= $approved ?></h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <h6>Refusées</h6>
                        <h2><?= $rejected ?></h2>
                    </div>
                </div>
            </div>

            <a href="applications.php" class="btn btn-accent">
                Voir toutes les candidatures
            </a>

        </main>
    </div>
</div>

</body>
</html>
