<?php
ob_start();
?>
<section
            class="hero-section">
            <div class="hero-content">
                <span
                    class="eyebrow">Boutique
                    en ligne · Mode femme, homme, enfant</span>
                <h1
                    class="hero-title">
                    Les détails font <em class="accent-text-regular">toute la différence.</em></h1>
                <p class="hero-description">Des pièces choisies une à une, des
                    coupes simples et des matières qui durent. Bienvenue chez Hexashop.</p>
                <div class="hero-actions">
                    <a href="/produits"
                        class="button-primary">Découvrir
                        la collection</a>
                    <a href="#nouveautes" class="text-link">Voir les
                        nouveautés</a>
                </div>
            </div>
            <div class="hero-gallery">
                <img src="/assets/images/left-banner-image.jpg" alt="Femme en robe bordeaux avec des sacs de shopping"
                    class="hero-image-main">
                <img src="/assets/images/baner-right-image-01.jpg" alt="Femme avec lunettes et sac"
                    class="hero-image-round">
                <img src="/assets/images/explore-image-01.jpg" alt="Sac matelassé et accessoires"
                    class="hero-image-detail">
                <div
                    class="hero-badge">
                    Nouvelle collection</div>
            </div>
        </section>

        <div class="category-ribbon">
            <div
                class="category-ribbon-inner">
                <?php foreach ($categories as $categorie): ?>
                    <span><?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?></span>
                <?php endforeach; ?>
            </div>
        </div>

        <section class="collections-section">
            <div
                class="section-heading">
                <h2
                    class="section-title">
                    Quatre façons<br>de s'habiller.</h2>
                <p class="section-description">Chaque univers a sa collection, ses coupes et ses
                    nouveautés de la saison.</p>
            </div>
            <div
                class="category-grid">
                <?php foreach ($categories as $index => $categorie): ?>
                    <a href="#categorie-<?= (int) $categorie['id'] ?>" class="<?= $index % 2 === 0 ? 'stack-compact' : 'category-card-offset' ?>">
                        <img
                            src="/assets/images/<?= htmlspecialchars($categorie['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>"
                            class="category-image">
                        <span class="category-meta">
                            <span class="category-name"><?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="category-index"><?= sprintf('%02d', $index + 1) ?></span>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="nouveautes" class="featured-section">
    <h2 class="featured-title">Les nouveautés</h2>

    <?php foreach ($categories as $index => $categorie): ?>
        <div id="categorie-<?= (int) $categorie['id'] ?>" class="<?= $index % 2 === 0 ? 'collection-grid' : 'collection-grid-bordered' ?>">
            <div class="stack-compact">
                <h3 class="collection-heading"><?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="collection-description"><?= htmlspecialchars($categorie['description'], ENT_QUOTES, 'UTF-8') ?></p>
                <a href="/produits" class="text-link-strong">Tout voir</a>
            </div>

            <?php foreach ($produits as $produit): ?>
                <?php if ((int) $produit['categorie_id'] !== (int) $categorie['id']) { continue; } ?>
                <a href="/produit/<?= (int) $produit['id'] ?>" class="product-card-compact">
                    <img
                        src="/<?= htmlspecialchars($produit['photo'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>"
                        class="product-image">
                    <span class="product-summary">
                        <span class="product-name"><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="product-price">$<?= number_format((float) $produit['prix'], 2) ?></span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</section>
<section class="editorial-section">
            <div
                class="editorial-card">
                <div class="editorial-content">
                    <span
                        class="editorial-eyebrow">Maroquinerie</span>
                    <h2
                        class="editorial-title">
                        Sacs en cuir, <em>nouvelle collection.</em></h2>
                    <p class="editorial-description">Plus de 304 produits, des modèles différents pour
                        chaque occasion, du quotidien à la soirée.</p>
                    <a href="#"
                        class="editorial-link">Découvrir</a>
                </div>
                <div class="editorial-images">
                    <img src="/assets/images/explore-image-01.jpg" alt="Sac matelassé noir et accessoires"
                        class="editorial-image">
                    <img src="/assets/images/explore-image-02.jpg" alt="Femme en combinaison bleue avec un sac"
                        class="editorial-image-offset">
                </div>
            </div>
        </section>

        <section
            class="newsletter-section">
            <h2
                class="newsletter-title">
                Abonnez-vous et recevez <em class="accent-text">30 % de réduction.</em></h2>
            <p class="newsletter-description">Une lettre de temps en temps : nouveautés, ventes privées
                et coulisses de la boutique.</p>
            <form class="newsletter-form">
                <label for="mail-a" class="visually-hidden">Adresse e-mail</label>
                <input id="mail-a" type="email" placeholder="votre@email.com"
                    class="email-input">
                <button type="button"
                    class="newsletter-submit">Je
                    m'abonne</button>
            </form>
        </section>
<?php
$content = ob_get_clean();
$title = 'HexaShop - Accueil';
require __DIR__ . '/layout.php';