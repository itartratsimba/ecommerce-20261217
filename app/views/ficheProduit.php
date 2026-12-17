<?php
ob_start();
?>
<section class="product-detail-section">
      <div class="product-breadcrumb"><a
          href="/">Accueil</a> &nbsp;/&nbsp; <a href="/produits">Produits</a> &nbsp;/&nbsp; <span
          class="breadcrumb-current"><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></span></div>

      <div
        class="product-detail-layout">

        <div class="product-gallery">
          <img
            src="/<?= htmlspecialchars($produit['photo'], ENT_QUOTES, 'UTF-8') ?>"
            alt="<?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>"
            class="product-gallery-main">
        </div>

        <div class="product-info">
          <span
            class="eyebrow"><?= htmlspecialchars($categorie['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
          <h1
            class="product-title">
            <?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></h1>
          <span class="product-detail-price">$<?= number_format((float) $produit['prix'], 2) ?></span>
          <p class="product-description"><?= htmlspecialchars($produit['description'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      </div>
    </section>

    <section class="recommendations-section">
      <div
        class="recommendations-heading">
        <h2 class="recommendations-title">
          Vous aimerez <em class="accent-text">aussi.</em></h2>
        <a href="/produits"
          class="recommendations-link">Tous les produits</a>
      </div>
      <div class="recommendations-grid">
        <?php foreach ($recommandations as $recommandation): ?>
            <a href="/produit/<?= (int) $recommandation['id'] ?>" class="product-card">
                <img
                    src="/<?= htmlspecialchars($recommandation['photo'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($recommandation['nom'], ENT_QUOTES, 'UTF-8') ?>"
                    class="product-image">
                <span class="product-summary">
                    <span class="recommendation-name"><?= htmlspecialchars($recommandation['nom'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="product-price">$<?= number_format((float) $recommandation['prix'], 2) ?></span>
                </span>
            </a>
        <?php endforeach; ?>
      </div>
    </section>
<?php
$content = ob_get_clean();
$title = 'HexaShop - Fiche produit';
require __DIR__ . '/layout.php';