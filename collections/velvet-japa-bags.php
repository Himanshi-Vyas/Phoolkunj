<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/init.php';
require dirname(__DIR__) . '/includes/catalog.php';

$pageTitle = 'Premium Velvet Japa Bags – sakhyavrind';
$collectionTitle = 'Premium Velvet Japa Bags';
$products = catalog_velvet();

require dirname(__DIR__) . '/includes/header.php';
require dirname(__DIR__) . '/views/collection.php';
require dirname(__DIR__) . '/includes/footer.php';
