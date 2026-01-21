<?php include('../includes/header.php'); ?>

<!-- HERO -->
<section class="contact-hero py-5 text-center">
    <div class="container">
        <p class="text-uppercase text-primary fw-semibold small">Contact</p>
        <h1 class="fw-bold">Parlons de Votre Projet</h1>
        <p class="text-muted mt-3">
            Notre équipe est disponible pour répondre à toutes vos questions
            et vous accompagner dans votre projet d’études en Tunisie.
        </p>
    </div>
</section>

<!-- CONTACT METHODS -->
<section class="bg-primary py-4">
    <div class="container">
        <div class="row g-3 text-white">
            <div class="col-md-3">
                <a href="https://wa.me/22363779181" class="contact-method d-flex gap-3 text-white text-decoration-none">
                    <strong>WhatsApp</strong><br>+223 63 77 91 81
                </a>
            </div>
            <div class="col-md-3">
                <a href="https://wa.me/22372705282" class="contact-method d-flex gap-3 text-white text-decoration-none">
                    <strong>WhatsApp 2</strong><br>+223 72 70 52 82
                </a>
            </div>
            <div class="col-md-3">
                <a href="tel:+21653395712" class="contact-method d-flex gap-3 text-white text-decoration-none">
                    <strong>Téléphone</strong><br>+216 53 39 57 12
                </a>
            </div>
            <div class="col-md-3">
                <a href="mailto:idygo2025@gmail.com" class="contact-method d-flex gap-3 text-white text-decoration-none">
                    <strong>Email</strong><br>idygo2025@gmail.com
                </a>
            </div>
        </div>
    </div>
</section>

<!-- FORM -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="form-card">
                    <h3 class="fw-bold mb-4">Envoyez-nous un message</h3>

                    <div id="successBox" class="d-none text-center">
                        <h4 class="text-success">Message envoyé !</h4>
                        <p>Notre équipe vous contactera rapidement.</p>
                    </div>

                    <form id="contactForm" method="POST" action="../scripts/contact_process.php">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input name="firstName" class="form-control" placeholder="Prénom" required>
                            </div>
                            <div class="col-md-6">
                                <input name="lastName" class="form-control" placeholder="Nom" required>
                            </div>
                            <div class="col-12">
                                <input type="email" name="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="col-12">
                                <input name="phone" class="form-control" placeholder="Téléphone WhatsApp" required>
                            </div>
                            <div class="col-12">
                                <select name="country" class="form-select" required>
                                    <option value="">Pays</option>
                                    <option>Mali</option><option>Sénégal</option><option>Guinée</option>
                                    <option>Côte d'Ivoire</option><option>Burkina Faso</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <select name="service" class="form-select" required>
                                    <option value="">Service souhaité</option>
                                    <option>Inscription Universitaire</option>
                                    <option>Visa & Documents</option>
                                    <option>Hébergement</option>
                                    <option>Pack Complet</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <textarea name="message" class="form-control" rows="4" placeholder="Votre message" required></textarea>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100">Envoyer le message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- INFO -->
            <div class="col-lg-6">
                <div class="info-card">
                    <h4 class="fw-bold">Informations utiles</h4>
                    <p class="mt-3"><strong>Horaires :</strong><br>
                        Lun–Sam : 8h–20h<br>Dimanche : 10h–18h
                    </p>
                    <p><strong>Zones couvertes :</strong><br>
                        Afrique francophone → Tunisie
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('../includes/footer.php'); ?>
