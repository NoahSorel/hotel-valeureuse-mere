<?= view('templates/header', ['titre' => $titre]) ?>

<div class="container my-5">

    <!-- RETOUR -->
    <a href="<?= base_url('chambres') ?>" class="text-decoration-none text-muted mb-4 d-inline-block">
        <i class="bi bi-arrow-left me-1"></i>Retour aux chambres
    </a>

    <div class="row g-5">

        <!-- IMAGE -->
        <div class="col-lg-7">
            <img src="<?= base_url('assets/images/chambres/' . $chambre['image']) ?>"
                 class="img-fluid rounded-4 shadow w-100"
                 style="max-height:480px; object-fit:cover;"
                 onerror="this.src='https://placehold.co/700x480/2d6a4f/white?text=<?= esc($chambre['nom']) ?>'"
                 alt="<?= esc($chambre['nom']) ?>">
        </div>

        <!-- INFOS -->
        <div class="col-lg-5">
            <span class="badge-type"><?= ucfirst($chambre['type']) ?></span>
            <h1 class="fw-bold mt-2 mb-1" style="color:var(--vert-montagne)">
                <?= esc($chambre['nom']) ?>
            </h1>
            <p class="prix-chambre fs-3 mb-3">
                <?= number_format($chambre['prix'], 0, ',', ' ') ?> FCFA <small class="text-muted fs-6">/nuit</small>
            </p>

            <p class="text-muted"><?= esc($chambre['description']) ?></p>

            <!-- ÉQUIPEMENTS -->
            <div class="equipements mt-4 mb-4">
                <h6 class="fw-bold mb-3">Équipements inclus</h6>
                <div class="row g-2">
                    <div class="col-6">
                        <span class="equip-item"><i class="bi bi-wifi me-2"></i>WiFi gratuit</span>
                    </div>
                    <div class="col-6">
                        <span class="equip-item"><i class="bi bi-snow me-2"></i>Climatisation</span>
                    </div>
                    <div class="col-6">
                        <span class="equip-item"><i class="bi bi-tv me-2"></i>Télévision</span>
                    </div>
                    <div class="col-6">
                        <span class="equip-item"><i class="bi bi-droplet me-2"></i>Salle de bain</span>
                    </div>
                    <div class="col-6">
                        <span class="equip-item">
                            <i class="bi bi-people me-2"></i><?= $chambre['capacite'] ?> personne(s)
                        </span>
                    </div>
                    <div class="col-6">
                        <span class="equip-item"><i class="bi bi-cup-hot me-2"></i>Machine à café</span>
                    </div>
                </div>
            </div>

            <!-- BOUTON RÉSERVER -->
            <?php if ($chambre['disponible']): ?>
                <a href="<?= base_url('reservations/nouvelle/' . $chambre['id']) ?>"
                   class="btn-or w-100 py-3 text-center text-decoration-none d-block fs-5">
                    <i class="bi bi-calendar-plus me-2"></i>Réserver cette chambre
                </a>
            <?php else: ?>
                <button class="btn btn-secondary w-100 py-3" disabled>
                    <i class="bi bi-x-circle me-2"></i>Chambre indisponible
                </button>
            <?php endif; ?>

            <p class="text-muted text-center mt-2 small">
                <i class="bi bi-shield-check me-1 text-success"></i>
                Annulation gratuite jusqu'à 48h avant l'arrivée
            </p>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>