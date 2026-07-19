<?= view('templates/header', ['titre' => $titre]) ?>

<div class="container py-5" style="max-width:700px">
    <div class="bg-white rounded-4 shadow-sm p-5">
        <h3 class="fw-bold mb-4" style="color:var(--vert-montagne)">
            <i class="bi bi-door-open me-2"></i><?= $titre ?>
        </h3>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger rounded-3">
                <?php foreach ($errors as $e): ?>
                    <div><i class="bi bi-exclamation-circle me-2"></i><?= $e ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('admin/chambres/save') ?>" method="post" 
              enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $chambre['id'] ?? '' ?>">

            <div class="mb-3">
                <label class="form-label fw-bold">Nom de la chambre *</label>
                <input type="text" name="nom" class="form-control"
                       value="<?= esc($chambre['nom'] ?? '') ?>"
                       placeholder="Chambre Sapins">
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Type *</label>
                    <select name="type" class="form-select">
                        <option value="simple"  <?= ($chambre['type'] ?? '') === 'simple'  ? 'selected' : '' ?>>Simple</option>
                        <option value="double"  <?= ($chambre['type'] ?? '') === 'double'  ? 'selected' : '' ?>>Double</option>
                        <option value="suite"   <?= ($chambre['type'] ?? '') === 'suite'   ? 'selected' : '' ?>>Suite</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Prix / nuit (€) *</label>
                    <input type="number" name="prix" class="form-control"
                           value="<?= esc($chambre['prix'] ?? '') ?>"
                           placeholder="120">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Capacité *</label>
                    <input type="number" name="capacite" class="form-control"
                           value="<?= esc($chambre['capacite'] ?? '') ?>"
                           placeholder="2">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Description *</label>
                <textarea name="description" class="form-control" rows="4"
                          placeholder="Décrivez la chambre..."><?= esc($chambre['description'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Image</label>
                <?php if (!empty($chambre['image'])): ?>
                    <div class="mb-2">
                        <img src="<?= base_url('assets/images/chambres/' . $chambre['image']) ?>"
                             style="height:100px; border-radius:8px; object-fit:cover;">
                        <small class="text-muted d-block mt-1">Image actuelle</small>
                    </div>
                <?php endif; ?>
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Formats acceptés : JPG, PNG, WEBP</small>
            </div>

            <div class="mb-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="disponible" 
                           id="disponible" value="1"
                           <?= ($chambre['disponible'] ?? 1) ? 'checked' : '' ?>>
                    <label class="form-check-label fw-bold" for="disponible">
                        Chambre disponible à la réservation
                    </label>
                </div>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" class="btn-or px-5 py-2">
                    <i class="bi bi-save me-2"></i>Enregistrer
                </button>
                <a href="<?= base_url('admin/chambres') ?>" 
                   class="btn btn-outline-secondary px-4 py-2">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<?= view('templates/footer') ?>