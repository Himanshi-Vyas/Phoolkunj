<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/init.php';
require dirname(__DIR__) . '/includes/catalog.php';

$pageTitle = 'Silk Embroidered Japa Bag – sakhyavrind';
$collectionTitle = 'Silk Embroidered japa bag';
$products = catalog_silk();

require dirname(__DIR__) . '/includes/header.php';
require dirname(__DIR__) . '/views/collection.php';
require dirname(__DIR__) . '/includes/footer.php';
