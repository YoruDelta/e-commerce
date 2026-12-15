<?php
/**
 * @var array $categorie
 * @var array $produits
 */
?>
<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= htmlspecialchars($categorie['nom']) ?></h2>
                    <span>Nos produits de cette catégorie</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="products">
    <div class="container">
        <div class="row">
            <?php foreach ($produits as $p) : ?>
                <div class="col-lg-4">
                    <div class="item">
                    <div class="thumb">
                        <div class="hover-content">
                            <ul>
                                <li><a href="/produit/<?= (int) $p['id'] ?>"><i class="fa fa-eye"></i></a></li>
                                <li><a href="#"><i class="fa fa-star"></i></a></li>
                                <li><a href="#"><i class="fa fa-shopping-cart"></i></a></li>
                            </ul>
                        </div>
                        <a href="/produit/<?= (int) $p['id'] ?>">
                            <img src="/assets/images/<?= htmlspecialchars($p['photo']) ?>"
                                alt="<?= htmlspecialchars($p['nom']) ?>">
                        </a>
                    </div>
                        <div class="down-content">
                            <h4><?= htmlspecialchars($p['nom']) ?></h4>
                            <span>$<?= number_format($p['prix'], 2) ?></span>
                            <ul class="stars">
                                <?php for ($i = 0; $i < (int) $p['note']; $i++) : ?>
                                    <li><i class="fa fa-star"></i></li>
                                <?php endfor; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (empty($produits)) : ?>
                <div class="col-lg-12"><p>Aucun produit dans cette catégorie.</p></div>
            <?php endif; ?>
        </div>
    </div>
</section>