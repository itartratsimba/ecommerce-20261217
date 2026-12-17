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

                <a href="/produit/1" class="product-card"><img
                        src="/assets/images/men-01.jpg" alt="Classic Spring"
                        class="product-image"><span
                        class="product-card-summary"><span
                            class="product-card-name">Classic Spring</span><span
                            class="product-price">$120.00</span></span></a>
                <a href="/produit/1" class="product-card-offset"><img
                        src="/assets/images/men-02.jpg" alt="Air Force 1 X"
                        class="product-image"><span
                        class="product-card-summary"><span
                            class="product-card-name">Air Force 1 X</span><span
                            class="product-price">$90.00</span></span></a>
                <a href="/produit/1" class="product-card"><img
                        src="/assets/images/men-03.jpg" alt="Love Nana '20"
                        class="product-image"><span
                        class="product-card-summary"><span
                            class="product-card-name">Love Nana ‘20</span><span
                            class="product-price">$150.00</span></span></a>

                <a href="/produit/1" class="product-card"><img
                        src="/assets/images/women-01.jpg" alt="New Green Jacket"
                        class="product-image"><span
                        class="product-card-summary"><span
                            class="product-card-name">New Green Jacket</span><span
                            class="product-price">$75.00</span></span></a>
                <a href="/produit/1" class="product-card-offset"><img
                        src="/assets/images/women-02.jpg" alt="Classic Dress"
                        class="product-image"><span
                        class="product-card-summary"><span
                            class="product-card-name">Classic Dress</span><span
                            class="product-price">$45.00</span></span></a>
                <a href="/produit/1" class="product-card"><img
                        src="/assets/images/women-03.jpg" alt="Spring Collection"
                        class="product-image"><span
                        class="product-card-summary"><span
                            class="product-card-name">Spring Collection</span><span
                            class="product-price">$130.00</span></span></a>

                <a href="/produit/1" class="product-card"><img
                        src="/assets/images/kid-01.jpg" alt="School Collection"
                        class="product-image"><span
                        class="product-card-summary"><span
                            class="product-card-name">School Collection</span><span
                            class="product-price">$80.00</span></span></a>
                <a href="/produit/1" class="product-card-offset"><img
                        src="/assets/images/kid-02.jpg" alt="Summer Cap"
                        class="product-image"><span
                        class="product-card-summary"><span
                            class="product-card-name">Summer Cap</span><span
                            class="product-price">$12.00</span></span></a>
                <a href="/produit/1" class="product-card"><img
                        src="/assets/images/kid-03.jpg" alt="Classic Kid"
                        class="product-image"><span
                        class="product-card-summary"><span
                            class="product-card-name">Classic Kid</span><span
                            class="product-price">$30.00</span></span></a>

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