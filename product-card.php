<?php
// One product card: app logo and name. Opens the product's details page;
// apps that are on Google Play get a small tag (the Play button is on the details page).
// Expects $file (page file name) and $p (product data).
$cardOnPlay = false;
foreach ($p['links'] as $l) {
    if (strpos($l[1], 'play.google.com') !== false) { $cardOnPlay = true; break; }
}
?>
<div class="col-6 col-md-4 product-col mb-4 wow fadeInUp">
    <a href="<?= $file ?>" class="product-card" title="<?= seo_e($p['name']) ?>">
        <span class="product-logo"><img src="<?= $p['image'] ?>" alt="<?= seo_e($p['name']) ?> app logo" width="120" height="120" loading="lazy"></span>
        <h3 class="title"><?= seo_e($p['name']) ?></h3>
        <?php if ($cardOnPlay) { ?>
        <span class="product-play-tag"><i class="fab fa-google-play"></i> On Google Play</span>
        <?php } ?>
        <span class="product-action">View more <i class="fa fa-long-arrow-alt-right"></i></span>
    </a>
</div>
