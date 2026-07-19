<?= view('templates/header', ['titre' => 'Connexion — Hôtel Montagnard']) ?>

<section class="auth-section d-flex align-items-center justify-content-center py-5">
    <div class="auth-card shadow-lg rounded-4 p-5">

        <div class="text-center mb-4">
            <i class="bi bi-house-heart-fill fs-1" style="color:var(--vert-montagne)"></i>
            <h2 class="fw-bold mt-2" style="color:var(--vert-montagne)">Connexion</h2>
            <p class="text-muted">Accédez à votre espace client</p>
        </div>

        <!-- MESSAGE SUCCÈS -->
        <?php if (session()->getFlashdata('succes')): ?>
            <div class="alert alert-success rounded-3">
                <i class="bi bi-check-circle me-2"></i>
                <?= session()->getFlashdata('succes') ?>
            </div>
        <?php endif; ?>

        <!-- ERREUR GÉNÉRALE -->
        <?php if (isset($errors['login'])): ?>
            <div class="alert alert-danger rounded-3">
                <i class="bi bi-exclamation-circle me-2"></i>
                <?= $errors['login'] ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('auth/login') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-envelope" style="color:var(--vert-montagne)"></i>
                    </span>
                    <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                           value="<?= esc($ancien['email'] ?? '') ?>"
                           placeholder="votre@email.com">
                    <?php if (isset($errors['email'])): ?>
                        <div class="invalid-feedback"><?= $errors['email'] ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-lock" style="color:var(--vert-montagne)"></i>
                    </span>
                    <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                           placeholder="••••••••">
                    <?php if (isset($errors['password'])): ?>
                        <div class="invalid-feedback"><?= $errors['password'] ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="btn-vert w-100 py-3 fs-5">
                <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
            </button>
        </form>

        <p class="text-center mt-4 text-muted">
            Pas encore de compte ?
            <a href="<?= base_url('auth/register') ?>" style="color:var(--vert-montagne)" class="fw-bold">
                S'inscrire
            </a>
        </p>
    </div>
</section>

<?= view('templates/footer') ?>