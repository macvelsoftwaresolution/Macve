<?php
/**
 * "Macvel in Numbers" counters, shown on the home and About pages.
 * Edit the numbers here only.
 *   number: the figure to count up to
 *   suffix: shown after the number (e.g. "+")
 */
$STATS = [
    ['icon' => 'flaticon-business-017-medal',     'number' => 11,  'suffix' => '+', 'label' => 'Years of Experience'],
    ['icon' => 'flaticon-business-049-presentation', 'number' => 500, 'suffix' => '+', 'label' => 'Students Trained'],
    ['icon' => 'flaticon-business-061-meeting',   'number' => 50,  'suffix' => '+', 'label' => 'Workshops'],
    ['icon' => 'flaticon-business-028-briefcase',  'number' => 20,  'suffix' => '+', 'label' => 'Projects Delivered'],
    ['icon' => 'flaticon-business-010-startup',   'number' => count($PRODUCTS), 'suffix' => '', 'label' => 'Apps Built'],
];
?>
        <!-- Stats Section -->
        <section class="fun-fact-section">
            <div class="auto-container">
                <div class="sec-title text-center wow fadeInUp">
                    <h2>Macvel in Numbers</h2>
                </div>
                <div class="fact-counter">
                    <div class="row gy-4 justify-content-center">
                        <?php foreach ($STATS as $i => $s) { ?>
                        <div class="counter-block stat-col col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="<?= $i * 150 ?>ms">
                            <div class="inner">
                                <i class="icon <?= $s['icon'] ?>"></i>
                                <div class="count-box"><span class="count-text" data-speed="2000" data-stop="<?= (int) $s['number'] ?>">0</span><?= seo_e($s['suffix']) ?></div>
                                <h3 class="counter-title"><?= seo_e($s['label']) ?></h3>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Stats Section -->
