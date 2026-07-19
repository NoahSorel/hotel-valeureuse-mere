<?= view('templates/header', ['titre' => $titre]) ?>

<div class="container-fluid py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="color:var(--vert-montagne)">
            <i class="bi bi-calendar-check me-2"></i>Réservations
        </h2>
        <a href="<?= base_url('admin') ?>" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i>Dashboard
        </a>
    </div>

    <!-- MESSAGE SUCCÈS -->
    <?php if (session()->getFlashdata('succes')): ?>
        <div class="alert alert-success rounded-3">
            <i class="bi bi-check-circle me-2"></i>
            <?= session()->getFlashdata('succes') ?>
        </div>
    <?php endif; ?>

    <!-- FILTRES -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
        <a href="<?= base_url('admin/reservations') ?>"
           class="btn-filtre <?= !$statut ? 'actif' : '' ?>">Toutes</a>
        <a href="<?= base_url('admin/reservations?statut=en_attente') ?>"
           class="btn-filtre <?= $statut === 'en_attente' ? 'actif' : '' ?>">En attente</a>
        <a href="<?= base_url('admin/reservations?statut=confirmee') ?>"
           class="btn-filtre <?= $statut === 'confirmee' ? 'actif' : '' ?>">Confirmées</a>
        <a href="<?= base_url('admin/reservations?statut=annulee') ?>"
           class="btn-filtre <?= $statut === 'annulee' ? 'actif' : '' ?>">Annulées</a>
    </div>

    <!-- TABLEAU -->
    <div class="bg-white rounded-4 shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Chambre</th>
                        <th>Arrivée</th>
                        <th>Départ</th>
                        <th>Pers.</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td class="text-muted small">#<?= $r['id'] ?></td>
                        <td>
                            <strong><?= esc($r['nom_client']) ?></strong><br>
                            <small class="text-muted"><?= esc($r['email_client']) ?></small><br>
                            <?php if ($r['telephone']): ?>
                                <small class="text-muted">
                                    <i class="bi bi-telephone me-1"></i><?= esc($r['telephone']) ?>
                                </small>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($r['chambre_nom']) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['date_arrivee'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($r['date_depart'])) ?></td>
                        <td><?= $r['nb_personnes'] ?></td>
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
                        <td>
                            <form action="<?= base_url('admin/reservations/statut/' . $r['id']) ?>" 
                                  method="post" class="d-flex gap-1">
                                <?= csrf_field() ?>
                                <select name="statut" class="form-select form-select-sm" 
                                        style="width:130px">
                                    <option value="en_attente" <?= $r['statut'] === 'en_attente' ? 'selected' : '' ?>>
                                        En attente
                                    </option>
                                    <option value="confirmee" <?= $r['statut'] === 'confirmee' ? 'selected' : '' ?>>
                                        Confirmée
                                    </option>
                                    <option value="annulee" <?= $r['statut'] === 'annulee' ? 'selected' : '' ?>>
                                        Annulée
                                    </option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="bi bi-check"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('templates/footer') ?>