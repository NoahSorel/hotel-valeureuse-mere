<?= view('templates/header', ['titre' => $titre]) ?>

<div class="container my-5">
    <div class="confirmation-card mx-auto text-center p-5 rounded-4 shadow">

        <div class="confirmation-icone mb-4">
            <i class="bi bi-check-circle-fill"></i>
        </div>

        <h2 class="fw-bold mb-2" style="color:var(--vert-montagne)">
            Réservation confirmée !
        </h2>
        <p class="text-muted mb-4">
            Merci <strong><?= esc($reservation['nom']) ?></strong>, 
            votre réservation a bien été enregistrée.
        </p>

        <!-- RÉCAPITULATIF -->
        <div class="recap-confirmation text-start mx-auto mb-4">
            <div class="recap-ligne">
                <span><i class="bi bi-door-open me-2"></i>Chambre</span>
                <strong><?= esc($reservation['chambre']) ?></strong>
            </div>
            <div class="recap-ligne">
                <span><i class="bi bi-calendar-check me-2"></i>Arrivée</span>
                <strong><?= date('d/m/Y', strtotime($reservation['date_arrivee'])) ?></strong>
            </div>
            <div class="recap-ligne">
                <span><i class="bi bi-calendar-x me-2"></i>Départ</span>
                <strong><?= date('d/m/Y', strtotime($reservation['date_depart'])) ?></strong>
            </div>
            <div class="recap-ligne">
                <span><i class="bi bi-moon me-2"></i>Durée</span>
                <strong><?= $reservation['nuits'] ?> nuit(s)</strong>
            </div>
            <div class="recap-ligne">
                <span><i class="bi bi-envelope me-2"></i>Email</span>
                <strong><?= esc($reservation['email']) ?></strong>
            </div>
            <div class="recap-ligne border-top pt-3 mt-2">
                <span class="fs-5 fw-bold">Total</span>
                <span class="prix-chambre fs-4">
                    <?= number_format($reservation['total'], 0, ',', ' ') ?> FCFA
                </span>
            </div>
        </div>

        <p class="text-muted small mb-4">
            <i class="bi bi-info-circle me-1"></i>
            Un email de confirmation vous sera envoyé à 
            <strong><?= esc($reservation['email']) ?></strong>
        </p>

        <div class="d-flex gap-3 justify-content-center">
            <a href="<?= base_url() ?>" class="btn-vert px-4 py-2 text-decoration-none">
                <i class="bi bi-house me-2"></i>Accueil
            </a>
            <a href="<?= base_url('chambres') ?>" class="btn-or px-4 py-2 text-decoration-none">
                <i class="bi bi-door-open me-2"></i>Autres chambres
            </a>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>