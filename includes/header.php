<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? 'sakhyavrind';

$projectRoot = dirname(__DIR__);
$logoFs = $projectRoot . '/assets/images/logo.png';
$logoAsset = is_file($logoFs) ? 'images/logo.png' : 'images/jap_bags.png';
$faviconFs = $projectRoot . '/assets/images/favicon.png';
$faviconAsset = is_file($faviconFs) ? 'images/favicon.png' : $logoAsset;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" type="image/png" href="<?= e(asset_url($faviconAsset)) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset_url('css/style.css')) ?>">
</head>
<body>
    <div class="topbar">
        <div class="topbar__inner">
            <span>Enjoy Free Shipping ₹599+ In India</span>
            <span class="topbar__sep">|</span>
            <span>Enjoy faster delivery with prepaid orders 🛒</span>
            <span class="topbar__sep">|</span>
            <span>Chant Hare Krishna and Be Happy ✨</span>
        </div>
    </div>

    <header class="header">
        <div class="header__inner">
            <a class="brand" href="<?= e(page_url('index.php')) ?>" aria-label="sakhyavrind home">
                <img class="brand__logo" src="<?= e(asset_url($logoAsset)) ?>" alt="sakhyavrind" width="180" height="48">
            </a>

            <nav class="nav" aria-label="Primary navigation">
                <a href="<?= e(page_url('index.php')) ?>">HOME</a>
                <a href="<?= e(page_url('collections/premium-japa-bag.php')) ?>">ALL PRODUCTS</a>
                <div class="nav__dropdown">
                    <span class="nav__link nav__link--static" tabindex="0">JAPA BAGS</span>
                    <div class="nav__menu" aria-label="Japa bags menu">
                        <a href="<?= e(page_url('collections/premium-japa-bag.php')) ?>">PREMIUM</a>
                        <a href="<?= e(page_url('collections/embroidery-japa-bag.php')) ?>">EMBROIDERY</a>
                        <a href="<?= e(page_url('collections/velvet-japa-bags.php')) ?>">VELVET</a>
                        <a href="<?= e(page_url('collections/cotton-japa-bags.php')) ?>">COTTON</a>
                        <a href="<?= e(page_url('collections/silk-embroidered-japa-bag.php')) ?>">SILK EMBROIDERY</a>
                        <a href="<?= e(page_url('collections/digital-printed-japa-bag.php')) ?>">DIGITAL PRINTED</a>
                    </div>
                </div>
                <a href="<?= e(page_url('collections/tulsi-vastra.php')) ?>">TULSI VASTRA</a>
                <a href="https://sakhyavrind.ithinklogistics.co.in/" target="_blank" rel="noreferrer">TRACK ORDER</a>
            </nav>

            <div class="actions" aria-label="Quick actions">
                <button class="icon-btn" type="button" aria-label="Search">
                    <span aria-hidden="true">⌕</span>
                </button>
                <button class="icon-btn" type="button" aria-label="Account">
                    <span aria-hidden="true">👤</span>
                </button>
                <button class="icon-btn" type="button" aria-label="Cart">
                    <span aria-hidden="true">🛒</span>
                </button>
            </div>
        </div>
    </header>
