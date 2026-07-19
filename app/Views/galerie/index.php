<?= view('templates/header', ['titre' => $titre]) ?>

<!-- BANNIÈRE -->
<section class="banniere-page">
    <div class="banniere-overlay">
        <div class="banniere-contenu">
            <h1 class="text-white fw-bold" style="font-family:'Georgia',serif;">Notre Galerie</h1>
            <p class="text-white opacity-75">Découvrez l'hôtel en images</p>
        </div>
    </div>
</section>

<div class="container my-5">

    <!-- FILTRES -->
    <div class="d-flex gap-2 justify-content-center mb-5 flex-wrap">
        <button class="btn-filtre actif" onclick="filtrerGalerie('all', this)">
            Tout
        </button>
        <button class="btn-filtre" onclick="filtrerGalerie('chambre', this)">
            Chambres
        </button>
        <button class="btn-filtre" onclick="filtrerGalerie('restaurant', this)">
            Restaurant
        </button>
        <button class="btn-filtre" onclick="filtrerGalerie('piscine', this)">
            Piscine & Spa
        </button>
        <button class="btn-filtre" onclick="filtrerGalerie('exterieur', this)">
            Extérieur
        </button>
    </div>

    <!-- GRILLE PHOTOS -->
    <div class="galerie-grille" id="galerieGrille">

        <!-- Photos des chambres depuis la BD -->
        <?php foreach ($chambres as $c): ?>
        <div class="galerie-item" data-categorie="chambre">
            <img src="<?= base_url('assets/images/chambres/' . $c['image']) ?>"
                 onerror="this.src='https://placehold.co/600x400/2d6a4f/white?text=<?= esc($c['nom']) ?>'"
                 alt="<?= esc($c['nom']) ?>"
                 onclick="ouvrirLightbox(this.src, '<?= esc($c['nom']) ?>')">
            <div class="galerie-overlay">
                <span><?= esc($c['nom']) ?></span>
                <i class="bi bi-zoom-in"></i>
            </div>
        </div>
        <?php endforeach; ?>

        <!-- Photos statiques hotel -->
        <div class="galerie-item" data-categorie="exterieur">
            <img src="<?= base_url('assets/images/hero.jpg') ?>"
                 alt="Extérieur de l'hôtel"
                 onclick="ouvrirLightbox(this.src, 'Façade de l\'hôtel')">
            <div class="galerie-overlay">
                <span>Façade de l'hôtel</span>
                <i class="bi bi-zoom-in"></i>
            </div>
        </div>
        <div class="galerie-item" data-categorie="restaurant">
            <img src="<?= base_url('assets/images/hero.jpg') ?>"
                 alt="Restaurant"
                 onclick="ouvrirLightbox(this.src, 'Notre restaurant')">
            <div class="galerie-overlay">
                <span>Notre restaurant</span>
                <i class="bi bi-zoom-in"></i>
            </div>
        </div>
        <div class="galerie-item" data-categorie="piscine">
            <img src="<?= base_url('assets/images/hero.jpg') ?>"
                 alt="Piscine"
                 onclick="ouvrirLightbox(this.src, 'Piscine extérieure')">
            <div class="galerie-overlay">
                <span>Piscine extérieure</span>
                <i class="bi bi-zoom-in"></i>
            </div>
        </div>
    </div>
</div>

<!-- LIGHTBOX -->
<div class="lightbox" id="lightbox" onclick="fermerLightbox()">
    <button class="lightbox-close" onclick="fermerLightbox()">
        <i class="bi bi-x-lg"></i>
    </button>
    <img src="" id="lightboxImg" alt="">
    <p id="lightboxCaption" class="lightbox-caption"></p>
</div>

<script>
// Filtres
function filtrerGalerie(categorie, btn) {
    document.querySelectorAll('.btn-filtre').forEach(b => b.classList.remove('actif'));
    btn.classList.add('actif');
    document.querySelectorAll('.galerie-item').forEach(item => {
        if (categorie === 'all' || item.dataset.categorie === categorie) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Lightbox
function ouvrirLightbox(src, caption) {
    document.getElementById('lightboxImg').src = src;
    document.getElementById('lightboxCaption').textContent = caption;
    document.getElementById('lightbox').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function fermerLightbox() {
    document.getElementById('lightbox').classList.remove('active');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') fermerLightbox();
});
</script>

<?= view('templates/footer') ?>