<?= view('templates/header', ['titre' => $titre]) ?>

<div class="container-fluid py-4 px-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="color:var(--vert-montagne)">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard Admin
        </h2>
        <span class="text-muted">
            <i class="bi bi-calendar me-1"></i><?= date('d/m/Y') ?>
        </span>
    </div>

    <!-- CARTES STATISTIQUES -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stat-card bg-white rounded-4 p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Total réservations</p>
                        <h3 class="fw-bold mb-0"><?= $total_reservations ?></h3>
                    </div>
                    <div class="stat-icone" style="background:rgba(45,106,79,0.1)">
                        <i class="bi bi-calendar-check" style="color:var(--vert-montagne)"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-white rounded-4 p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">En attente</p>
                        <h3 class="fw-bold mb-0 text-warning"><?= $reservations_attente ?></h3>
                    </div>
                    <div class="stat-icone" style="background:rgba(201,168,76,0.1)">
                        <i class="bi bi-hourglass-split" style="color:var(--or)"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-white rounded-4 p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Chambres</p>
                        <h3 class="fw-bold mb-0"><?= $total_chambres ?></h3>
                    </div>
                    <div class="stat-icone" style="background:rgba(107,68,35,0.1)">
                        <i class="bi bi-door-open" style="color:var(--marron)"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-white rounded-4 p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 small">Clients inscrits</p>
                        <h3 class="fw-bold mb-0"><?= $total_clients ?></h3>
                    </div>
                    <div class="stat-icone" style="background:rgba(82,183,136,0.1)">
                        <i class="bi bi-people" style="color:var(--vert-clair)"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- RACCOURCIS -->
    <div class="row g-3 mb-5">
        <div class="col-md-3">
            <a href="<?= base_url('admin/reservations') ?>" 
               class="raccourci-card text-decoration-none d-block p-3 rounded-3 text-center">
                <i class="bi bi-calendar-check fs-3"></i>
                <p class="mb-0 mt-2 fw-bold small">Réservations</p>
            </a>
        </div>
        <div class="col-md-3">
            <a href="<?= base_url('admin/chambres') ?>" 
               class="raccourci-card text-decoration-none d-block p-3 rounded-3 text-center">
                <i class="bi bi-door-open fs-3"></i>
                <p class="mb-0 mt-2 fw-bold small">Chambres</p>
            </a>
        </div>
        <div class="col-md-3">
            <a href="<?= base_url('admin/chambres/nouvelle') ?>" 
               class="raccourci-card text-decoration-none d-block p-3 rounded-3 text-center">
                <i class="bi bi-plus-circle fs-3"></i>
                <p class="mb-0 mt-2 fw-bold small">Ajouter chambre</p>
            </a>
        </div>
        <div class="col-md-3">
            <a href="<?= base_url() ?>" 
               class="raccourci-card text-decoration-none d-block p-3 rounded-3 text-center">
                <i class="bi bi-eye fs-3"></i>
                <p class="mb-0 mt-2 fw-bold small">Voir le site</p>
            </a>
        </div>
    </div>

    <!-- DERNIÈRES RÉSERVATIONS -->
    <div class="bg-white rounded-4 shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Dernières réservations</h5>
            <a href="<?= base_url('admin/reservations') ?>" 
               class="text-decoration-none small" style="color:var(--vert-montagne)">
                Voir tout <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Chambre</th>
                        <th>Arrivée</th>
                        <th>Départ</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dernieres_reservations as $r): ?>
                    <tr>
                        <td class="text-muted small">#<?= $r['id'] ?></td>
                        <td>
                            <strong><?= esc($r['nom_client']) ?></strong><br>
                            <small class="text-muted"><?= esc($r['email_client']) ?></small>
                        </td>
                        <td><?= esc($r['chambre_nom']) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['date_arrivee'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['date_depart'])) ?></td>
                        <td>
                            <?php
                                $badge = match($r['statut']) {
                                    'confirmee' => 'bg-success',
                                    'annulee'   => 'bg-danger',
                                    default     => 'bg-warning text-dark',
                                };
                            ?>
                            <span class="badge <?= $badge ?>">
                                <?= ucfirst(str_replace('_', ' ', $r['statut'])) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>