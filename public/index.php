<?php require_once __DIR__ . '/../includes/header.php'; ?>

<section class="hero text-center">
  <div class="container" data-aos="fade-up">
    <h1 class="display-4 fw-bold">Étudier en Tunisie<br>en toute sérénité</h1>
    <p class="lead mt-4">
      IdyGo accompagne les étudiants internationaux de A à Z.
    </p>
    <a href="contact.php" class="btn btn-light btn-lg mt-4">
      Commencer ma candidature
    </a>
  </div>
</section>

<section class="py-5">
  <div class="container">

    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="section-title">Nos Services</h2>
      <p class="section-subtitle">
        Un accompagnement complet pour réussir votre projet d’études en Tunisie
      </p>
    </div>

    <div class="row g-4">
      <?php
      $services = [
        [
          "icon" => "graduation-cap",
          "title" => "Inscription Universitaire",
          "desc" => "Choix de la filière, université et gestion complète du dossier"
        ],
        [
          "icon" => "file-text",
          "title" => "Visa & Documents",
          "desc" => "Préparation, légalisation et suivi du visa étudiant"
        ],
        [
          "icon" => "home",
          "title" => "Hébergement",
          "desc" => "Logements sécurisés proches de votre université"
        ],
        [
          "icon" => "users",
          "title" => "Accueil & Intégration",
          "desc" => "Accueil aéroport et accompagnement à l’arrivée"
        ],
      ];

      foreach ($services as $service): ?>
        <div class="col-md-6 col-lg-3" data-aos="fade-up">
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

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
