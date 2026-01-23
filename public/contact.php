<?php include('../includes/header.php'); ?>

<!-- HERO (SANS AOS) -->
<section class="hero text-center">
  <div class="container">
    <h1 class="display-5 fw-bold">Candidature & Contact</h1>
    <p class="lead mt-4">
      Parlez-nous de votre projet et commencez votre parcours avec IdyGo.
    </p>
  </div>
</section>

<!-- FORMULAIRE (AOS UNIQUEMENT SUR LE CONTENEUR) -->
<section class="py-5">
  <div class="container" data-aos="fade-up">

    <div class="row justify-content-center">
      <div class="col-lg-8">

        <?php if (isset($_GET['success'])): ?>
          <div class="alert alert-success text-center mb-4">
            ✅ Votre candidature a été envoyée avec succès.
          </div>
        <?php endif; ?>

<div class="form-card form-card-premium">

  <div class="text-center mb-4">
    <h3 class="fw-bold mb-2">Parlez-nous de votre projet</h3>
    <p class="text-muted">
      Remplissez ce formulaire, un conseiller IdyGo vous contactera rapidement.
    </p>
  </div>

  <form method="post" action="../scripts/contact_process.php">

    <div class="row g-4">

      <div class="col-md-6">
        <label class="form-label">Prénom</label>
        <input type="text" name="firstName" class="form-control" placeholder="Ex: Idrissa" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Nom</label>
        <input type="text" name="lastName" class="form-control" placeholder="Ex: Keita" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Adresse Email</label>
        <input type="email" name="email" class="form-control" placeholder="exemple@email.com" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Téléphone WhatsApp</label>
        <input type="tel" name="phone" class="form-control" placeholder="+223 xx xx xx xx" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Pays</label>
        <select name="country" class="form-select" required>
          <option value="">Sélectionnez votre pays</option>
          <option>Mali</option>
          <option>Sénégal</option>
          <option>Guinée</option>
          <option>Côte d’Ivoire</option>
          <option>Burkina Faso</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Service souhaité</label>
        <select name="service" class="form-select" required>
          <option value="">Choisissez un service</option>
          <option>Inscription Universitaire</option>
          <option>Visa & Documents</option>
          <option>Hébergement</option>
          <option>Pack Complet</option>
        </select>
      </div>

      <div class="col-12">
        <label class="form-label">Votre message</label>
        <textarea
          name="message"
          class="form-control"
          rows="4"
          placeholder="Décrivez votre projet d’études, votre niveau, vos questions…"
          required
        ></textarea>
      </div>

      <div class="col-12 text-center mt-3">
        <button type="submit" class="btn btn-primary btn-lg px-5">
          Envoyer ma candidature
        </button>
      </div>

    </div>

  </form>

</div>

        <!-- ✅ FIN FORM CARD -->

      </div>
    </div>

  </div>
</section>

<?php include('../includes/footer.php'); ?>
