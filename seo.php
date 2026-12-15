<?php
/**
 * SEO configuration for every page.
 *
 * header.php reads this file and prints the <title>, meta description,
 * canonical URL, Open Graph / Twitter tags and JSON-LD structured data.
 *
 * To add a new page: add an entry to $SEO_PAGES with the PHP file name as the key,
 * and add the URL to sitemap.xml.
 */

// Change this if the live site uses www. or a different domain.
$SITE_URL  = 'https://macvelsoftware.com';
$SITE_NAME = 'Macvel Software Solutions';               // short brand name, used in page titles
$SITE_LEGAL_NAME = 'Macvel Software Solutions Private Limited'; // registered company name
$SITE_LOGO = $SITE_URL . '/assets/images/logo.png';
$SITE_OG_IMAGE = $SITE_URL . '/assets/images/background/page-title.jpg';

require_once __DIR__ . '/products-data.php';

$SEO_PAGES = [
    'index.php' => [
        'title'       => 'Macvel Software Solutions | Software Company & IT Training in Sivakasi',
        'description' => 'Macvel Software Solutions Private Limited, Sivakasi: custom software, web, mobile, desktop and cloud application development, SEO and digital marketing, and Full Stack Developer training.',
        'path'        => '/',
    ],
    'aboutus.php' => [
        'title'       => 'About Us | Macvel Software Solutions, Sivakasi',
        'description' => 'Macvel Software Solutions Private Limited is a software development and IT training company in Sivakasi, Tamil Nadu, building custom software and apps and training students.',
        'path'        => '/aboutus.php',
    ],
    'training.php' => [
        'title'       => 'Full Stack Developer Training in Sivakasi | Classroom & Online | Macvel',
        'description' => 'Full Stack Developer course in Sivakasi: Figma, HTML5, CSS, Bootstrap, JavaScript, React, Node.js and MongoDB. Classroom and live online training, from basics to advanced.',
        'path'        => '/training.php',
    ],
    'services.php' => [
        'title'       => 'Software Development Services | Macvel Software Solutions',
        'description' => 'Software development, enterprise applications, desktop applications, cloud applications, SEO & digital marketing and website maintenance services from Macvel, Sivakasi.',
        'path'        => '/services.php',
    ],
    'software-development.php' => [
        'title'       => 'Custom Software Development Company in Sivakasi | Macvel',
        'description' => 'End-to-end custom software development: scalable architecture, secure backends, cross-platform web, mobile and desktop UX, delivered with an agile process.',
        'path'        => '/software-development.php',
        'service'     => 'Custom Software Development',
    ],
    'enterprise-applications.php' => [
        'title'       => 'Enterprise Application Development (ERP, CRM, Dashboards) | Macvel',
        'description' => 'Enterprise application development: ERP systems, workflow automation, custom dashboards and legacy system modernization built for security and scale.',
        'path'        => '/enterprise-applications.php',
        'service'     => 'Enterprise Application Development',
    ],
    'desktop-applications.php' => [
        'title'       => 'Desktop Application Development for Windows, macOS & Linux | Macvel',
        'description' => 'High-performance desktop software for Windows, macOS and Linux with offline access, rich user interfaces, strong security and long-term maintenance.',
        'path'        => '/desktop-applications.php',
        'service'     => 'Desktop Application Development',
    ],
    'cloud-applications.php' => [
        'title'       => 'Cloud Application Development & Cloud Migration | Macvel',
        'description' => 'Cloud-native application development, cloud ERP integration, process automation, real-time dashboards and legacy-to-cloud migration on AWS, Azure and GCP.',
        'path'        => '/cloud-applications.php',
        'service'     => 'Cloud Application Development',
    ],
    'seo-digital-marketing.php' => [
        'title'       => 'SEO & Digital Marketing Services in Sivakasi | Macvel',
        'description' => 'SEO, keyword research, on-page optimization, link building, content marketing, social media marketing and PPC campaigns to grow your business online.',
        'path'        => '/seo-digital-marketing.php',
        'service'     => 'SEO & Digital Marketing',
    ],
    'website-maintanance.php' => [
        'title'       => 'Website Maintenance Services | Security, Backups & Updates | Macvel',
        'description' => 'Website maintenance services: security updates, automated backups, performance monitoring, content updates, SEO optimization and bug fixing.',
        'path'        => '/website-maintanance.php',
        'service'     => 'Website Maintenance',
    ],
    'products.php' => [
        'title'       => 'Our Products: DEVI, Eluthukal, Alphabets, Azhagu Tamil Yappu, LangNest | Macvel',
        'description' => 'Apps built by Macvel Software Solutions: DEVI women safety app, Eluthukal (எழுத்துக்கள்) Tamil learning app, Alphabets English ABC app, Azhagu Tamil Yappu and LangNest.',
        'path'        => '/products.php',
    ],
    'contact-us.php' => [
        'title'       => 'Contact Us | Macvel Software Solutions, Sivakasi',
        'description' => 'Contact Macvel Software Solutions in Sivakasi, Tamil Nadu. Call 94435 83356 or 90806 85175, or email admin@macvelsoftware.com for software projects and training.',
        'path'        => '/contact-us.php',
    ],
    'register.php' => [
        'title'       => 'Register for Training | Macvel Software Solutions',
        'description' => 'Register for Full Stack Developer, Data Science or Machine Learning training at Macvel Software Solutions, Sivakasi.',
        'path'        => '/register.php',
    ],
];

foreach ($PRODUCTS as $file => $p) {
    $SEO_PAGES[$file] = [
        'title'       => $p['seo_title'],
        'description' => $p['seo_desc'],
        'path'        => '/' . $file,
        'product'     => $p,
        'image'       => $SITE_URL . '/' . ($p['banner'] ?? $p['image']),
    ];
}

$seoFile = basename($_SERVER['PHP_SELF']);
$seo = $SEO_PAGES[$seoFile] ?? $SEO_PAGES['index.php'];
$seoCanonical = $SITE_URL . $seo['path'];
$seoImage = $seo['image'] ?? $SITE_OG_IMAGE;

// Structured data (JSON-LD): the business, the website, and the current page.
$seoGraph = [
    [
        '@type'       => ['Organization', 'LocalBusiness'],
        '@id'         => $SITE_URL . '/#organization',
        'name'        => $SITE_NAME,
        'legalName'   => $SITE_LEGAL_NAME,
        'alternateName' => [$SITE_LEGAL_NAME, 'Macvel Software Solutions Pvt Ltd', 'Macvel'],
        'url'         => $SITE_URL . '/',
        'logo'        => $SITE_LOGO,
        'image'       => $SITE_LOGO,
        'description' => 'Software development company and IT training institute in Sivakasi, Tamil Nadu.',
        'email'       => 'admin@macvelsoftware.com',
        'telephone'   => ['+91-94435-83356', '+91-90806-85175'],
        'address'     => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => 'State Bank Colony, Satchiyapuram',
            'addressLocality' => 'Sivakasi',
            'addressRegion'   => 'Tamil Nadu',
            'postalCode'      => '626124',
            'addressCountry'  => 'IN',
        ],
        'geo' => [
            '@type'     => 'GeoCoordinates',
            'latitude'  => 9.466596,
            'longitude' => 77.783118,
        ],
        'areaServed' => 'IN',
    ],
    [
        '@type'     => 'WebSite',
        '@id'       => $SITE_URL . '/#website',
        'url'       => $SITE_URL . '/',
        'name'      => $SITE_NAME,
        'publisher' => ['@id' => $SITE_URL . '/#organization'],
        'inLanguage'=> 'en-IN',
    ],
    [
        '@type'       => 'WebPage',
        '@id'         => $seoCanonical . '#webpage',
        'url'         => $seoCanonical,
        'name'        => $seo['title'],
        'description' => $seo['description'],
        'isPartOf'    => ['@id' => $SITE_URL . '/#website'],
        'about'       => ['@id' => $SITE_URL . '/#organization'],
        'inLanguage'  => 'en-IN',
    ],
];

if (!empty($seo['service'])) {
    $seoGraph[] = [
        '@type'       => 'Service',
        'name'        => $seo['service'],
        'description' => $seo['description'],
        'url'         => $seoCanonical,
        'provider'    => ['@id' => $SITE_URL . '/#organization'],
        'areaServed'  => 'IN',
    ];
}

if (!empty($seo['product'])) {
    $p = $seo['product'];
    $app = [
        '@type'               => 'MobileApplication',
        'name'                => $p['name'],
        'description'         => $p['about'],
        'url'                 => $seoCanonical,
        'image'               => $SITE_URL . '/' . $p['image'],
        'applicationCategory' => $p['app_category'],
        'operatingSystem'     => $p['os'],
        'author'              => ['@id' => $SITE_URL . '/#organization'],
        'publisher'           => ['@id' => $SITE_URL . '/#organization'],
    ];
    $alt = array_values(array_filter([$p['name_ta'] ?? '', $p['store_name'] ?? '']));
    if ($alt) {
        $app['alternateName'] = count($alt) === 1 ? $alt[0] : $alt;
    }
    foreach ($p['links'] as $l) {
        $app['sameAs'][] = $l[1];
    }
    $seoGraph[] = $app;
}

// Breadcrumbs for every page except the home page.
if ($seoFile !== 'index.php' && isset($SEO_PAGES[$seoFile])) {
    $crumbs = [['Home', $SITE_URL . '/']];
    if (!empty($seo['service'])) {
        $crumbs[] = ['Services', $SITE_URL . '/services.php'];
    }
    if (!empty($seo['product'])) {
        $crumbs[] = ['Products', $SITE_URL . '/products.php'];
    }
    $crumbs[] = [!empty($seo['product']) ? $seo['product']['name'] : trim(explode('|', $seo['title'])[0]), $seoCanonical];
    $items = [];
    foreach ($crumbs as $i => $c) {
        $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]];
    }
    $seoGraph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
}

$seoJsonLd = json_encode(
    ['@context' => 'https://schema.org', '@graph' => $seoGraph],
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
);

function seo_e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
