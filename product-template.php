<?php
// Shared layout for every product page. Each product page file just includes this;
// the product is picked by the page's file name (see products-data.php).
include 'header.php';
$p = $PRODUCTS[basename($_SERVER['PHP_SELF'])];
?>
<section class="page-title" style="background-image: url(assets/images/background/page-title.jpg);">
    <div class="auto-container">
        <div class="title-outer">
            <h1 class="title"><?= seo_e($p['name']) ?></h1>
            <ul class="page-breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><?= seo_e($p['name']) ?></li>
            </ul>
        </div>
    </div>
</section>

<section class="product-detail">
    <div class="auto-container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-5 col-md-12 text-center wow fadeInLeft">
                <div class="product-hero-logo"><img src="<?= $p['image'] ?>" alt="<?= seo_e($p['name']) ?> app logo" width="400" height="400"></div>
            </div>
            <div class="col-lg-7 col-md-12 wow fadeInRight">
                <div class="sec-title mb-3">
                    <span class="sub-title"><?= seo_e($p['category']) ?></span>
                    <h2><?= seo_e($p['heading']) ?></h2>
                </div>
                <?php if (!empty($p['name_ta'])) { ?><div class="name-ta" lang="ta"><?= seo_e($p['name_ta']) ?></div><?php } ?>
                <?php if (!empty($p['store_name'])) { ?><p class="mb-2"><strong>On Google Play as: <?= seo_e($p['store_name']) ?></strong></p><?php } ?>
                <p class="about"><?= seo_e($p['about']) ?></p>
                <ul class="product-platforms">
                    <?php foreach ($p['platforms'] as $pl) { ?><li><?= seo_e($pl) ?></li><?php } ?>
                </ul>
                <div class="product-links">
                    <?php foreach ($p['links'] as $l) { ?>
                        <a href="<?= seo_e($l[1]) ?>" class="theme-btn btn-style-one" target="_blank" rel="noopener"><span class="btn-title"><i class="<?= $l[2] ?>"></i><?= seo_e($l[0]) ?></span></a>
                    <?php } ?>
                    <a href="contact-us.php" class="theme-btn btn-style-one"><span class="btn-title">Contact Us</span></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="product-features">
    <div class="auto-container">
        <div class="sec-title text-center">
            <span class="sub-title"><?= seo_e($p['tagline']) ?></span>
            <h2>Features of <?= seo_e($p['name']) ?></h2>
        </div>
        <div class="row gy-4">
            <?php foreach ($p['features'] as $f) { ?>
            <div class="col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
                <div class="product-feature">
                    <h3 class="title"><?= seo_e($f[0]) ?></h3>
                    <div class="text"><?= seo_e($f[1]) ?></div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php if (!empty($p['banner'])) { ?>
<section class="product-banner">
    <div class="auto-container">
        <img src="<?= $p['banner'] ?>" alt="<?= seo_e($p['heading']) ?>" width="1024" height="500" loading="lazy">
    </div>
</section>
<?php } ?>

<section class="products-section bg-light">
    <div class="auto-container">
        <div class="sec-title text-center">
            <h2>More Apps by Macvel</h2>
        </div>
        <div class="row justify-content-center">
            <?php $current = basename($_SERVER['PHP_SELF']);
            foreach ($PRODUCTS as $file => $p) { if ($file === $current) continue; include 'product-card.php'; } ?>
        </div>
    </div>
</section>
<?php include 'footer.php' ?>
