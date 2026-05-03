<?php
declare(strict_types=1);

require __DIR__ . '/includes/init.php';

$pageTitle = 'sakhyavrind - Home';
$heroSlides = require __DIR__ . '/includes/hero-slides.php';

require __DIR__ . '/includes/header.php';
require __DIR__ . '/views/home.php';
require __DIR__ . '/includes/footer.php';
