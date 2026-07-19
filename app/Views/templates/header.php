<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titre ?? 'Hotel La Valeureuse Mere' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>

<!-- ===== NAVBAR PRINCIPALE ===== -->
<nav class="navbar navbar-expand-lg navbar-top sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="<?= base_url() ?>">
            <i class="bi bi-house-heart-fill me-2"></i>La Valeureuse Mère
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon" style="filter:invert(1)"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-center gap-1">

                <?php if (session()->get('connecte')): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i><?= session()->get('nom') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if (session()->get('role') === 'admin'): ?>
                                <li><a class="dropdown-item" href="<?= base_url('admin') ?>">
                                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                                </a></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="<?= base_url('mes-reservations') ?>">
                                <i class="bi bi-calendar-check me-2"></i>Mes réservations
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>">
                                <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                            </a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('auth/login') ?>">
                            <i class="bi bi-person me-1"></i>Connexion
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-item ms-2">
                    <a class="btn-reserver" href="<?= base_url('chambres') ?>">
                        <i class="bi bi-calendar-plus me-1"></i>Réserver
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ===== SOUS-NAVBAR (style Hilton) ===== -->
<nav class="navbar-secondary d-none d-lg-block">
    <div class="container">
        <ul class="nav justify-content-center">
            <li class="nav-item">
                <a class="nav-link <?= (current_url() == base_url()) ? 'active' : '' ?>"
                   href="<?= base_url() ?>">Accueil</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= str_contains(current_url(), 'chambres') ? 'active' : '' ?>"
                   href="<?= base_url('chambres') ?>">Chambres</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('#services') ?>">Services</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= base_url('#restaurant') ?>">Restaurant</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= str_contains(current_url(), 'galerie') ? 'active' : '' ?>"
   href="<?= base_url('galerie') ?>">Galerie</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= str_contains(current_url(), 'contact') ? 'active' : '' ?>"
                   href="<?= base_url('contact') ?>">Contact</a>
            </li>
        </ul>
    </div>
</nav>