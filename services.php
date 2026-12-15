<?php include 'header.php' ?>
        <!-- Start main-content -->
        <section class="page-title" style="background-image: url(assets/images/background/page-title.jpg);">
            <div class="auto-container">
                <div class="title-outer">
                    <h1 class="title">Services</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li>Services</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- end main-content -->
            <!-- About Section Five -->
            <section class="about-section-five style-two">
                <div class="auto-container">
                    <div class="row gy-4">
                        <div class="content-column col-xl-6 col-lg-6 col-md-12 order-2 wow fadeInRight align-self-center" data-wow-delay="600ms">
                            <div class="inner-column">
                                <div class="sec-title">
                                    <span class="sub-title">Explore Our Services</span>
                                    <h2>Overview of Services</h2>
                                    <div class="text">We build custom software for businesses: web and mobile apps, enterprise systems, desktop and cloud applications. We also help you get found online with SEO and keep your website running smoothly.</div>
                                </div>
            
                               
            
                                <div class="btn-box d-flex align-items-center">
                                    <a href="contact-us.php" class="theme-btn btn-style-one"><span class="btn-title">Contact Us</span></a>
                                    <a href="tel:9443583356" class="info-btn">
                                        <i class="icon fa fa-phone"></i>
                                        <small>Call Anytime</small><br> 94435 83356
                                    </a>
                                </div>
                            </div>
                        </div>
            
                        <!-- Image Column -->
                        <div class="image-column col-xl-6 col-lg-6 col-md-12 ">
                            <div class="inner-column">
                                <div class="image-box">
                                    <figure class="image overlay-anim wow fadeInUp"><img src="assets/images/resource/about-11.jpg" alt="Macvel team building custom software for clients">
                                    </figure> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- End About Section Five -->
      
            <!-- Services Section -->
            <section class="services-section bg-light">
                <div class="auto-container">
                    <div class="sec-title text-center">
                        <h2>Services We Provide</h2>
                        <p>From idea to launch and beyond, we build and look after the software your business runs on.</p>
                    </div>
<?php
$SERVICES = [
    ['software-development.php',     'resource/1.png', 'icons/service/4.png', 'Software Development',     'Custom web and mobile applications built end to end: responsive, scalable and easy to use.'],
    ['enterprise-applications.php',  'resource/2.png', 'icons/service/5.png', 'Enterprise Applications',  'ERP, CRM, workflow automation and custom dashboards that streamline your business operations.'],
    ['desktop-applications.php',     'resource/3.png', 'icons/service/6.png', 'Desktop Applications',     'Fast, secure desktop software for Windows, macOS and Linux that works even offline.'],
    ['seo-digital-marketing.php',    'resource/4.png', 'icons/service/7.png', 'SEO & Digital Marketing',  'SEO, social media and ad campaigns that improve your visibility and bring in more customers.'],
    ['website-maintanance.php',      'resource/5.png', 'icons/service/8.png', 'Website Maintenance',      'Security updates, backups, speed improvements and content updates to keep your site running smoothly.'],
    ['cloud-applications.php',       'resource/6.png', 'icons/service/9.png', 'Cloud Applications',       'Cloud-based applications and migration on AWS, Azure or GCP that are secure, reliable and cost effective.'],
];
?>
                    <div class="row gy-4">
                        <?php foreach ($SERVICES as $i => $s) { ?>
                        <div class="service-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="<?= ($i % 3) * 150 ?>ms">
                            <div class="inner-box h-100">
                                <div class="image-box">
                                    <figure class="image"><a href="<?= $s[0] ?>"><img src="assets/images/<?= $s[1] ?>" alt="<?= seo_e($s[3]) ?> services by Macvel"></a></figure>
                                    <div class="icon-box"><img src="assets/images/<?= $s[2] ?>" class="web-img" alt=""></div>
                                </div>
                                <div class="content-box">
                                    <h3 class="title h5"><a href="<?= $s[0] ?>"><?= seo_e($s[3]) ?></a></h3>
                                    <div class="text"><?= seo_e($s[4]) ?></div>
                                    <a href="<?= $s[0] ?>" class="read-more">Read more <i class="fa fa-long-arrow-alt-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </section>
            <!-- End Services Section -->
<section class="call-to-action alternate" style="background-image: url(assets/images/background/1.jpg)">
    <div class="container">
        <div class="title-box wow fadeInUp">
            <h2 class="title">Have a Project in Mind?</h2>
            <p class="text-white">Tell us what you need, and we will help you turn it into working software.</p>
            <a href="contact-us.php" class="theme-btn btn-style-one hvr-light"><span class="btn-title">Contact Us</span></a>
        </div>
    </div>
</section>
    <?php include 'footer.php' ?>
