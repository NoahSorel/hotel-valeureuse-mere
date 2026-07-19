<?= view('templates/header', ['titre' => $titre]) ?>

<div class="container my-5">
    <a href="<?= base_url('chambres/' . $chambre['id']) ?>" 
       class="text-decoration-none text-muted mb-4 d-inline-block">
        <i class="bi bi-arrow-left me-1"></i>Retour à la chambre
    </a>

    <div class="row g-5">

        <!-- RÉCAPITULATIF CHAMBRE -->
        <div class="col-lg-5">
            <div class="recap-chambre rounded-4 overflow-hidden shadow-sm">
                <img src="<?= base_url('assets/images/chambres/' . $chambre['image']) ?>"
                     class="w-100" style="height:220px; object-fit:cover;"
                     onerror="this.src='https://placehold.co/500x220/2d6a4f/white?text=Chambre'"
                     alt="<?= esc($chambre['nom']) ?>">
                <div class="p-4 bg-white">
                    <span class="badge-type"><?= ucfirst($chambre['type']) ?></span>
                    <h4 class="fw-bold mt-2"><?= esc($chambre['nom']) ?></h4>
                    <p class="text-muted small"><?= esc($chambre['description']) ?></p>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Prix par nuit</span>
                        <span class="prix-chambre"><?= number_format($chambre['prix'], 0) ?> €</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span class="text-muted">Capacité max</span>
                        <span class="fw-bold">
                            <i class="bi bi-people me-1"></i><?= $chambre['capacite'] ?> pers.
                        </span>
                    </div>
                </div>
            </div>

            <!-- TOTAL DYNAMIQUE -->
            <div class="total-box mt-3 p-4 rounded-4 bg-white shadow-sm" id="totalBox" style="display:none">
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Nombre de nuits</span>
                    <span class="fw-bold" id="nbNuits">—</span>
                </div>
                <div class="d-flex justify-content-between mt-2">
                    <span class="text-muted">Prix/nuit</span>
                    <<span class="prix-chambre"><?= number_format($chambre['prix'], 0, ',', ' ') ?> FCFA</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span class="fw-bold fs-5">Total</span>
                    <span class="prix-chambre fs-4" id="totalPrix">—</span>
                </div>
            </div>
        </div>

        <!-- FORMULAIRE -->
        <div class="col-lg-7">
            <h2 class="fw-bold mb-4" style="color:var(--vert-montagne)">
                <i class="bi bi-calendar-plus me-2"></i>Votre réservation
            </h2>

            <!-- ERREURS -->
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger rounded-3">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?php foreach ($errors as $e): ?>
                        <div><?= $e ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('reservations/creer') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="chambre_id" value="<?= $chambre['id'] ?>">

                <!-- INFOS CLIENT (si non connecté) -->
                <?php if (!session()->get('connecte')): ?>
                <div class="bg-light rounded-3 p-4 mb-4">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-person me-2"></i>Vos informations
                    </h6>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nom complet *</label>
                        <input type="text" name="nom_client"
                               class="form-control <?= isset($errors['nom_client']) ? 'is-invalid' : '' ?>"
                               value="<?= esc($ancien['nom_client'] ?? '') ?>"
                               placeholder="Jean Dupont">
                        <?php if (isset($errors['nom_client'])): ?>
                            <div class="invalid-feedback"><?= $errors['nom_client'] ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email *</label>
                        <input type="email" name="email_client"
                               class="form-control <?= isset($errors['email_client']) ? 'is-invalid' : '' ?>"
                               value="<?= esc($ancien['email_client'] ?? '') ?>"
                               placeholder="votre@email.com">
                        <?php if (isset($errors['email_client'])): ?>
                            <div class="invalid-feedback"><?= $errors['email_client'] ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold">Téléphone *</label>
                        <input type="tel" name="telephone"
                               class="form-control <?= isset($errors['telephone']) ? 'is-invalid' : '' ?>"
                               value="<?= esc($ancien['telephone'] ?? '') ?>"
                               placeholder="+237 6XX XXX XXX">
                        <?php if (isset($errors['telephone'])): ?>
                            <div class="invalid-feedback"><?= $errors['telephone'] ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php else: ?>
                <div class="alert alert-success rounded-3 mb-4">
                    <i class="bi bi-person-check me-2"></i>
                    Connecté en tant que <strong><?= session()->get('nom') ?></strong>
                    (<?= session()->get('email') ?>)
                </div>
                <!-- Téléphone optionnel si connecté -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Téléphone (optionnel)</label>
                    <input type="tel" name="telephone" class="form-control"
                           value="<?= esc($ancien['telephone'] ?? '') ?>"
                           placeholder="+237 6XX XXX XXX">
                </div>
                <?php endif; ?>

                <!-- DATES -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            <i class="bi bi-calendar-event me-1"></i>Date d'arrivée *
                        </label>
                        <input type="date" name="date_arrivee" id="dateArrivee"
                               class="form-control"
                               min="<?= date('Y-m-d') ?>"
                               value="<?= esc($ancien['date_arrivee'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">
                            <i class="bi bi-calendar-event me-1"></i>Date de départ *
                        </label>
                        <input type="date" name="date_depart" id="dateDepart"
                               class="form-control"
                               min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                               value="<?= esc($ancien['date_depart'] ?? '') ?>">
                    </div>
                </div>

                <!-- NB PERSONNES -->
                <div class="mb-4">
                    <label class="form-label fw-bold">
                        <i class="bi bi-people me-1"></i>Nombre de personnes *
                    </label>
                    <select name="nb_personnes" class="form-select">
                        <?php for ($i = 1; $i <= $chambre['capacite']; $i++): ?>
                            <option value="<?= $i ?>" 
                                <?= (($ancien['nb_personnes'] ?? 1) == $i) ? 'selected' : '' ?>>
                                <?= $i ?> personne<?= $i > 1 ? 's' : '' ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <button type="submit" class="btn-or w-100 py-3 fs-5">
                    <i class="bi bi-check-circle me-2"></i>Confirmer la réservation
                </button>

                <p class="text-center text-muted small mt-3">
                    <i class="bi bi-shield-check me-1 text-success"></i>
                    Annulation gratuite jusqu'à 48h avant l'arrivée
                </p>
            </form>
        </div>
    </div>
</div>

<!-- CALCUL DYNAMIQUE DU TOTAL -->
<script>
const prixNuit = <?= $chambre['prix'] ?>;

function calculerTotal() {
    const arrivee = new Date(document.getElementById('dateArrivee').value);
    const depart  = new Date(document.getElementById('dateDepart').value);

    if (arrivee && depart && depart > arrivee) {
        const nuits = (depart - arrivee) / (1000 * 60 * 60 * 24);
        const total = nuits * prixNuit;
        document.getElementById('nbNuits').textContent  = nuits + ' nuit(s)';
        document.getElementById('totalPrix').textContent = total.toLocaleString('fr-FR') + ' FCFA';
        document.getElementById('totalBox').style.display = 'block';
    } else {
        document.getElementById('totalBox').style.display = 'none';
    }
}

document.getElementById('dateArrivee').addEventListener('change', calculerTotal);
document.getElementById('dateDepart').addEventListener('change', calculerTotal);
</script>

<?= view('templates/footer') ?>