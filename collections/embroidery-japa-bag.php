<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/init.php';
require dirname(__DIR__) . '/includes/catalog.php';

$pageTitle = 'Embroidery Japa Bag – sakhyavrind';
$collectionTitle = 'Embroidery Japa Bag';
$products = catalog_embroidery();

require dirname(__DIR__) . '/includes/header.php';
require dirname(__DIR__) . '/views/collection.php';
require dirname(__DIR__) . '/includes/footer.php';
