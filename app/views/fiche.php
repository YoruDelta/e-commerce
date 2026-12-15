<?php
/**
 * @var array $produit
 */
?>
<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= htmlspecialchars($produit['nom']) ?></h2>
                    <span>Détails du produit</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="product">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="left-images">
                    <img src="<?= htmlspecialchars($produit['photo']) ?>"
                         alt="<?= htmlspecialchars($produit['nom']) ?>">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="right-content">
                    <h4><?= htmlspecialchars($produit['nom']) ?></h4>
                    <span class="price">$<?= number_format($produit['prix'], 2) ?></span>
                    <ul class="stars">
                        <?php for ($i = 0; $i < (int) $produit['note']; $i++) : ?>
                            <li><i class="fa fa-star"></i></li>
                        <?php endfor; ?>
                    </ul>
                    <span><?= htmlspecialchars($produit['description']) ?></span>

                    <div class="quantity-content">
                        <div class="left-content">
                            <h6>No. of Orders</h6>
                        </div>
                        <div class="right-content">
                            <div class="quantity buttons_added">
                                <input type="button" value="-" class="minus"><input type="number" step="1" min="1" name="quantity" value="1" title="Qty" class="input-text qty text" size="4"><input type="button" value="+" class="plus">
                            </div>
                        </div>
                    </div>

                    <div class="total">
                        <h4>Total: $<span id="total"><?= number_format($produit['prix'], 2) ?></span></h4>
                        <div class="main-border-button"><a href="#">Add To Cart</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var prix = <?= json_encode((float) $produit['prix']) ?>;
    var qte = document.querySelector('.qty');
    var total = document.getElementById('total');

    function maj() {
        var n = Math.max(1, parseInt(qte.value, 10) || 1);
        total.textContent = (prix * n).toFixed(2);
    }

    qte.addEventListener('input', maj);
    qte.addEventListener('change', maj);
    document.querySelectorAll('.plus, .minus').forEach(function (btn) {
        btn.addEventListener('click', function () { setTimeout(maj, 0); });
    });
});
</script>