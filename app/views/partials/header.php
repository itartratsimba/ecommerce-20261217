<div class="announcement-bar">
    Livraison offerte dès 100 $ · Nouvelle collection de printemps
</div>

<header class="site-header">
    <a href="/" class="site-logo">Hexashop</a>
    <nav class="primary-navigation">
        <a href="/" class="navigation-link">Accueil</a>
        <?php foreach ($categories as $categorie): ?>
            <a href="/#categorie-<?= (int) $categorie['id'] ?>" class="navigation-link">
                <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
            </a>
        <?php endforeach; ?>
        <a href="/produits" class="navigation-link">Produits</a>
        <a href="/#contact" class="navigation-link">Contact</a>
    </nav>
    <a href="#"
   style="border:1.5px solid #1F1B16;
          border-radius:999px;
          padding:11px 22px;
          font-size:14px;
          font-weight:700">
    Panier (0)
</a>
</header>
