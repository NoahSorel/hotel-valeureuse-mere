<!-- FOOTER -->
<footer class="footer-montagnard mt-5">
    <div class="container">
        <div class="row">
            <!-- À propos -->
            <div class="col-md-4 mb-4">
                <h5><i class="bi bi-house-heart-fill me-2"></i>Hôtel Montagnard</h5>
                <p style="color:rgba(255,255,255,0.7); font-size:0.9rem;">
                    Un havre de paix niché au cœur des montagnes. 
                    Profitez de nos chambres confortables et de notre 
                    vue imprenable sur les sommets.
                </p>
                <div class="d-flex gap-3 mt-3">
                    <a href="https://web.facebook.com/people/H%C3%B4tel-La-Valeureuse-M%C3%A8re-HLVM/61581707553824/" target="_blank">
                        <i class="bi bi-facebook fs-5"></i>
                    </a>
                    <a href="https://wa.me/237697251195" target="_blank">
                        <i class="bi bi-whatsapp fs-5"></i>
                    </a>
                    <a href="https://www.instagram.com/hotellavaleureusemere/" target="_blank">
                        <i class="bi bi-instagram fs-5"></i>
                    </a>
                </div>
            </div>

            <!-- Liens rapides -->
            <div class="col-md-2 mb-4">
                <h5>Navigation</h5>
                <a href="<?= base_url() ?>">Accueil</a>
                <a href="<?= base_url('chambres') ?>">Chambres</a>
                <a href="<?= base_url('reservations') ?>">Réservations</a>
                <a href="<?= base_url('contact') ?>">Contact</a>
            </div>

            <!-- Nos chambres -->
            <div class="col-md-2 mb-4">
                <h5>Nos chambres</h5>
                <a href="<?= base_url('chambres?type=simple') ?>">Chambres simples</a>
                <a href="<?= base_url('chambres?type=double') ?>">Chambres doubles</a>
                <a href="<?= base_url('chambres?type=suite') ?>">Suites</a>
            </div>

            <!-- Contact -->
            <div class="col-md-4 mb-4">
                <h5><i class="bi bi-house-heart-fill me-2"></i>La Valeureuse Mère</h5>
                <p style="color:rgba(255,255,255,0.7); font-size:0.9rem;">
                    <i class="bi bi-geo-alt me-2"></i>Yaoundé, Minkoameyos — Nkolbisson<br>
                    <i class="bi bi-telephone me-2"></i>+237 6 94 87 66 53<br>
                    <i class="bi bi-envelope me-2"></i>hotellavaleureusemere@gmail.com
                </p>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; <?= date('Y') ?> La Valeureuse Mère — Tous droits réservés
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
            <a href="tel:+237694876653" class="chat-option">
                <i class="bi bi-telephone-fill me-2"></i>Nous appeler
            </a>
            <a href="https://wa.me/237697251195" target="_blank" class="chat-option whatsapp">
                <i class="bi bi-whatsapp me-2"></i>WhatsApp
            </a>
            <a href="mailto:hotellavaleureusemere@gmail.com" class="chat-option">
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
document.addEventListener('click', function(e) {
    const popup = document.getElementById('chatPopup');
    const bubble = document.getElementById('chatBubble');
    if (!popup.contains(e.target) && !bubble.contains(e.target)) {
        popup.classList.remove('active');
        bubble.classList.remove('active');
    }
});
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- CHAT SCRIPT — doit être après Bootstrap -->
<script>
function toggleChat() {
    const popup = document.getElementById('chatPopup');
    const bubble = document.getElementById('chatBubble');
    popup.classList.toggle('active');
    bubble.classList.toggle('active');
}
document.addEventListener('click', function(e) {
    const popup = document.getElementById('chatPopup');
    const bubble = document.getElementById('chatBubble');
    if (!popup.contains(e.target) && !bubble.contains(e.target)) {
        popup.classList.remove('active');
        bubble.classList.remove('active');
    }
});
</script>
</body>
</html>
