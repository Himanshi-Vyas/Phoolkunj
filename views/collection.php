<?php
declare(strict_types=1);

/** @var string $collectionTitle */
/** @var array<int,array<string,mixed>> $products */

$inStockCount = count(array_filter($products, static fn(array $p): bool => empty($p['sold_out'])));
$outStockCount = count($products) - $inStockCount;
$maxPrice = 1;
foreach ($products as $p) {
    $maxPrice = max($maxPrice, (int)($p['price'] ?? 0), (int)($p['compare'] ?? 0));
}
$maxPrice = (int)ceil($maxPrice / 100) * 100;
?>
    <main class="collection-page">
        <div class="collection-wrap">
            <aside class="filters" aria-label="Filters">
                <h2 class="filters__heading">FILTERS</h2>

                <details class="filter-block" open>
                    <summary class="filter-block__title">Availability <span class="filter-block__chev">▼</span></summary>
                    <div class="filter-block__body">
                        <label class="chk"><input type="checkbox" checked data-filter-stock="in"> In stock (<?= (int)$inStockCount ?>)</label>
                        <label class="chk"><input type="checkbox" checked data-filter-stock="out"> Out of stock (<?= (int)$outStockCount ?>)</label>
                    </div>
                </details>

                <details class="filter-block" open>
                    <summary class="filter-block__title">Price <span class="filter-block__chev">▼</span></summary>
                    <div class="filter-block__body">
                        <div class="price-range" id="priceRange" data-max="<?= (int)$maxPrice ?>">
                            <div class="price-range__track">
                                <div class="price-range__fill" id="priceFill"></div>
                                <input type="range" class="price-range__input" id="rangeMin" min="0" max="<?= (int)$maxPrice ?>" value="0" aria-label="Minimum price">
                                <input type="range" class="price-range__input" id="rangeMax" min="0" max="<?= (int)$maxPrice ?>" value="<?= (int)$maxPrice ?>" aria-label="Maximum price">
                            </div>
                            <div class="price-range__fields">
                                <span>₹</span>
                                <input type="number" class="price-range__num" id="inputMin" min="0" max="<?= (int)$maxPrice ?>" value="0" aria-label="From price">
                                <span class="price-range__to">To ₹</span>
                                <input type="number" class="price-range__num" id="inputMax" min="0" max="<?= (int)$maxPrice ?>" value="<?= (int)$maxPrice ?>" aria-label="To price">
                            </div>
                        </div>
                    </div>
                </details>
            </aside>

            <div class="collection-main">
                <div class="collection-toolbar">
                    <h1 class="collection-title"><?= e($collectionTitle) ?></h1>
                    <label class="sort-wrap">
                        <select class="sort-select" id="sortSelect" aria-label="Sort products">
                            <option value="featured">Featured</option>
                            <option value="price-low">Price, low to high</option>
                            <option value="price-high">Price, high to low</option>
                        </select>
                    </label>
                </div>

                <div class="product-grid-pl" id="productGrid">
                    <?php foreach ($products as $idx => $p): ?>
                        <?php
                        $sold = !empty($p['sold_out']);
                        $price = (int)$p['price'];
                        $compare = (int)$p['compare'];
                        $img = asset_url((string)$p['image']);
                        ?>
                        <article
                            class="pl-card"
                            data-price="<?= $price ?>"
                            data-stock="<?= $sold ? 'out' : 'in' ?>"
                            data-title="<?= e(strtolower((string)$p['title'])) ?>"
                        >
                            <a class="pl-card__media" href="#" onclick="return false;">
                                <span class="pl-card__gift">FREE<br>GIFT</span>
                                <?php if ($sold): ?>
                                    <span class="pl-card__sold">SOLD OUT</span>
                                <?php endif; ?>
                                <img src="<?= e($img) ?>" alt="<?= e((string)$p['title']) ?>" loading="lazy" width="400" height="400">
                            </a>
                            <div class="pl-card__info">
                                <div class="pl-card__name"><?= e((string)$p['title']) ?></div>
                                <div class="pl-card__price-row">
                                    <span class="pl-card__price">Rs. <?= number_format($price) ?>.00</span>
                                    <span class="pl-card__compare">Rs. <?= number_format($compare) ?>.00</span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>

<?php
$extraFooterScripts = <<<'JS'
<script>
(function () {
    const grid = document.getElementById('productGrid');
    if (!grid) return;

    const cards = Array.from(grid.querySelectorAll('.pl-card'));
    const chkIn = document.querySelector('input[data-filter-stock="in"]');
    const chkOut = document.querySelector('input[data-filter-stock="out"]');
    const rangeMin = document.getElementById('rangeMin');
    const rangeMax = document.getElementById('rangeMax');
    const inputMin = document.getElementById('inputMin');
    const inputMax = document.getElementById('inputMax');
    const fill = document.getElementById('priceFill');
    const wrap = document.getElementById('priceRange');
    const sortSel = document.getElementById('sortSelect');

    const max = wrap ? parseInt(wrap.getAttribute('data-max') || '5000', 10) : 5000;

    function clamp(v, a, b) {
        return Math.min(b, Math.max(a, v));
    }

    function syncRangesFromInputs() {
        let lo = parseInt(inputMin.value || '0', 10);
        let hi = parseInt(inputMax.value || String(max), 10);
        lo = clamp(lo, 0, max);
        hi = clamp(hi, 0, max);
        if (lo > hi) [lo, hi] = [hi, lo];
        inputMin.value = String(lo);
        inputMax.value = String(hi);
        rangeMin.value = String(lo);
        rangeMax.value = String(hi);
        updateFill(lo, hi);
        filter();
    }

    function updateFill(lo, hi) {
        if (!fill) return;
        const p1 = (lo / max) * 100;
        const p2 = (hi / max) * 100;
        fill.style.left = p1 + '%';
        fill.style.width = Math.max(0, p2 - p1) + '%';
    }

    function filter() {
        const lo = parseInt(inputMin.value || '0', 10);
        const hi = parseInt(inputMax.value || String(max), 10);
        const showIn = chkIn && chkIn.checked;
        const showOut = chkOut && chkOut.checked;
        cards.forEach(function (el) {
            const price = parseInt(el.getAttribute('data-price') || '0', 10);
            const stock = el.getAttribute('data-stock');
            const okPrice = price >= lo && price <= hi;
            const okStock = (stock === 'in' && showIn) || (stock === 'out' && showOut);
            el.style.display = okPrice && okStock ? '' : 'none';
        });
    }

    function sortCards() {
        const mode = sortSel ? sortSel.value : 'featured';
        const visible = cards.filter(function (c) { return c.style.display !== 'none'; });
        const parent = grid;
        visible.sort(function (a, b) {
            const pa = parseInt(a.getAttribute('data-price') || '0', 10);
            const pb = parseInt(b.getAttribute('data-price') || '0', 10);
            if (mode === 'price-low') return pa - pb;
            if (mode === 'price-high') return pb - pa;
            return 0;
        });
        visible.forEach(function (c) { parent.appendChild(c); });
    }

    [rangeMin, rangeMax].forEach(function (el) {
        if (!el) return;
        el.addEventListener('input', function () {
            let lo = parseInt(rangeMin.value, 10);
            let hi = parseInt(rangeMax.value, 10);
            if (lo > hi) {
                if (el === rangeMin) hi = lo;
                else lo = hi;
            }
            inputMin.value = String(lo);
            inputMax.value = String(hi);
            updateFill(lo, hi);
            filter();
        });
    });

    [inputMin, inputMax].forEach(function (el) {
        if (!el) return;
        el.addEventListener('change', syncRangesFromInputs);
    });

    [chkIn, chkOut].forEach(function (el) {
        if (!el) return;
        el.addEventListener('change', filter);
    });

    if (sortSel) sortSel.addEventListener('change', function () { filter(); sortCards(); });

    syncRangesFromInputs();
})();
</script>
JS;
