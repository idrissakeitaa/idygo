<?php include('../includes/header.php'); ?>

<section class="hero-v0">
  <p class="text-uppercase text-primary fw-semibold">Nos services</p>
  <h1>Un accompagnement sur mesure</h1>
  <p>
    Tous les services nécessaires pour réussir votre projet d’études en Tunisie.
  </p>
</section>

<section class="section-v0">
  <div class="container grid-v0 grid-3">
    <?php
    $services = [
      "Inscription Universitaire",
      "Visa & Documents",
      "Hébergement",
      "Orientation académique",
      "Accueil & intégration",
      "Support continu"
    ];
    foreach ($services as $s): ?>
      <div class="card-v0"><?= $s ?></div>
    <?php endforeach; ?>
  </div>
</section>

<?php include('../includes/footer.php'); ?>
