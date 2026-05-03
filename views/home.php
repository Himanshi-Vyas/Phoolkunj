<?php
declare(strict_types=1);

/** @var array<int,array<string,string>> $heroSlides */
?>
    <main>
        <section class="hero" aria-label="Homepage hero slider">
            <div class="hero__viewport">
                <div class="hero__track" id="heroTrack">
                    <?php foreach ($heroSlides as $idx => $slide): ?>
                        <a
                            class="hero__slide<?= $idx === 0 ? ' is-active' : '' ?>"
                            href="<?= e(page_url($slide['href'])) ?>"
                            aria-label="<?= e($slide['alt']) ?>"
                        >
                            <img src="<?= e(asset_url($slide['image'])) ?>" alt="<?= e($slide['alt']) ?>" width="1600" height="900" fetchpriority="<?= $idx === 0 ? 'high' : 'low' ?>">
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section" aria-label="By category">
            <div class="container">
                <h2 class="section__title">By Category</h2>

                <div class="categories">
                    <a class="category" href="<?= e(page_url('collections/digital-printed-japa-bag.php')) ?>">
                        <div class="category__img">
                            <img src="<?= e(asset_url('images/jap_bags.png')) ?>" alt="Digital Printed Japa bag" loading="lazy" width="360" height="360">
                        </div>
                        <div class="category__label">Digital Printed Japa bag</div>
                    </a>
                    <a class="category" href="<?= e(page_url('collections/silk-embroidered-japa-bag.php')) ?>">
                        <div class="category__img">
                            <img src="<?= e(asset_url('images/embroidary_jap_bags.png')) ?>" alt="Silk Embroidered japa bag" loading="lazy" width="360" height="360">
                        </div>
                        <div class="category__label">Silk Embroidered japa bag</div>
                    </a>
                    <a class="category" href="<?= e(page_url('collections/premium-japa-bag.php')) ?>">
                        <div class="category__img">
                            <img src="<?= e(asset_url('images/jap_bags.png')) ?>" alt="Premium japa bag" loading="lazy" width="360" height="360">
                        </div>
                        <div class="category__label">Premium japa bag</div>
                    </a>
                    <a class="category" href="<?= e(page_url('collections/embroidery-japa-bag.php')) ?>">
                        <div class="category__img">
                            <img src="<?= e(asset_url('images/embroidary_jap_bags.png')) ?>" alt="Embroidery Japa bag" loading="lazy" width="360" height="360">
                        </div>
                        <div class="category__label">Embroidery Japa bag</div>
                    </a>
                    <a class="category" href="<?= e(page_url('collections/velvet-japa-bags.php')) ?>">
                        <div class="category__img">
                            <img src="<?= e(asset_url('images/velvet_jap_bags.png')) ?>" alt="Premium Velvet Japa Bags" loading="lazy" width="360" height="360">
                        </div>
                        <div class="category__label">Premium Velvet Japa Bags</div>
                    </a>
                    <a class="category" href="<?= e(page_url('collections/cotton-japa-bags.php')) ?>">
                        <div class="category__img">
                            <img src="<?= e(asset_url('images/cotton_jap_bags.png')) ?>" alt="Cotton Japa Bags" loading="lazy" width="360" height="360">
                        </div>
                        <div class="category__label">Cotton Japa Bags</div>
                    </a>
                    <a class="category" href="<?= e(page_url('collections/tulsi-vastra.php')) ?>">
                        <div class="category__img">
                            <img src="<?= e(asset_url('images/cotton_jap_bags.png')) ?>" alt="Tulsi vastra" loading="lazy" width="360" height="360">
                        </div>
                        <div class="category__label">Tulsi vastra</div>
                    </a>
                </div>
                <div class="category-counter" id="categoryCounter">5/7</div>
            </div>
        </section>
        <script src="<?= e(asset_url('js/category-carousel.js')) ?>" defer></script>

        <section class="section section--muted" aria-label="Watch and Buy">
            <div class="container">
                <h2 class="section__title">Watch and Buy</h2>

                <div class="reels">
                    <article class="reel">
                        <div class="reel__media">
                            <video muted playsinline loop preload="metadata" poster="<?= e(asset_url('images/embroidary_jap_bags.png')) ?>">
                                <source src="https://cdn.shopify.com/videos/c/vp/32cf2fcd32e94b0787403ce1869f9c4d/32cf2fcd32e94b0787403ce1869f9c4d.HD-720p-1.6Mbps-76804884.mp4" type="video/mp4">
                            </video>
                            <button class="reel__play" type="button" aria-label="Play video">▶</button>
                        </div>
                        <h3 class="reel__title">Pista Lotus Silk Japa Bag</h3>
                    </article>

                    <article class="reel">
                        <div class="reel__media">
                            <video muted playsinline loop preload="metadata" poster="<?= e(asset_url('images/jap_bags.png')) ?>">
                                <source src="https://cdn.shopify.com/videos/c/vp/c5a6da09cae24dcf9c3f72dca9c2c6e1/c5a6da09cae24dcf9c3f72dca9c2c6e1.HD-720p-1.6Mbps-76804864.mp4" type="video/mp4">
                            </video>
                            <button class="reel__play" type="button" aria-label="Play video">▶</button>
                        </div>
                        <h3 class="reel__title">Shrinathji Embroidery Velvet Japa Bag</h3>
                    </article>

                    <article class="reel">
                        <div class="reel__media">
                            <video muted playsinline loop preload="metadata" poster="<?= e(asset_url('images/velvet_jap_bags.png')) ?>">
                                <source src="https://cdn.shopify.com/videos/c/vp/cabfbe91203943019c7a205ece1ff63f/cabfbe91203943019c7a205ece1ff63f.HD-720p-1.6Mbps-76804829.mp4" type="video/mp4">
                            </video>
                            <button class="reel__play" type="button" aria-label="Play video">▶</button>
                        </div>
                        <h3 class="reel__title">Peacock Embroidery Velvet Japa Bag</h3>
                    </article>
                </div>
            </div>
        </section>

        <section class="section" aria-label="Featured product">
            <div class="container">
                <div class="featured">
                    <div class="featured__img">
                        <img src="<?= e(asset_url('images/jap_bags.png')) ?>" alt="Lost in Braj Lotus Tote Bag" loading="lazy" width="800" height="800">
                    </div>
                    <div class="featured__panel">
                        <h2 class="featured__title">Lost in Braj Lotus Tote Bag</h2>
                        <div class="featured__price">
                            <span class="price__now">Rs. 499.00</span>
                            <span class="price__was">Rs. 999.00</span>
                        </div>

                        <div class="featured__offers">
                            <div class="offer">
                                <div class="offer__badge">Save 5%</div>
                                <div class="offer__title">Buy 2</div>
                                <div class="offer__sub">Great value pack</div>
                            </div>
                            <div class="offer offer--popular">
                                <div class="offer__badge">Save 10%</div>
                                <div class="offer__title">Buy 3</div>
                                <div class="offer__sub">Most popular choice</div>
                            </div>
                        </div>

                        <div class="featured__cta">
                            <div class="qty" aria-label="Quantity">
                                <button type="button" class="qty__btn" data-qty="-1">−</button>
                                <input class="qty__input" type="number" min="1" value="1" aria-label="Quantity input">
                                <button type="button" class="qty__btn" data-qty="1">+</button>
                            </div>
                            <button type="button" class="btn btn--primary">Add to cart</button>
                            <button type="button" class="btn btn--dark">Buy it now</button>
                        </div>

                        <p class="featured__note">
                            This item is a deferred, subscription, or recurring purchase. By continuing, I agree to the cancellation policy and authorize you to charge my payment method at the prices, frequency and dates listed on this page until my order is fulfilled or I cancel, if permitted.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section section--why" aria-label="Why choose us">
            <div class="container">
                <div class="why">
                    <div class="why__copy">
                        <h2 class="why__title">Why Choose Us?</h2>
                        <p>
                            With a <strong>young and spiritual mindset</strong>, we are a devotee family dedicated to spreading
                            <strong>Krishna consciousness</strong> in every village and town,
                        </p>
                        <p>
                            Guided by <strong>Srila Prabhupada’s teachings</strong>, we pour our heart into creating products that reflect purity, care, and authenticity
                            so you can trust that what you receive is made with sincerity, quality, and spiritual consciousness.
                        </p>
                        <a class="btn btn--outline" href="<?= e(page_url('collections/premium-japa-bag.php')) ?>">View Products</a>
                    </div>
                    <div class="why__img">
                        <img src="<?= e(asset_url('images/velvet_jap_bags.png')) ?>" alt="Why choose us" loading="lazy" width="900" height="560">
                    </div>
                </div>
            </div>
        </section>

        <section class="section section--muted" aria-label="Customer reviews">
            <div class="container">
                <div class="reviews">
                    <div class="reviews__header">
                        <h2 class="section__title">Customer Say!</h2>
                        <p class="section__sub">Customers love our products and we always strive to please them all.</p>
                    </div>

                    <div class="review-card is-active">
                        <div class="review-card__tag">Superb</div>
                        <div class="review-card__stars" aria-label="5 out of 5 stars">★★★★★</div>
                        <div class="review-card__text">
                            Lightweight, well-made, and easy to carry. Perfect for daily use during japa. Worth the price.
                        </div>
                        <div class="review-card__name">Pooja Verma</div>
                    </div>
                </div>
            </div>
        </section>
    </main>
