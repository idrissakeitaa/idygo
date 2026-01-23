<?php include('../includes/header.php'); ?>

<!-- HERO -->
<section class="hero text-center">
  <div class="container" data-aos="fade-up">
    <h1 class="display-5 fw-bold">Pourquoi choisir IdyGo ?</h1>
    <p class="lead mt-4">
      Bien plus qu’un service, IdyGo est votre partenaire de confiance pour réussir
      vos études en Tunisie, de A à Z.
    </p>
  </div>
</section>

<!-- WHY IDYGO -->
<section class="py-5">
  <div class="container">

    <div class="row g-4">
      <?php
      $reasons = [
        ["award", "Expertise reconnue", "Une parfaite maîtrise du système universitaire tunisien."],
        ["users", "Accompagnement personnalisé", "Chaque étudiant bénéficie d’un suivi individuel."],
        ["shield-check", "Sécurité & transparence", "Des démarches claires, fiables et sans surprises."],
        ["clock", "Disponibilité 24/7", "Une assistance continue via WhatsApp et téléphone."],
        ["globe", "Réseau international", "Des étudiants accompagnés dans plusieurs pays."],
        ["heart-handshake", "Engagement humain", "Votre réussite est au cœur de notre mission."]
      ];

      foreach ($reasons as $r): ?>
        <div class="col-md-6 col-lg-4" data-aos="fade-up">
          <div class="service-card h-100">

            <div class="service-icon">
              <i data-lucide="<?= $r[0] ?>"></i>
            </div>

            <h5 class="service-title"><?= $r[1] ?></h5>
            <p class="service-desc"><?= $r[2] ?></p>

          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<?php include('../includes/footer.php'); ?>
