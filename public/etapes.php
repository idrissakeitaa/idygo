<?php include('../includes/header.php'); ?>

<section class="hero-v0">
  <p class="text-uppercase text-primary fw-semibold">Votre parcours</p>
  <h1>Les étapes de votre succès</h1>
  <p>
    Un processus clair de votre premier contact à votre arrivée en Tunisie.
  </p>
</section>

<section class="section-v0">
  <div class="timeline">
    <?php
    $steps = [
      "Prise de contact",
      "Évaluation du dossier",
      "Constitution du dossier",
      "Inscription universitaire",
      "Visa étudiant",
      "Arrivée & intégration"
    ];
    $i = 1;
    foreach ($steps as $step): ?>
      <div class="timeline-item">
        <div class="timeline-number"><?= str_pad($i++, 2, '0', STR_PAD_LEFT) ?></div>
        <div class="card-v0"><?= $step ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include('../includes/footer.php'); ?>
