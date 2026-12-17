<?php
ob_start();
?>
<section class="products-intro">
    <div class="breadcrumb"><a href="/">Accueil</a> &nbsp;/&nbsp; <span class="breadcrumb-current">Produits</span></div>
    <div class="products-heading">
        <h1 class="page-title">
            <?= htmlspecialchars(
                $categorie['nom'] ?? 'Tous nos produits',
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </h1>
        <p class="products-description">Découvrez l'ensemble de nos pièces pour
            femmes, hommes et enfants.</p>
    </div>
    <div class="category-filter">
        <a href="/produits" class="<?= empty($categorieActive)
            ? 'filter-link-active'
            : 'filter-link' ?>">Tout</a>

        <?php foreach ($categories as $cat): ?>
            <a href="/categorie/<?= (int) $cat['id'] ?>" class="<?= (int) ($categorieActive ?? 0) === (int) $cat['id']
                   ? 'filter-link-active'
                   : 'filter-link' ?>">
                <?= htmlspecialchars($cat['nom'], ENT_QUOTES, 'UTF-8') ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="products-section">
    <div class="product-grid">
        <?php if (empty($produits)): ?>
            <p>Aucun produit dans cette catégorie pour le moment.</p>
        <?php else: ?>
            <?php foreach ($produits as $index => $produit): ?>
                <a href="/produit/<?= (int) $produit['id'] ?>" class="<?= $index % 2 === 1
                       ? 'product-card-offset'
                       : 'product-card' ?>">
                    <img src="/<?= htmlspecialchars(
                        $produit['photo'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>" alt="<?= htmlspecialchars(
                         $produit['nom'],
                         ENT_QUOTES,
                         'UTF-8'
                     ) ?>" class="product-image">
                    <span class="product-card-summary">
                        <span class="product-card-name">
                            <?= htmlspecialchars(
                                $produit['nom'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </span>
                        <span class="product-price">
                            $<?= number_format((float) $produit['prix'], 2) ?>
                        </span>
                    </span>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <nav aria-label="Pagination" class="pagination">
        <a href="#" class="pagination-link-active">1</a>
        <a href="#" class="pagination-link">2</a>
        <a href="#" class="pagination-link">3</a>
        <a href="#" class="pagination-link">4</a>
        <a href="#" aria-label="Page suivante" class="pagination-link">→</a>
    </nav>
</section>
<?php
$content = ob_get_clean();
$title = isset($categorie)
    ? 'HexaShop - ' . $categorie['nom']
    : 'HexaShop - Produits';
    
require __DIR__ . '/layout.php';