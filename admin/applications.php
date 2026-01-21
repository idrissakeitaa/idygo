<?php
require_once('../scripts/auth.php');
require_once('../config/db.php');

if (!isAdminLoggedIn()) {
    header('Location: index.php');
    exit;
}

/* Actions */
if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $stmt = $pdo->prepare("UPDATE applications SET status='approved' WHERE id=?");
    $stmt->execute([$id]);
    header('Location: applications.php');
    exit;
}

if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $stmt = $pdo->prepare("UPDATE applications SET status='rejected' WHERE id=?");
    $stmt->execute([$id]);
    header('Location: applications.php');
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM applications WHERE id=?");
    $stmt->execute([$id]);
    header('Location: applications.php');
    exit;
}

/* Liste */
$applications = $pdo->query(
    "SELECT * FROM applications ORDER BY submitted_at DESC"
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Candidatures - Admin IdyGo</title>
</head>
<body>

<h1>Liste des candidatures</h1>

<a href="dashboard.php">⬅ Retour au dashboard</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>Nom</th>
        <th>Email</th>
        <th>Pays</th>
        <th>Service</th>
        <th>Statut</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($applications as $app): ?>
    <tr>
        <td><?= htmlspecialchars($app['student_name']) ?></td>
        <td><?= htmlspecialchars($app['email']) ?></td>
        <td><?= htmlspecialchars($app['country']) ?></td>
        <td><?= htmlspecialchars($app['service']) ?></td>
        <td><?= htmlspecialchars($app['status']) ?></td>
        <td><?= date('d/m/Y', strtotime($app['submitted_at'])) ?></td>
        <td>
            <a href="?approve=<?= $app['id'] ?>">Approuver</a> |
            <a href="?reject=<?= $app['id'] ?>">Refuser</a> |
            <a href="?delete=<?= $app['id'] ?>" onclick="return confirm('Supprimer cette candidature ?')">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
