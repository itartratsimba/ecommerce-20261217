<?php
ob_start();
?>
<section class="product-detail-section">
      <div class="product-breadcrumb"><a
          href="/">Accueil</a> &nbsp;/&nbsp; <a href="/produits">Produits</a> &nbsp;/&nbsp; <span
          class="breadcrumb-current">Air Force 1 X</span></div>

      <div
        class="product-detail-layout">

        <div class="product-gallery">
          <img src="/assets/images/single-product-01.jpg" alt="Basket blanche à talon noir, vue de profil"
            class="product-gallery-main">
          <div class="product-gallery-thumbnails">
            <img src="/assets/images/single-product-02.jpg" alt="Basket portée avec un pantalon beige"
              class="product-gallery-thumbnail">
            <img src="/assets/images/men-02.jpg" alt="Homme en veste en jean et baskets blanches"
              class="product-gallery-thumbnail">
          </div>
        </div>

        <div class="product-info">
          <span
            class="eyebrow">Hommes</span>
          <h1
            class="product-title">
            Air Force <em>1 X</em></h1>
          <span class="product-detail-price">$90.00</span>
          <p class="product-description">Une basket basse blanche, un contrepoint noir
            au talon et à la semelle. Simple à porter, facile à associer.</p>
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
        <a href="/produit/1" class="product-card"><img
            src="/assets/images/men-01.jpg" alt="Classic Spring"
            class="product-image"><span
            class="product-summary"><span
              class="recommendation-name">Classic Spring</span><span
              class="product-price">$120.00</span></span></a>
        <a href="/produit/1" class="product-card"><img
            src="/assets/images/men-03.jpg" alt="Love Nana '20"
            class="product-image"><span
            class="product-summary"><span
              class="recommendation-name">Love Nana ‘20</span><span
              class="product-price">$150.00</span></span></a>
        <a href="/produit/1" class="product-card"><img
            src="/assets/images/women-01.jpg" alt="New Green Jacket"
            class="product-image"><span
            class="product-summary"><span
              class="recommendation-name">New Green Jacket</span><span
              class="product-price">$75.00</span></span></a>
      </div>
    </section>
<?php
$content = ob_get_clean();
$title = 'HexaShop - Fiche produit';
require __DIR__ . '/layout.php';