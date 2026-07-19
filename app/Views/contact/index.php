<?= view('templates/header', ['titre' => $titre]) ?>

<!-- BANNIÈRE -->
<section class="banniere-page">
    <div class="banniere-overlay">
        <div class="banniere-contenu">
            <h1 class="text-white fw-bold" style="font-family:'Georgia',serif;">Contactez-nous</h1>
            <p class="text-white opacity-75">Nous sommes là pour vous</p>
        </div>
    </div>
</section>

<div class="container my-5">
    <div class="row g-5">

        <!-- INFOS DE CONTACT -->
        <div class="col-lg-4">

            <h4 class="fw-bold mb-4" style="color:var(--vert-montagne); font-family:'Georgia',serif;">
                Nos coordonnées
            </h4>

            <div class="contact-info-item mb-4">
                <div class="contact-icone">
                    <i class="bi bi-geo-alt-fill"></i>
                </div>
                <div>
                    <strong>Adresse</strong>
                    <p class="text-muted mb-0">Yaoundé, Minkoameyos<br>Quartier Nkolbisson, Cameroun</p>
                </div>
            </div>

            <div class="contact-info-item mb-4">
                <div class="contact-icone">
                    <i class="bi bi-telephone-fill"></i>
                </div>
                <div>
                    <strong>Téléphone</strong>
                    <p class="text-muted mb-0">
                        <a href="tel:+237694876653" ...>
                            +237 6 94 87 66 53
                        </a>
                    </p>
                </div>
            </div>

            <div class="contact-info-item mb-4">
                <div class="contact-icone">
                    <i class="bi bi-envelope-fill"></i>
                </div>
                <div>
                    <strong>Email</strong>
                    <p class="text-muted mb-0">
                        <a href="mailto:hotellavaleureusemere@gmail.com" ...>
                            hotellavaleureusemere@gmail.com
                        </a>
                    </p>
                </div>
            </div>

            <div class="contact-info-item mb-4">
                <div class="contact-icone">
                    <i class="bi bi-clock-fill"></i>
                </div>
                <div>
                    <strong>Réception</strong>
                    <p class="text-muted mb-0">Ouverte 24h/24 — 7j/7</p>
                </div>
            </div>

            <div class="contact-info-item mb-4">
                <div class="contact-icone">
                    <i class="bi bi-box-arrow-in-right"></i>
                </div>
                <div>
                    <strong>Check-in / Check-out</strong>
                    <p class="text-muted mb-0">Arrivée : 14h00<br>Départ : 12h00</p>
                </div>
            </div>

            <!-- RÉSEAUX SOCIAUX -->
            <div class="mt-4">
                <strong class="d-block mb-3">Suivez-nous</strong>
                <div class="d-flex gap-3">
                    <a href="https://web.facebook.com/people/H%C3%B4tel-La-Valeureuse-M%C3%A8re-HLVM/61581707553824/" 
                    target="_blank" class="reseau-social">
                        <i class="bi bi-facebook"></i>
                    </a>
<a href="https://wa.me/237697251195" 
   target="_blank" class="reseau-social">
    <i class="bi bi-whatsapp"></i>
</a>
                    </a>
                </div>
            </div>
        </div>

        <!-- FORMULAIRE -->
        <div class="col-lg-8">
            <div class="contact-form-card p-5 shadow-sm">

                <h4 class="fw-bold mb-4" style="color:var(--vert-montagne); font-family:'Georgia',serif;">
                    Envoyez-nous un message
                </h4>

                <!-- SUCCÈS -->
                <?php if (session()->getFlashdata('succes')): ?>
                    <div class="alert alert-success rounded-2 mb-4">
                        <i class="bi bi-check-circle me-2"></i>
                        <?= session()->getFlashdata('succes') ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('contact/envoyer') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nom complet *</label>
                            <input type="text" name="nom"
                                   class="form-control contact-input <?= isset($errors['nom']) ? 'is-invalid' : '' ?>"
                                   value="<?= esc($ancien['nom'] ?? '') ?>"
                                   placeholder="Jean Dupont">
                            <?php if (isset($errors['nom'])): ?>
                                <div class="invalid-feedback"><?= $errors['nom'] ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email *</label>
                            <input type="email" name="email"
                                   class="form-control contact-input <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                   value="<?= esc($ancien['email'] ?? '') ?>"
                                   placeholder="votre@email.com">
                            <?php if (isset($errors['email'])): ?>
                                <div class="invalid-feedback"><?= $errors['email'] ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Téléphone</label>
                        <input type="tel" name="telephone"
                               class="form-control contact-input"
                               value="<?= esc($ancien['telephone'] ?? '') ?>"
                               placeholder="+237 6XX XXX XXX">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Sujet *</label>
                        <select name="sujet"
                                class="form-select contact-input <?= isset($errors['sujet']) ? 'is-invalid' : '' ?>">
                            <option value="">-- Choisissez un sujet --</option>
                            <option value="reservation" <?= ($ancien['sujet'] ?? '') === 'reservation' ? 'selected' : '' ?>>
                                Réservation
                            </option>
                            <option value="information" <?= ($ancien['sujet'] ?? '') === 'information' ? 'selected' : '' ?>>
                                Demande d'information
                            </option>
                            <option value="evenement" <?= ($ancien['sujet'] ?? '') === 'evenement' ? 'selected' : '' ?>>
                                Organisation d'événement
                            </option>
                            <option value="restaurant" <?= ($ancien['sujet'] ?? '') === 'restaurant' ? 'selected' : '' ?>>
                                Réservation restaurant
                            </option>
                            <option value="reclamation" <?= ($ancien['sujet'] ?? '') === 'reclamation' ? 'selected' : '' ?>>
                                Réclamation
                            </option>
                            <option value="autre" <?= ($ancien['sujet'] ?? '') === 'autre' ? 'selected' : '' ?>>
                                Autre
                            </option>
                        </select>
                        <?php if (isset($errors['sujet'])): ?>
                            <div class="invalid-feedback"><?= $errors['sujet'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Message *</label>
                        <textarea name="message" rows="6"
                                  class="form-control contact-input <?= isset($errors['message']) ? 'is-invalid' : '' ?>"
                                  placeholder="Écrivez votre message ici..."><?= esc($ancien['message'] ?? '') ?></textarea>
                        <?php if (isset($errors['message'])): ?>
                            <div class="invalid-feedback"><?= $errors['message'] ?></div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn-vert px-5 py-3 fs-6">
                        <i class="bi bi-send me-2"></i>Envoyer le message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- CARTE GOOGLE MAPS -->
<section class="mt-3 mb-0">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1990.3650354436231!2d11.425777191893427!3d3.8679750378460147!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x108bcd00409254b9%3A0x3cbecca259036e77!2sH%C3%94TEL%20La%20valeureuse%20m%C3%A8re!5e0!3m2!1sfr!2scm!4v1784475850143!5m2!1sfr!2scm" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
</section>

<?= view('templates/footer') ?>