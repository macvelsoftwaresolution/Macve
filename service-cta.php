<?php
// Call to action and links to the other services, shown at the end of every service page.
$ALL_SERVICES = [
    'software-development.php'    => 'Software Development',
    'enterprise-applications.php' => 'Enterprise Applications',
    'desktop-applications.php'    => 'Desktop Applications',
    'cloud-applications.php'      => 'Cloud Applications',
    'seo-digital-marketing.php'   => 'SEO & Digital Marketing',
    'website-maintanance.php'     => 'Website Maintenance',
];
$ctaCurrent = basename($_SERVER['PHP_SELF']);
$ctaName = $ALL_SERVICES[$ctaCurrent] ?? 'Your Project';
?>
<section class="call-to-action alternate" style="background-image: url(assets/images/background/1.jpg)">
    <div class="container">
        <div class="title-box wow fadeInUp">
            <h2 class="title">Need Help with <?= seo_e($ctaName) ?>?</h2>
            <p class="text-white">Tell us what you need. We will get back to you with the right solution.</p>
            <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
                <a href="contact-us.php" class="theme-btn btn-style-one hvr-light"><span class="btn-title">Contact Us</span></a>
                <a href="tel:9443583356" class="theme-btn btn-style-one btn-outline-white"><span class="btn-title"><i class="fa fa-phone me-2"></i>94435 83356</span></a>
            </div>
        </div>
    </div>
</section>

<section class="other-services">
    <div class="auto-container">
        <h2 class="title">Other Services</h2>
        <ul class="other-services-list">
            <?php foreach ($ALL_SERVICES as $file => $name) { if ($file === $ctaCurrent) continue; ?>
            <li><a href="<?= $file ?>"><?= seo_e($name) ?> <i class="fa fa-long-arrow-alt-right"></i></a></li>
            <?php } ?>
        </ul>
    </div>
</section>
