<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_email'] = $admin['email'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Email ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion Admin – IdyGo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- Custom CSS -->
  <link rel="stylesheet" href="/idygo/assets/css/style.css">
</head>

<body class="admin-login-body">

<div class="admin-login-wrapper">

  <!-- LEFT SIDE (BRAND) -->
  <div class="admin-login-left d-none d-lg-flex">
    <div class="admin-brand">
      <h1 class="fw-bold mb-3">IdyGo Admin</h1>
      <p class="opacity-75">
        Plateforme de gestion sécurisée<br>
        des candidatures étudiantes.
      </p>

      <div class="admin-stats mt-5">
        <div>
          <strong>500+</strong>
          <span>Étudiants</span>
        </div>
        <div>
          <strong>50+</strong>
          <span>Universités</span>
        </div>
      </div>
    </div>
  </div>

  <!-- RIGHT SIDE (LOGIN FORM) -->
  <div class="admin-login-right">
    <div class="admin-login-card">

      <div class="text-center mb-4">
        <div class="admin-icon mb-3">
          <i data-lucide="lock"></i>
        </div>
        <h3 class="fw-bold">Connexion Administrateur</h3>
        <p class="text-muted">Accès sécurisé à l’espace admin</p>
      </div>

      <?php if ($error): ?>
        <div class="alert alert-danger text-center">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form method="post">

        <div class="mb-3">
          <label class="form-label">Adresse Email</label>
          <input type="email" name="email" class="form-control" placeholder="admin@idygo.com" required>
        </div>

        <div class="mb-4">
          <label class="form-label">Mot de passe</label>
          <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-lg">
          Se connecter
        </button>

      </form>

      <div class="text-center mt-4">
        <small class="text-muted">
          © <?= date('Y') ?> IdyGo – Administration
        </small>
      </div>

    </div>
  </div>

</div>

<script>
  lucide.createIcons();
</script>

</body>
</html>
