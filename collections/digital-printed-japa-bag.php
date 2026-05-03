<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/init.php';
require dirname(__DIR__) . '/includes/catalog.php';

$pageTitle = 'Digital Printed Japa Bag – sakhyavrind';
$collectionTitle = 'Digital Printed Japa bag';
$products = catalog_digital();

require dirname(__DIR__) . '/includes/header.php';
require dirname(__DIR__) . '/views/collection.php';
require dirname(__DIR__) . '/includes/footer.php';
