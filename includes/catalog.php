<?php
declare(strict_types=1);

/** Paths relative to /assets/ — same folder where your PNG files live */
const CATALOG_IMG_JAP = 'images/jap_bags.png';
const CATALOG_IMG_EMB = 'images/embroidary_jap_bags.png';
const CATALOG_IMG_COT = 'images/cotton_jap_bags.png';
const CATALOG_IMG_VEL = 'images/velvet_jap_bags.png';

/**
 * Demo catalog rows: image path is relative to /assets/ (passed to asset_url).
 *
 * @return array<int,array<string,mixed>>
 */
function catalog_embroidery(): array
{
    return [
        ['title' => 'Peacock Embroidery Velvet Japa Bag', 'price' => 1399, 'compare' => 2700, 'image' => CATALOG_IMG_EMB, 'sold_out' => true],
        ['title' => 'Shrinathji Embroidery Velvet Japa Bag', 'price' => 1199, 'compare' => 2500, 'image' => CATALOG_IMG_EMB, 'sold_out' => true],
        ['title' => 'White beaded Lotus Blue Velvet Japa Bag', 'price' => 849, 'compare' => 1600, 'image' => CATALOG_IMG_EMB, 'sold_out' => false],
        ['title' => 'Shrinathji Embroidery Yellow Velvet Japa Bag', 'price' => 1249, 'compare' => 2500, 'image' => CATALOG_IMG_EMB, 'sold_out' => false],
        ['title' => 'Dreamy Blue Embroidered Velvet Japa Bag', 'price' => 999, 'compare' => 1999, 'image' => CATALOG_IMG_EMB, 'sold_out' => false],
        ['title' => 'Deep purple Embroidered Velvet Japa Bag', 'price' => 999, 'compare' => 1999, 'image' => CATALOG_IMG_EMB, 'sold_out' => false],
        ['title' => 'Royal Brown Gold Embroidered Velvet Japabag', 'price' => 999, 'compare' => 1999, 'image' => CATALOG_IMG_EMB, 'sold_out' => false],
        ['title' => 'Crimson Floral Embroidered Velvet Japabag', 'price' => 999, 'compare' => 1999, 'image' => CATALOG_IMG_EMB, 'sold_out' => false],
        ['title' => 'Black Velvet Japa Bag', 'price' => 599, 'compare' => 999, 'image' => CATALOG_IMG_EMB, 'sold_out' => false],
    ];
}

/** @return array<int,array<string,mixed>> */
function catalog_premium(): array
{
    return [
        ['title' => 'Premium Velvet Navy Japa Bag', 'price' => 899, 'compare' => 1599, 'image' => CATALOG_IMG_JAP, 'sold_out' => false],
        ['title' => 'Premium Cotton Blend Japa Bag', 'price' => 749, 'compare' => 1299, 'image' => CATALOG_IMG_JAP, 'sold_out' => false],
        ['title' => 'Premium Lotus Patch Japa Bag', 'price' => 699, 'compare' => 1199, 'image' => CATALOG_IMG_JAP, 'sold_out' => true],
        ['title' => 'Premium Soft Velvet Japa Bag', 'price' => 949, 'compare' => 1699, 'image' => CATALOG_IMG_JAP, 'sold_out' => false],
        ['title' => 'Premium Everyday Japa Bag', 'price' => 599, 'compare' => 1099, 'image' => CATALOG_IMG_JAP, 'sold_out' => false],
        ['title' => 'Premium Travel Japa Bag', 'price' => 799, 'compare' => 1399, 'image' => CATALOG_IMG_JAP, 'sold_out' => false],
        ['title' => 'Premium Double Pocket Japa Bag', 'price' => 849, 'compare' => 1499, 'image' => CATALOG_IMG_JAP, 'sold_out' => false],
        ['title' => 'Premium Minimal Japa Bag', 'price' => 549, 'compare' => 999, 'image' => CATALOG_IMG_JAP, 'sold_out' => false],
    ];
}

/** @return array<int,array<string,mixed>> */
function catalog_cotton(): array
{
    return [
        ['title' => 'Classic Cotton Japa Bag', 'price' => 449, 'compare' => 799, 'image' => CATALOG_IMG_COT, 'sold_out' => false],
        ['title' => 'Printed Cotton Japa Bag', 'price' => 499, 'compare' => 899, 'image' => CATALOG_IMG_COT, 'sold_out' => false],
        ['title' => 'Pastel Cotton Japa Bag', 'price' => 479, 'compare' => 849, 'image' => CATALOG_IMG_COT, 'sold_out' => false],
        ['title' => 'Summer Cotton Japa Bag', 'price' => 429, 'compare' => 749, 'image' => CATALOG_IMG_COT, 'sold_out' => true],
        ['title' => 'Daily Wear Cotton Japa Bag', 'price' => 459, 'compare' => 829, 'image' => CATALOG_IMG_COT, 'sold_out' => false],
        ['title' => 'Breathable Cotton Japa Bag', 'price' => 519, 'compare' => 929, 'image' => CATALOG_IMG_COT, 'sold_out' => false],
        ['title' => 'Floral Cotton Japa Bag', 'price' => 489, 'compare' => 879, 'image' => CATALOG_IMG_COT, 'sold_out' => false],
        ['title' => 'Striped Cotton Japa Bag', 'price' => 439, 'compare' => 799, 'image' => CATALOG_IMG_COT, 'sold_out' => false],
    ];
}

/** @return array<int,array<string,mixed>> */
function catalog_velvet(): array
{
    return [
        ['title' => 'Midnight Velvet Japa Bag', 'price' => 999, 'compare' => 1899, 'image' => CATALOG_IMG_VEL, 'sold_out' => false],
        ['title' => 'Wine Velvet Japa Bag', 'price' => 1049, 'compare' => 1999, 'image' => CATALOG_IMG_VEL, 'sold_out' => false],
        ['title' => 'Ocean Velvet Japa Bag', 'price' => 979, 'compare' => 1799, 'image' => CATALOG_IMG_VEL, 'sold_out' => true],
        ['title' => 'Forest Velvet Japa Bag', 'price' => 989, 'compare' => 1850, 'image' => CATALOG_IMG_VEL, 'sold_out' => false],
        ['title' => 'Rose Velvet Japa Bag', 'price' => 1019, 'compare' => 1950, 'image' => CATALOG_IMG_VEL, 'sold_out' => false],
        ['title' => 'Royal Velvet Japa Bag', 'price' => 1099, 'compare' => 2100, 'image' => CATALOG_IMG_VEL, 'sold_out' => false],
        ['title' => 'Ivory Velvet Japa Bag', 'price' => 949, 'compare' => 1750, 'image' => CATALOG_IMG_VEL, 'sold_out' => false],
        ['title' => 'Charcoal Velvet Japa Bag', 'price' => 969, 'compare' => 1820, 'image' => CATALOG_IMG_VEL, 'sold_out' => false],
    ];
}

/** @return array<int,array<string,mixed>> */
function catalog_silk(): array
{
    return [
        ['title' => 'Silk Lotus Japa Bag', 'price' => 1299, 'compare' => 2499, 'image' => CATALOG_IMG_EMB, 'sold_out' => false],
        ['title' => 'Silk Embroidery Classic Japa Bag', 'price' => 1199, 'compare' => 2299, 'image' => CATALOG_IMG_EMB, 'sold_out' => false],
        ['title' => 'Silk Festive Japa Bag', 'price' => 1399, 'compare' => 2699, 'image' => CATALOG_IMG_EMB, 'sold_out' => true],
        ['title' => 'Silk Pastel Japa Bag', 'price' => 1249, 'compare' => 2399, 'image' => CATALOG_IMG_EMB, 'sold_out' => false],
        ['title' => 'Silk Heritage Japa Bag', 'price' => 1349, 'compare' => 2599, 'image' => CATALOG_IMG_EMB, 'sold_out' => false],
        ['title' => 'Silk Everyday Japa Bag', 'price' => 1149, 'compare' => 2199, 'image' => CATALOG_IMG_EMB, 'sold_out' => false],
    ];
}

/** @return array<int,array<string,mixed>> */
function catalog_digital(): array
{
    return [
        ['title' => 'Digital Print Floral Japa Bag', 'price' => 649, 'compare' => 1199, 'image' => CATALOG_IMG_JAP, 'sold_out' => false],
        ['title' => 'Digital Print Mandala Japa Bag', 'price' => 679, 'compare' => 1249, 'image' => CATALOG_IMG_JAP, 'sold_out' => false],
        ['title' => 'Digital Print Heritage Japa Bag', 'price' => 699, 'compare' => 1299, 'image' => CATALOG_IMG_JAP, 'sold_out' => false],
        ['title' => 'Digital Print Classic Japa Bag', 'price' => 629, 'compare' => 1149, 'image' => CATALOG_IMG_JAP, 'sold_out' => true],
        ['title' => 'Digital Print Pastel Japa Bag', 'price' => 659, 'compare' => 1210, 'image' => CATALOG_IMG_JAP, 'sold_out' => false],
        ['title' => 'Digital Print Bold Japa Bag', 'price' => 689, 'compare' => 1260, 'image' => CATALOG_IMG_JAP, 'sold_out' => false],
    ];
}

/** @return array<int,array<string,mixed>> */
function catalog_tulsi(): array
{
    return [
        ['title' => 'Tulsi Vastra Classic Set', 'price' => 399, 'compare' => 699, 'image' => CATALOG_IMG_COT, 'sold_out' => false],
        ['title' => 'Tulsi Vastra Premium Set', 'price' => 499, 'compare' => 899, 'image' => CATALOG_IMG_COT, 'sold_out' => false],
        ['title' => 'Tulsi Vastra Daily Set', 'price' => 349, 'compare' => 599, 'image' => CATALOG_IMG_COT, 'sold_out' => false],
        ['title' => 'Tulsi Vastra Gift Pack', 'price' => 549, 'compare' => 999, 'image' => CATALOG_IMG_COT, 'sold_out' => false],
    ];
}
