<?= view('templates/header', ['titre' => $titre]) ?>

<div class="container my-5">
    <h2 class="fw-bold mb-4" style="color:var(--vert-montagne)">
        <i class="bi bi-calendar-check me-2"></i>Mes Réservations
    </h2>

    <?php if (empty($reservations)): ?>
        <div class="text-center py-5">
            <i class="bi bi-calendar-x fs-1 text-muted"></i>
            <p class="mt-3 text-muted">Vous n'avez pas encore de réservation.</p>
            <a href="<?= base_url('chambres') ?>" class="btn-or mt-2 px-4 py-2 text-decoration-none">
                Voir nos chambres
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($reservations as $r): ?>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="row g-0">
                        <div class="col-4">
                            <img src="<?= base_url('assets/images/chambres/' . $r['image']) ?>"
                                 class="img-fluid h-100"
                                 style="object-fit:cover;"
                                 onerror="this.src='https://placehold.co/200x150/2d6a4f/white?text=Chambre'"
                                 alt="<?= esc($r['chambre_nom']) ?>">
                        </div>
                        <div class="col-8 p-3">
                            <h6 class="fw-bold"><?= esc($r['chambre_nom']) ?></h6>
                            <p class="text-muted small mb-1">
                                <i class="bi bi-calendar me-1"></i>
                                <?= date('d/m/Y', strtotime($r['date_arrivee'])) ?> →
                                <?= date('d/m/Y', strtotime($r['date_depart'])) ?>
                            </p>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-people me-1"></i><?= $r['nb_personnes'] ?> personne(s)
                            </p>
                            <?php
                                $badgeClass = match($r['statut']) {
                                    'confirmee'  => 'bg-success',
                                    'annulee'    => 'bg-danger',
                                    default      => 'bg-warning text-dark',
                                };
                                $badgeTexte = match($r['statut']) {
                                    'confirmee'  => 'Confirmée',
                                    'annulee'    => 'Annulée',
                                    default      => 'En attente',
                                };
                            ?>
                            <span class="badge <?= $badgeClass ?>">
                                <?= $badgeTexte ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= view('templates/footer') ?>