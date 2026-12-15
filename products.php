<?php include 'header.php' ?>
<section class="page-title" style="background-image: url(assets/images/background/page-title.jpg);">
    <div class="auto-container">
        <div class="title-outer">
            <h1 class="title">Our Products</h1>
            <ul class="page-breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li>Products</li>
            </ul>
        </div>
    </div>
</section>

<section class="products-section">
    <div class="auto-container">
        <div class="sec-title text-center">
            <span class="sub-title">Built by Macvel</span>
            <h2>Apps We Have Built</h2>
            <div class="text">Apps designed and developed by Macvel Software Solutions, Sivakasi.</div>
        </div>
        <div class="row justify-content-center">
            <?php foreach ($PRODUCTS as $file => $p) { include 'product-card.php'; } ?>
        </div>
    </div>
</section>

<section class="call-to-action alternate" style="background-image: url(assets/images/background/1.jpg)">
    <div class="container">
        <div class="title-box wow fadeInUp">
            <h2 class="title">Want an App Like This?</h2>
            <h4 class="text-white">We build mobile apps, web apps and admin dashboards for your business.</h4>
            <a href="contact-us.php" class="theme-btn btn-style-one mt-4"><span class="btn-title">Talk to Us</span></a>
        </div>
    </div>
</section>
<?php include 'footer.php' ?>
