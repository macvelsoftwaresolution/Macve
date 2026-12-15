<!-- Main Footer -->
<?php
$footerServices = [
    "software-development.php"    => "Software Development",
    "enterprise-applications.php" => "Enterprise Applications",
    "desktop-applications.php"    => "Desktop Applications",
    "cloud-applications.php"      => "Cloud Applications",
    "seo-digital-marketing.php"   => "SEO & Digital Marketing",
    "website-maintanance.php"     => "Website Maintenance",
];
?>
        <footer class="main-footer">
            <div class="bg-image" style="background-image: url(assets/images/background/2.jpg)"></div>

            <!--Widgets Section-->
            <div class="widgets-section">
                <div class="auto-container">
                    <div class="row justify-content-lg-between">
                        <!--About-->
                        <div class="footer-column col-xl-3 col-lg-6 col-md-6 col-sm-12">
                            <div class="footer-widget about-widget">
                                <div class="logo"><a href="index.php"><img src="assets/images/logo.png" alt="Macvel Software Solutions logo"></a></div>
                                <div class="text">Software company and IT training centre in Sivakasi. We build custom software, web and mobile apps, and train students from basics to advanced.</div>
                                <a href="register.php" class="theme-btn btn-style-one footer-btn"><span class="btn-title">Register Now</span></a>
                            </div>
                        </div>

                        <!--Quick Links-->
                        <div class="footer-column col-xl-2 col-lg-6 col-md-6 col-sm-12">
                            <div class="footer-widget">
                                <h3 class="widget-title">Quick Links</h3>
                                <ul class="user-links">
                                    <li><a href="index.php">Home</a></li>
                                    <li><a href="aboutus.php">About Us</a></li>
                                    <li><a href="training.php">Training Programs</a></li>
                                    <li><a href="services.php">Services</a></li>
                                    <li><a href="products.php">Products</a></li>
                                    <li><a href="contact-us.php">Contact Us</a></li>
                                </ul>
                            </div>
                        </div>

                        <!--Services-->
                        <div class="footer-column col-xl-3 col-lg-6 col-md-6 col-sm-12">
                            <div class="footer-widget">
                                <h3 class="widget-title">Services</h3>
                                <ul class="user-links">
                                    <?php foreach ($footerServices as $fsFile => $fsName): ?>
                                    <li><a href="<?= $fsFile ?>"><?= htmlspecialchars($fsName) ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

                        <!--Contact-->
                        <div class="footer-column col-xl-3 col-lg-6 col-md-6 col-sm-12">
                            <div class="footer-widget contact-widget">
                                <h3 class="widget-title">Contact Us</h3>
                                <div class="widget-content">
                                    <address class="text">State Bank Colony, near Ragland Nursery &amp; Primary School, Satchiyapuram, Sivakasi, Tamil Nadu 626124</address>
                                    <ul class="contact-info">
                                        <li><i class="fa fa-envelope"></i> <a href="mailto:admin@macvelsoftware.com">admin@macvelsoftware.com</a></li>
                                        <li><i class="fa fa-phone-square"></i> <a href="tel:+919443583356">+91 94435 83356</a></li>
                                        <li><i class="fa fa-phone-square"></i> <a href="tel:+919080685175">+91 90806 85175</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="auto-container">
                    <div class="inner-container">
                        <div class="copyright-text">&copy; <?= date("Y") ?> <a href="index.php" class="text-white">Macvel Software Solutions Private Limited</a>, Sivakasi. All rights reserved.</div>
                    </div>
                </div>
            </div>
        </footer>

    </div><!-- End Page Wrapper -->

    <!-- Scroll To Top -->
    <div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-angle-up"></span></div>

    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/popper.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/jquery.fancybox.js"></script>
    <script src="assets/js/jquery-ui.js"></script>
    <script src="assets/js/wow.js"></script>
    <script src="assets/js/appear.js"></script>
    <script src="assets/js/select2.min.js"></script>
    <script src="assets/js/swiper.min.js"></script>
    <script src="assets/js/owl.js"></script>
    <script src="assets/js/script.js"></script>
</body>


</html>