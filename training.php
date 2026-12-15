<?php include 'header.php' ?>
<?php
$SYLLABUS = ['Figma', 'HTML5', 'CSS', 'Bootstrap', 'JavaScript', 'React', 'Node.js', 'MongoDB'];

$COURSES = [
    ['icon' => 'assets/images/icons/home/1.png', 'name' => 'Full Stack Development', 'text' => 'Build complete web applications with React, Node.js and MongoDB.'],
    ['icon' => 'assets/images/icons/home/3.png', 'name' => 'Data Science',           'text' => 'Analyse and visualise data to turn it into useful insights.'],
    ['icon' => 'assets/images/icons/home/2.png', 'name' => 'Machine Learning',       'text' => 'Build intelligent systems with AI and predictive analytics.'],
];

$MODES = [
    ['icon' => 'assets/images/icons/training/1.png', 'name' => 'Classroom Training',   'text' => 'Learn in person at our Sivakasi centre with hands-on guidance from trainers.'],
    ['icon' => 'assets/images/icons/training/2.png', 'name' => 'Live Online Training', 'text' => 'Join live, instructor-led classes from anywhere.'],
];

$HIGHLIGHTS = [
    ['img' => 'feature-1.jpg', 'icon' => 'fas fa-book-open',       'name' => 'Flexible Learning',      'text' => 'Classroom and online batches to suit your schedule.'],
    ['img' => 'feature-2.jpg', 'icon' => 'fas fa-graduation-cap',  'name' => 'Basics to Advanced',     'text' => 'Step-by-step learning from the basics to an advanced level.'],
    ['img' => 'feature-3.jpg', 'icon' => 'fas fa-user',            'name' => 'Learn from Experts',     'text' => 'Trainers with years of real software development experience.'],
    ['img' => 'feature-4.jpg', 'icon' => 'fas fa-suitcase',        'name' => 'Hands-on Projects',      'text' => 'Build real-life projects and become job-ready.'],
];

$FAQ = [
    ['Why choose Macvel for Full Stack Developer training?', 'We have 11+ years of experience in software training. You learn by building real projects, from the basics to an advanced level.'],
    ['Who can join the course?', 'Students, graduates and working professionals. The course covers everything from the basics to an advanced level.'],
    ['Which courses do you offer?', 'Full Stack Development, Data Science and Machine Learning.'],
    ['What are the training modes?', 'Classroom training at our Sivakasi centre and live online training.'],
    ['How do I register?', 'Fill in the Register Now form or call us on 94435 83356.'],
];
$faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
foreach ($FAQ as $q) {
    $faqSchema['mainEntity'][] = ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]];
}
?>
<script type="application/ld+json"><?= json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

<section class="page-title" style="background-image: url(assets/images/background/page-title.jpg);">
    <div class="auto-container">
        <div class="title-outer">
            <h1 class="title">Training Programs</h1>
            <ul class="page-breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li>Training Programs</li>
            </ul>
        </div>
    </div>
</section>

<!-- Intro -->
<section class="training-intro">
    <div class="auto-container">
        <div class="row gy-5 gx-lg-5 align-items-center">
            <div class="col-lg-7 wow fadeInLeft">
                <div class="sec-title mb-4">
                    <span class="sub-title">Full Stack Developer Course</span>
                    <h2>Full Stack Developer Training in Sivakasi</h2>
                    <div class="text mt-3">Learn Full Stack Development from the basics to an advanced level and gain real-time project experience. Available in the classroom and online.</div>
                </div>
                <ul class="about-points">
                    <li><i class="fa fa-check"></i> 11+ Years in Software Training</li>
                    <li><i class="fa fa-check"></i> Classroom &amp; Online Batches</li>
                    <li><i class="fa fa-check"></i> Real-Time Projects</li>
                    <li><i class="fa fa-check"></i> Basics to Advanced</li>
                </ul>
                <div class="btn-box d-flex flex-wrap gap-3 mt-4">
                    <a href="register.php" class="theme-btn btn-style-one"><span class="btn-title">Enroll Now</span></a>
                    <a href="tel:9443583356" class="theme-btn btn-style-one bg-dark"><span class="btn-title"><i class="fa fa-phone me-2"></i>94435 83356</span></a>
                </div>
            </div>
            <div class="col-lg-5 wow fadeInRight">
                <div class="syllabus-card">
                    <h3 class="title">Course Syllabus</h3>
                    <ul class="syllabus-list">
                        <?php foreach ($SYLLABUS as $i => $s) { ?>
                        <li><span class="num"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span><?= seo_e($s) ?></li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Courses -->
<section class="services-section-four layout_6 bg-light">
    <div class="auto-container">
        <div class="sec-title text-center">
            <span class="sub-title">Our Courses</span>
            <h2>Courses We Offer</h2>
        </div>
        <div class="row gy-4 justify-content-center">
            <?php foreach ($COURSES as $i => $c) { ?>
            <div class="service-block-four col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="<?= $i * 150 ?>ms">
                <div class="inner-box h-100">
                    <div class="icon-box"><img src="<?= $c['icon'] ?>" alt=""></div>
                    <h3 class="title h5"><a href="register.php"><?= seo_e($c['name']) ?></a></h3>
                    <div class="text"><?= seo_e($c['text']) ?></div>
                    <a href="register.php" class="service-more">Enroll now <i class="fa fa-long-arrow-alt-right"></i></a>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Training modes -->
<section class="training-modes">
    <div class="auto-container">
        <div class="sec-title text-center">
            <span class="sub-title">Learn Your Way</span>
            <h2>Training Modes</h2>
        </div>
        <div class="row gy-4 justify-content-center">
            <?php foreach ($MODES as $i => $m) { ?>
            <div class="col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="<?= $i * 150 ?>ms">
                <div class="mode-card">
                    <img src="<?= $m['icon'] ?>" alt="" width="64" height="64">
                    <h3 class="title"><?= seo_e($m['name']) ?></h3>
                    <div class="text"><?= seo_e($m['text']) ?></div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Highlights -->
<section class="features-section-three">
    <div class="sec-title text-center">
        <span class="sub-title">Why Macvel</span>
        <h2>Program Highlights</h2>
    </div>
    <div class="carousel-outer">
        <div class="features-carousel owl-carousel owl-theme">
            <?php foreach ($HIGHLIGHTS as $h) { ?>
            <div class="feature-block-three">
                <div class="inner-box">
                    <figure class="image">
                        <img src="assets/images/resource/<?= $h['img'] ?>" alt="<?= seo_e($h['name']) ?> at Macvel training">
                        <span class="icon"><i class="<?= $h['icon'] ?>"></i></span>
                    </figure>
                    <h3 class="title h4"><?= seo_e($h['name']) ?></h3>
                    <div class="text"><?= seo_e($h['text']) ?></div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php include 'stats-section.php'; ?>

<section class="call-to-action alternate" style="background-image: url(assets/images/background/1.jpg)">
    <div class="container">
        <div class="title-box wow fadeInUp">
            <h2 class="title">Start Your IT Career with Macvel</h2>
            <p class="text-white">Join our next Full Stack Developer batch in Sivakasi or online.</p>
            <a href="register.php" class="theme-btn btn-style-one hvr-light"><span class="btn-title">Register Now</span></a>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="faq-section">
    <div class="auto-container">
        <div class="sec-title text-center">
            <h2>Frequently Asked Questions</h2>
        </div>
        <ul class="accordion-box wow fadeInUp">
            <?php foreach ($FAQ as $i => $q) { ?>
            <li class="accordion block<?= $i === 0 ? ' active-block' : '' ?>">
                <div class="acc-btn<?= $i === 0 ? ' active' : '' ?>"><?= seo_e($q[0]) ?>
                    <div class="icon fa fa-plus"></div>
                </div>
                <div class="acc-content<?= $i === 0 ? ' current' : '' ?>">
                    <div class="content">
                        <div class="text"><?= seo_e($q[1]) ?></div>
                    </div>
                </div>
            </li>
            <?php } ?>
        </ul>
    </div>
</section>
<?php include 'footer.php' ?>
