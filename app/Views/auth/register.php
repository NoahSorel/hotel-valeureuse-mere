<?= view('templates/header', ['titre' => 'Inscription — Hôtel Montagnard']) ?>

<section class="auth-section d-flex align-items-center justify-content-center py-5">
    <div class="auth-card shadow-lg rounded-4 p-5">

        <div class="text-center mb-4">
            <i class="bi bi-person-plus-fill fs-1" style="color:var(--vert-montagne)"></i>
            <h2 class="fw-bold mt-2" style="color:var(--vert-montagne)">Créer un compte</h2>
            <p class="text-muted">Rejoignez l'Hôtel Montagnard</p>
        </div>

        <form action="<?= base_url('auth/register') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-bold">Nom complet</label>
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-person" style="color:var(--vert-montagne)"></i>
                    </span>
                    <input type="text" name="nom" class="form-control <?= isset($errors['nom']) ? 'is-invalid' : '' ?>"
                           value="<?= esc($ancien['nom'] ?? '') ?>"
                           placeholder="Jean Dupont">
                    <?php if (isset($errors['nom'])): ?>
                        <div class="invalid-feedback"><?= $errors['nom'] ?></div>
                    <?php endif; ?>
                </div>
            </div>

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

            <div class="mb-3">
                <label class="form-label fw-bold">Mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-lock" style="color:var(--vert-montagne)"></i>
                    </span>
                    <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                           placeholder="Minimum 6 caractères">
                    <?php if (isset($errors['password'])): ?>
                        <div class="invalid-feedback"><?= $errors['password'] ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Confirmer le mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="bi bi-lock-fill" style="color:var(--vert-montagne)"></i>
                    </span>
                    <input type="password" name="confirm" class="form-control <?= isset($errors['confirm']) ? 'is-invalid' : '' ?>"
                           placeholder="Répétez le mot de passe">
                    <?php if (isset($errors['confirm'])): ?>
                        <div class="invalid-feedback"><?= $errors['confirm'] ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="btn-or w-100 py-3 fs-5">
                <i class="bi bi-person-check me-2"></i>Créer mon compte
            </button>
        </form>

        <p class="text-center mt-4 text-muted">
            Déjà un compte ?
            <a href="<?= base_url('auth/login') ?>" style="color:var(--vert-montagne)" class="fw-bold">
                Se connecter
            </a>
        </p>
    </div>
</section>

<?= view('templates/footer') ?>