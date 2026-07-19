<?= view('templates/header', ['titre' => $titre]) ?>

<!-- BANNIÈRE -->
<section class="banniere-page">
    <div class="banniere-overlay">
        <h1 class="text-white fw-bold">Nos Chambres</h1>
        <p class="text-white opacity-75">Choisissez votre havre de paix</p>
    </div>
</section>

<!-- FILTRES -->
<section class="container my-5">
    <div class="filtres-bar d-flex flex-wrap gap-2 justify-content-center mb-5">
        <a href="<?= base_url('chambres') ?>" 
           class="btn-filtre <?= !$type ? 'actif' : '' ?>">
            <i class="bi bi-grid me-1"></i>Toutes
        </a>
        <a href="<?= base_url('chambres?type=simple') ?>" 
           class="btn-filtre <?= $type === 'simple' ? 'actif' : '' ?>">
            <i class="bi bi-person me-1"></i>Simples
        </a>
        <a href="<?= base_url('chambres?type=double') ?>" 
           class="btn-filtre <?= $type === 'double' ? 'actif' : '' ?>">
            <i class="bi bi-people me-1"></i>Doubles
        </a>
        <a href="<?= base_url('chambres?type=suite') ?>" 
           class="btn-filtre <?= $type === 'suite' ? 'actif' : '' ?>">
            <i class="bi bi-stars me-1"></i>Suites
        </a>
    </div>

    <!-- LISTE DES CHAMBRES -->
    <?php if (empty($chambres)): ?>
        <div class="text-center py-5">
            <i class="bi bi-door-closed fs-1 text-muted"></i>
            <p class="mt-3 text-muted">Aucune chambre disponible pour ce filtre.</p>
            <a href="<?= base_url('chambres') ?>" class="btn-vert mt-2">Voir toutes les chambres</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($chambres as $chambre): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card-chambre card h-100">
                    <div class="position-relative">
                        <img src="<?= base_url('assets/images/chambres/' . $chambre['image']) ?>"
                             class="card-img-top"
                             onerror="this.src='https://placehold.co/400x250/2d6a4f/white?text=Chambre'"
                             alt="<?= esc($chambre['nom']) ?>">
                        <span class="badge-type position-absolute top-0 start-0 m-3">
                            <?= ucfirst($chambre['type']) ?>
                        </span>
                        <?php if ($chambre['disponible']): ?>
                            <span class="badge bg-success position-absolute top-0 end-0 m-3">
                                <i class="bi bi-check-circle me-1"></i>Disponible
                            </span>
                        <?php else: ?>
                            <span class="badge bg-danger position-absolute top-0 end-0 m-3">
                                <i class="bi bi-x-circle me-1"></i>Indisponible
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body d-flex flex-column p-4">
                        <h5 class="fw-bold"><?= esc($chambre['nom']) ?></h5>
                        <p class="text-muted small flex-grow-1">
                            <?= mb_strimwidth(esc($chambre['description']), 0, 100, '...') ?>
                        </p>
                        <div class="d-flex align-items-center gap-3 mb-3 text-muted small">
                            <span><i class="bi bi-people me-1"></i><?= $chambre['capacite'] ?> pers.</span>
                            <span><i class="bi bi-wifi me-1"></i>WiFi</span>
                            <span><i class="bi bi-snow me-1"></i>Clim</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="prix-chambre"><?= number_format($chambre['prix'], 0, ',', ' ') ?> FCFA<small>/nuit</small></span>
                                <small class="text-muted">/nuit</small>
                            </div>
                            <a href="<?= base_url('chambres/' . $chambre['id']) ?>"
                               class="btn-vert py-2 px-4 text-decoration-none">
                                Voir <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?= view('templates/footer') ?>