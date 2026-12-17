<?php
ob_start();
?>
<section class="products-intro">
            <div class="breadcrumb"><a
                    href="/">Accueil</a> &nbsp;/&nbsp; <span
                    class="breadcrumb-current">Produits</span></div>
            <div class="products-heading">
                <h1
                    class="page-title">
                    Tous nos <em class="accent-text">produits.</em></h1>
                <p class="products-description">Découvrez l'ensemble de nos pièces pour
                    femmes, hommes et enfants.</p>
            </div>
            <div
                class="category-filter">
                <a href="#"
                    class="filter-link-active">Tout</a><a
                    href="#" class="filter-link">Femmes</a><a href="#" class="filter-link">Hommes</a><a href="#"
                    class="filter-link">Enfants</a>
            </div>
        </section>

        <section class="products-section">
            <div class="product-grid">
                <?php foreach ($produits as $index => $produit): ?>
                    <a href="/produit/<?= (int) $produit['id'] ?>"
                        class="<?= $index % 2 === 1 ? 'product-card-offset' : 'product-card' ?>">
                        <img
                            src="/<?= htmlspecialchars($produit['photo'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>"
                            class="product-image">
                        <span class="product-card-summary">
                            <span class="product-card-name"><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="product-price">$<?= number_format((float) $produit['prix'], 2) ?></span>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
            <nav aria-label="Pagination"
                class="pagination">
                <a href="#"
                    class="pagination-link-active">1</a>
                <a href="#"
                    class="pagination-link">2</a>
                <a href="#"
                    class="pagination-link">3</a>
                <a href="#"
                    class="pagination-link">4</a>
                <a href="#" aria-label="Page suivante"
                    class="pagination-link">→</a>
            </nav>
        </section>
<?php
$content = ob_get_clean();
$title = 'HexaShop - Produits';
require __DIR__ . '/layout.php';