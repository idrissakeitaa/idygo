<?php include('../includes/header.php'); ?>

<!-- HERO -->
<section class="hero text-center">
  <div class="container" data-aos="fade-up">
    <h1 class="display-5 fw-bold">Les étapes de votre parcours</h1>
    <p class="lead mt-4">
      Un processus clair, structuré et sécurisé jusqu’à votre arrivée en Tunisie.
    </p>
  </div>
</section>

<!-- STEPS -->
<section class="py-5">
  <div class="container">

    <div class="row g-4">
      <?php
      $steps = [
        ["01", "message-circle", "Prise de contact", "Échange initial pour comprendre votre projet."],
        ["02", "file-search", "Étude du dossier", "Analyse de votre profil académique."],
        ["03", "file-text", "Constitution du dossier", "Préparation complète des documents requis."],
        ["04", "graduation-cap", "Inscription universitaire", "Soumission et suivi de votre candidature."],
        ["05", "plane", "Visa étudiant", "Accompagnement dans les démarches de visa."],
        ["06", "home", "Arrivée & intégration", "Accueil, logement et installation en Tunisie."]
      ];

      foreach ($steps as $s): ?>
        <div class="col-md-6 col-lg-4" data-aos="fade-up">
          <div class="service-card h-100">

            <div class="service-icon">
              <strong class="text-white"><?= $s[0] ?></strong>
            </div>

            <h5 class="service-title"><?= $s[2] ?></h5>
            <p class="service-desc"><?= $s[3] ?></p>

          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<?php include('../includes/footer.php'); ?>
