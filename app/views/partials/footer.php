<footer id="contact" class="site-footer">
    <div class="footer-content">
        <div class="stack-compact">
            <span class="footer-logo">Hexashop</span>
            <p class="footer-address">16501 Collins Ave, Sunny Isles Beach, FL 33160, United States</p>
            <p class="footer-contact">hexashop@company.com<br>010-020-0340</p>
        </div>
        <div class="footer-column">
            <b class="footer-heading">Boutique</b>
            <?php foreach ($categories as $categorie): ?>
                <a href="/#categorie-<?= (int) $categorie['id'] ?>" class="footer-link">
                    <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="footer-column">
            <b class="footer-heading">Liens utiles</b>
            <a href="/" class="footer-link">Accueil</a>
            <a href="/produits" class="footer-link">Produits</a>
            <a href="/#contact" class="footer-link">Contact</a>
        </div>
        <div class="footer-column">
            <b class="footer-heading">Horaires</b>
            <span>Tous les jours<br>07:30 - 21:30</span>
            <span>North Miami Beach</span>
        </div>
    </div>
    <div class="footer-copyright">
        Copyright © 2022 HexaShop Co., Ltd. Tous droits réservés. Design d'origine : TemplateMo.
    </div>
</footer>
