<?php include('../includes/header.php'); ?>

<!-- HERO SERVICES -->
<section class="hero text-center">
  <div class="container" data-aos="fade-up">
    <h1 class="display-5 fw-bold">Nos Services</h1>
    <p class="lead mt-4">
      Un accompagnement complet et personnalisé pour réussir votre projet
      d’études en Tunisie, sans stress ni mauvaises surprises.
    </p>
  </div>
</section>

<!-- SERVICES LIST -->
<section class="py-5">
  <div class="container">

    <div class="row g-4">
      <?php
      $services = [
        [
          "icon" => "graduation-cap",
          "title" => "Inscription Universitaire",
          "desc" => "Analyse de votre profil, choix de la filière et gestion complète du dossier jusqu’à l’admission."
        ],
        [
          "icon" => "file-text",
          "title" => "Visa & Documents",
          "desc" => "Préparation, légalisation et suivi du dossier de visa étudiant auprès des autorités compétentes."
        ],
        [
          "icon" => "home",
          "title" => "Hébergement",
          "desc" => "Recherche de logements sécurisés, proches de votre université et adaptés à votre budget."
        ],
        [
          "icon" => "book-open",
          "title" => "Orientation Académique",
          "desc" => "Conseils personnalisés pour choisir la filière la plus adaptée à votre projet professionnel."
        ],
        [
          "icon" => "users",
          "title" => "Accueil & Intégration",
          "desc" => "Accueil à l’aéroport, accompagnement à l’installation et aide aux démarches locales."
        ],
        [
          "icon" => "headphones",
          "title" => "Support Continu",
          "desc" => "Une équipe disponible avant, pendant et après votre arrivée en Tunisie."
        ],
      ];

      foreach ($services as $service): ?>
        <div class="col-md-6 col-lg-4" data-aos="fade-up">
          <div class="service-card h-100">

            <div class="service-icon">
              <i data-lucide="<?= $service['icon'] ?>"></i>
            </div>

            <h5 class="service-title">
              <?= $service['title'] ?>
            </h5>

            <p class="service-desc">
              <?= $service['desc'] ?>
            </p>

          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- CTA -->
<section class="py-5 bg-light text-center">
  <div class="container" data-aos="zoom-in">
    <h2 class="fw-bold mb-3">Besoin d’un accompagnement ?</h2>
    <p class="text-muted mb-4">
      Parlez directement avec un conseiller IdyGo pour évaluer votre projet.
    </p>
    <a href="contact.php" class="btn btn-primary btn-lg">
      Contacter un conseiller
    </a>
  </div>
</section>

<?php include('../includes/footer.php'); ?>
