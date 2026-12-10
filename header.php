<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Macvel Software Solutions</title>
    <!-- Stylesheets -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/responsive.css" rel="stylesheet">

    <link rel="shortcut icon" href="assets/images/logo.png" type="image/x-icon">
    <link rel="icon" href="assets/images/logo.png" type="image/x-icon">

    <!-- Responsive -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
</head>

<body>
  <?php
    $path = $_SERVER['REQUEST_URI'];
    $path = $_SERVER['PHP_SELF'];
    ?>
    <div class="page-wrapper">
 

        <!-- Main Header-->
        <header class="main-header header-style-two">
            <!-- Header Top -->
            <div class="header-top">
                <div class="inner-container">

                    <div class="top-left">
                        <!-- Info List -->
                        <ul class="list-style-one">
                            <li><i class="fa fa-envelope"></i> <a
                                    href="mailto:admin@macvelsoftware.com"><span
                                        class="__cf_email__" >admin@macvelsoftware.com</span></a></li>
                            <li><i class="fa fa-map-marker"></i> Sivakasi, Tamil Nadu, India</li>
                        </ul>
                    </div> 
                </div>

 
            </div>
            <!-- Header Top -->

            <!-- Header Lower -->
            <div class="header-lower">
                <!-- Main box -->
                <div class="main-box container">
                    <div class="logo-box">
                        <div class="logo"><a href="index.php"><img src="assets/images/logo.png" alt="" title="Oitech"></a>
                        </div>
                    </div>

                    <!--Nav Box-->
                    <div class="nav-outer">

                        <nav class="nav main-menu">
                            <ul class="navigation">
                                <li class="<?php if (basename($path) == 'index.php') { ?>current<?php } ?>"><a href="index.php">Home</a></li>   
                                <li class="<?php if (basename($path) == 'aboutus.php') { ?>current<?php } ?>"><a href="aboutus.php">About Us</a></li>
                                <li class="<?php if (basename($path) == 'training.php') { ?>current<?php } ?>"><a href="training.php">Training Programs</a></li>
                                <li class="<?php if (basename($path) == 'services.php' || basename($path) == 'software-development.php' || basename($path) == 'enterprise-applications.php' || basename($path) == 'desktop-applications.php' || basename($path) == 'seo-digital-marketing.php' || basename($path) == 'website-maintanance.php' || basename($path) == 'cloud-applications.php') { ?>current<?php } ?>"><a href="services.php">Services</a></li> 
                                <li class="<?php if (basename($path) == 'contact-us.php') { ?>current<?php } ?>"><a href="contact-us.php">Contact Us</a></li> 
                                <a href="register.php" class="theme-btn btn-style-one"><span class="btn-title">Register Now</span></a>
                            </ul>
                        </nav>
                        <!-- Main Menu End-->


                        <div class="outer-box">
                          

                            <a href="register.php" class="theme-btn btn-style-one"><span class="btn-title">Register Now</span></a>

                            <!-- Mobile Nav toggler -->
                            <div class="mobile-nav-toggler"><span class="icon lnr-icon-bars"></span></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Header Lower -->

            <!-- Mobile Menu  -->
            <div class="mobile-menu">
                <div class="menu-backdrop"></div>

                <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                <nav class="menu-box">
                    <div class="upper-box">
                        <div class="nav-logo"><a href="index.php"><img src="assets/images/logo.png" alt="" title=""></a></div>
                        <div class="close-btn"><i class="icon fa fa-times"></i></div>
                    </div>

                    <ul class="navigation clearfix">
                        <!--Keep This Empty / Menu will come through Javascript-->
                    </ul>  
                </nav>
            </div><!-- End Mobile Menu --> 

            <!-- Sticky Header  -->
            <div class="sticky-header">
                <div class="container">
                    <div class="inner-container">
                        <!--Logo-->
                        <div class="logo">
                            <a href="index.php" title=""><img src="assets/images/logo.png" alt="" title=""></a>
                        </div>

                        <!--Right Col-->
                        <div class="nav-outer">
                            <!-- Main Menu -->
                            <nav class="main-menu">
                                <div class="navbar-collapse show collapse clearfix">
                                    <ul class="navigation clearfix">
                                        <!--Keep This Empty / Menu will come through Javascript-->
                                    </ul>
                                </div>
                            </nav><!-- Main Menu End-->

                            <!--Mobile Navigation Toggler-->
                            <div class="mobile-nav-toggler"><span class="icon lnr-icon-bars"></span></div>
                        </div>
                    </div>
                </div>
            </div><!-- End Sticky Menu -->
        </header>
        <!--End Main Header -->
