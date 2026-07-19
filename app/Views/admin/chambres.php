<?= view('templates/header', ['titre' => $titre]) ?>

<div class="container-fluid py-4 px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="color:var(--vert-montagne)">
            <i class="bi bi-door-open me-2"></i>Chambres
        </h2>
        <a href="<?= base_url('admin/chambres/nouvelle') ?>" class="btn-or px-4 py-2 text-decoration-none">
            <i class="bi bi-plus-circle me-2"></i>Ajouter une chambre
        </a>
    </div>

    <?php if (session()->getFlashdata('succes')): ?>
        <div class="alert alert-success rounded-3">
            <i class="bi bi-check-circle me-2"></i>
            <?= session()->getFlashdata('succes') ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($chambres as $c): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <img src="<?= base_url('assets/images/chambres/' . $c['image']) ?>"
                     style="height:180px; object-fit:cover;"
                     onerror="this.src='https://placehold.co/400x180/2d6a4f/white?text=Chambre'"
                     alt="<?= esc($c['nom']) ?>">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="fw-bold mb-1"><?= esc($c['nom']) ?></h6>
                            <span class="badge-type"><?= ucfirst($c['type']) ?></span>
                        </div>
                        <span class="prix-chambre"><?= number_format($c['prix'], 0) ?> €</span>
                    </div>
                    <p class="text-muted small mt-2 mb-3">
                        <?= mb_strimwidth(esc($c['description']), 0, 70, '...') ?>
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge <?= $c['disponible'] ? 'bg-success' : 'bg-danger' ?>">
                            <?= $c['disponible'] ? 'Disponible' : 'Indisponible' ?>
                        </span>
                        <div class="d-flex gap-2">
                            <a href="<?= base_url('admin/chambres/modifier/' . $c['id']) ?>"
                               class="btn btn-sm btn-outline-success">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= base_url('admin/chambres/supprimer/' . $c['id']) ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Supprimer cette chambre ?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?= view('templates/footer') ?>