<?= view('templates/header', ['titre' => 'Accueil — Hotel La Valeureuse Mere']) ?>

<!-- ===== SLIDER HERO (style Hilton) ===== -->
<div id="heroSlider" class="carousel slide hero-slider" data-bs-ride="carousel">

    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="2"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="<?= base_url('assets/images/hero.jpg') ?>" alt="Hotel La Valeureuse Mere">
            <div class="carousel-caption">
                <h1>Bienvenue à<br>La Valeureuse Mère</h1>
                <p>Un séjour d'exception au cœur de la nature</p>
                <a href="<?= base_url('chambres') ?>" class="btn-or me-3">Nos chambres</a>
                <a href="<?= base_url('contact') ?>" class="btn-outline-vert" 
                   style="border-color:white; color:white">Nous contacter</a>
            </div>
        </div>
        <div class="carousel-item">
            <img src="<?= base_url('assets/images/restaurant.jpg') ?>" alt="Restaurant">
            <div class="carousel-caption">
                <h1>Des chambres<br>d'exception</h1>
                <p>Confort et élégance pour un séjour inoubliable</p>
                <a href="<?= base_url('chambres') ?>" class="btn-or">Réserver maintenant</a>
            </div>
        </div>
        <div class="carousel-item">
            <img src="<?= base_url('assets/images/spa.jpg') ?>" alt="Spa">
            <div class="carousel-caption">
                <h1>Une expérience<br>unique</h1>
                <p>Spa, restaurant, activités — tout pour votre bien-être</p>
                <a href="<?= base_url('#services') ?>" class="btn-or">Découvrir</a>
            </div>
        </div>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- ===== BANDE INFOS (style Hilton) ===== -->
<div class="bande-infos">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-center">
            <div class="info-item">
                <i class="bi bi-telephone-fill"></i>
                <div>
                    <span class="info-label">Téléphone</span>
                    <span class="info-valeur">+237 6 94 87 66 53</span>
                </div>
            </div>
            <div class="info-item">
                <i class="bi bi-envelope-fill"></i>
                <div>
                    <span class="info-label">Email</span>
                    <span class="info-valeur">hotellavaleureusemere@gmail.com</span>
                </div>
            </div>
            <div class="info-item">
                <i class="bi bi-box-arrow-in-right"></i>
                <div>
                    <span class="info-label">Check-in</span>
                    <span class="info-valeur">14h00</span>
                </div>
            </div>
            <div class="info-item">
                <i class="bi bi-box-arrow-right"></i>
                <div>
                    <span class="info-label">Check-out</span>
                    <span class="info-valeur">12h00</span>
                </div>
            </div>
            <div class="info-item">
                <i class="bi bi-geo-alt-fill"></i>
                <div>
                    <span class="info-label">Adresse</span>
                    <span class="info-valeur">Yaoundé, Minkoameyos — Nkolbisson</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== RECHERCHE RAPIDE ===== -->
<div class="container my-5">
    <div class="recherche-rapide shadow">
        <form action="<?= base_url('chambres') ?>" method="get">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">
                        <i class="bi bi-calendar-event me-1"></i>Arrivée
                    </label>
                    <input type="date" name="arrivee" class="form-control"
                           min="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">
                        <i class="bi bi-calendar-event me-1"></i>Départ
                    </label>
                    <input type="date" name="depart" class="form-control"
                           min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">
                        <i class="bi bi-people me-1"></i>Personnes
                    </label>
                    <select name="personnes" class="form-select">
                        <option value="1">1 personne</option>
                        <option value="2" selected>2 personnes</option>
                        <option value="3">3 personnes</option>
                        <option value="4">4 personnes</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn-vert w-100 py-2">
                        <i class="bi bi-search me-2"></i>Rechercher
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ===== À PROPOS ===== -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="<?= base_url('assets/images/histoire.jpg') ?>"
                     class="img-fluid shadow"
                     style="height:400px; width:100%; object-fit:cover;"
                     alt="Hotel La Valeureuse Mere">
            </div>
            <div class="col-lg-6">
                <p class="text-uppercase" style="color:var(--or); letter-spacing:2px; font-size:0.85rem; font-weight:700;">
                    Notre histoire
                </p>
                <h2 style="color:var(--vert-montagne); font-family:'Georgia',serif; font-size:2.2rem;">
                    Un hôtel avec une âme
                </h2>
                <div style="width:50px; height:2px; background:var(--or); margin:1rem 0 1.5rem;"></div>
                <p class="text-muted" style="line-height:1.9;">
                    Niché dans un cadre naturel exceptionnel, l'Hôtel La Valeureuse Mère vous accueille 
                    dans une atmosphère chaleureuse et élégante. Chaque détail a été pensé pour vous 
                    offrir une expérience hors du commun.
                </p>
                <p class="text-muted" style="line-height:1.9;">
                    Nos chambres allient confort moderne et charme authentique, pour des séjours 
                    d'affaires ou de loisirs inoubliables.
                </p>
                <a href="<?= base_url('chambres') ?>" class="btn-vert mt-2">
                    Découvrir nos chambres
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ===== SERVICES (style Hilton amenities) ===== -->
<section class="py-5 bg-white" id="services">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4 mb-lg-0">
                <h2 style="font-family:'Georgia',serif; font-size:2rem; color:var(--gris-texte); font-weight:700;">
                    Nos équipements
                </h2>
                <div style="width:40px; height:2px; background:var(--or); margin:1rem 0 1.5rem;"></div>
                <a href="#" class="btn-outline-vert text-decoration-none">
                    Tout voir
                </a>
            </div>
            <div class="col-lg-9">
                <div class="row g-0 amenities-grille">
                    <div class="col-4 amenity-item">
                        <i class="bi bi-wifi"></i>
                        <span>WiFi Gratuit</span>
                    </div>
                    <div class="col-4 amenity-item">
                        <i class="bi bi-cup-hot"></i>
                        <span>Restaurant</span>
                    </div>
                    <div class="col-4 amenity-item">
                        <i class="bi bi-water"></i>
                        <span>Piscine extérieure</span>
                    </div>
                    <div class="col-4 amenity-item">
                        <i class="bi bi-p-square"></i>
                        <span>Parking Gratuit</span>
                    </div>
                    <div class="col-4 amenity-item">
                        <i class="bi bi-bus-front"></i>
                        <span>Navette aéroport</span>
                    </div>
                    <div class="col-4 amenity-item">
                        <i class="bi bi-heart-pulse"></i>
                        <span>Fitness Center</span>
                    </div>
                    <div class="col-4 amenity-item">
                        <i class="bi bi-briefcase"></i>
                        <span>Business Center</span>
                    </div>
                    <div class="col-4 amenity-item">
                        <i class="bi bi-person-badge"></i>
                        <span>Conciergerie</span>
                    </div>
                    <div class="col-4 amenity-item">
                        <i class="bi bi-trophy"></i>
                        <span>Tennis</span>
                    </div>
                    <div class="col-4 amenity-item">
                        <i class="bi bi-sofa"></i>
                        <span>Salon Exécutif</span>
                    </div>
                    <div class="col-4 amenity-item">
                        <i class="bi bi-people"></i>
                        <span>Salles de réunion</span>
                    </div>
                    <div class="col-4 amenity-item">
                        <i class="bi bi-bell"></i>
                        <span>Room Service</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== CHAMBRES EN VEDETTE ===== -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="section-title">
            <h2>Nos Chambres</h2>
            <p>Choisissez parmi nos hébergements soigneusement aménagés</p>
            <div class="divider"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($chambres as $chambre): ?>
            <div class="col-md-6 col-lg-3">
                <div class="card-chambre card h-100">
                    <img src="<?= base_url('assets/images/chambres/' . $chambre['image']) ?>"
                         class="card-img-top"
                         onerror="this.src='https://placehold.co/400x250/2d6a4f/white?text=Chambre'"
                         alt="<?= esc($chambre['nom']) ?>">
                    <div class="card-body d-flex flex-column p-4">
                        <span class="badge-type mb-2"><?= ucfirst($chambre['type']) ?></span>
                        <h5 class="fw-bold"><?= esc($chambre['nom']) ?></h5>
                        <p class="text-muted small flex-grow-1">
                            <?= mb_strimwidth(esc($chambre['description']), 0, 80, '...') ?>
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="prix-chambre">
                                <?= number_format($chambre['prix'], 0, ',', ' ') ?> FCFA
                                <small class="text-muted fs-6">/nuit</small>
                            </span>
                            <a href="<?= base_url('chambres/' . $chambre['id']) ?>"
                               class="btn-vert py-1 px-3 text-decoration-none">
                                Voir
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5">
            <a href="<?= base_url('chambres') ?>" class="btn-or px-5 py-2 text-decoration-none">
                Toutes nos chambres <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- ===== RESTAURANT (style Hilton dining) ===== -->
<section id="restaurant">
    <div class="section-image-texte">
        <div class="image-side">
            <img src="<?= base_url('assets/images/restaurant.jpg') ?>" alt="Restaurant">
        </div>
        <div class="texte-side">
            <p class="text-uppercase" style="color:var(--or); letter-spacing:2px; font-size:0.8rem; font-weight:700;">
                Gastronomie
            </p>
            <h3>Notre Restaurant</h3>
            <div style="width:40px; height:2px; background:var(--or); margin:1rem 0 1.5rem;"></div>
            <p>
                Savourez une cuisine locale et internationale préparée par nos chefs. 
                Des produits frais, des saveurs authentiques, dans un cadre chaleureux 
                et élégant.
            </p>
            <p>Menu enfants disponible — Réservation conseillée</p>
            <a href="<?= base_url('contact') ?>" class="btn-vert text-decoration-none">
                Réserver une table
            </a>
        </div>
    </div>
</section>

<!-- ===== SPA (section inverse) ===== -->
<section>
    <div class="section-image-texte inverse">
        <div class="image-side">
            <img src="<?= base_url('assets/images/spa.jpg') ?>" alt="Spa">
        </div>
        <div class="texte-side">
            <p class="text-uppercase" style="color:var(--or); letter-spacing:2px; font-size:0.8rem; font-weight:700;">
                Bien-être
            </p>
            <h3>Espace Détente</h3>
            <div style="width:40px; height:2px; background:var(--or); margin:1rem 0 1.5rem;"></div>
            <p>
                Offrez-vous un moment de pur bien-être dans notre espace détente. 
                Massages, soins du corps et de visage réalisés par des thérapeutes qualifiés.
            </p>
            <p>Ouvert de 8h à 20h — Sur réservation</p>
            <a href="<?= base_url('contact') ?>" class="btn-vert text-decoration-none">
                Prendre rendez-vous
            </a>
        </div>
    </div>
</section>

<!-- ===== AVIS CLIENTS ===== -->
<section class="py-5" style="background:var(--beige)">
    <div class="container">
        <div class="section-title">
            <h2>Ce que disent nos clients</h2>
            <div class="divider"></div>
        </div>
        <div class="row g-4">
            <?php if (!empty($avis)): ?>
                <?php foreach ($avis as $a): ?>
                <div class="col-md-4">
                    <div class="avis-card h-100">
                        <div class="mb-2">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star<?= $i <= $a['note'] ? '-fill text-warning' : ' text-muted' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="fst-italic text-muted">"<?= esc($a['commentaire']) ?>"</p>
                        <p class="fw-bold mb-0">— <?= esc($a['nom']) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-md-4">
                    <div class="avis-card">
                        <div class="mb-2">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star-fill text-warning"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="fst-italic text-muted">"Super hôtel situé à nkolbisson!! Chambre, environnement paisible et très bon accueil. Idéal pour se reposer en toute sérénité. Et une restauration. je vous recommande vivement !!"</p>
                        <p class="fw-bold mb-0">Henriette Mbiefeu.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="avis-card">
                        <div class="mb-2">
                            <?php for ($i = 1; $i <= 4; $i++): ?>
                                <i class="bi bi-star-fill text-warning"></i>
                            <?php endfor; ?>
                            <i class="bi bi-star text-muted"></i>
                        </div>
                        <p class="fst-italic text-muted">Hôtel propre et bien entretenu, avec un accueil chaleureux. L’environnement est calme et parfait pour un séjour en toute tranquillité. Je recommande à 100%⭐️</p>
                        <p class="fw-bold mb-0">Kendra Yamdjeu.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="avis-card">
                        <div class="mb-2">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star-fill text-warning"></i>
                            <?php endfor; ?>
                        </div>
                        <p class="fst-italic text-muted">"Bienvenue à l'Hôtel La valeureuse mère à Nkolbisson. Nous vous accueillons dans un cadre calme, propre et sécurisé pour tous vos séjours à Yaoundé. Service de qualité et personnel à votre écoute. N'hésitez pas à nous rendre visite !"</p>
                        <p class="fw-bold mb-0">Jordan Mbiefeu.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ===== BOUTON CHAT FLOTTANT ===== -->
<div class="chat-bubble" id="chatBubble" onclick="toggleChat()">
    <i class="bi bi-chat-dots-fill"></i>
</div>

<!-- POPUP CONTACT -->
<div class="chat-popup" id="chatPopup">
    <div class="chat-header">
        <div class="d-flex align-items-center gap-2">
            <div class="chat-avatar">
                <i class="bi bi-house-heart-fill"></i>
            </div>
            <div>
                <strong style="font-size:0.9rem;">La Valeureuse Mère</strong>
                <p class="mb-0" style="font-size:0.75rem; opacity:0.85;">
                    <span class="chat-online-dot"></span> Disponible 24h/24
                </p>
            </div>
        </div>
        <button onclick="toggleChat()" class="chat-close">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    <div class="chat-body">
        <p class="chat-message-bot">
            👋 Bonjour ! Comment pouvons-nous vous aider aujourd'hui ?
        </p>
        <div class="chat-options">
            <a href="tel:+237655259886" class="chat-option">
                <i class="bi bi-telephone-fill me-2"></i>Nous appeler
            </a>
            <a href="https://wa.me/237655259886" target="_blank" class="chat-option whatsapp">
                <i class="bi bi-whatsapp me-2"></i>WhatsApp
            </a>
            <a href="mailto:contact@lavaleureusemere.cm" class="chat-option">
                <i class="bi bi-envelope-fill me-2"></i>Envoyer un email
            </a>
            <a href="<?= base_url('contact') ?>" class="chat-option">
                <i class="bi bi-chat-left-text-fill me-2"></i>Formulaire de contact
            </a>
            <a href="<?= base_url('chambres') ?>" class="chat-option">
                <i class="bi bi-calendar-plus-fill me-2"></i>Réserver une chambre
            </a>
        </div>
    </div>
</div>

<script>
function toggleChat() {
    const popup = document.getElementById('chatPopup');
    const bubble = document.getElementById('chatBubble');
    popup.classList.toggle('active');
    bubble.classList.toggle('active');
}
// Fermer en cliquant dehors
document.addEventListener('click', function(e) {
    const popup = document.getElementById('chatPopup');
    const bubble = document.getElementById('chatBubble');
    if (!popup.contains(e.target) && !bubble.contains(e.target)) {
        popup.classList.remove('active');
        bubble.classList.remove('active');
    }
});
</script>

<?= view('templates/footer') ?>