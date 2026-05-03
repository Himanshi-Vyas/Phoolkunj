<?php
declare(strict_types=1);
?>
    <footer class="footer" aria-label="Site footer">
        <section class="footer-hero">
            <div class="footer-hero__bar">
                <div class="footer-hero__title">Welcome to Sakhyavrind</div>
                <div class="footer-hero__headline">Chant with Love. Walk with Kṛṣṇa</div>
                <a class="footer-hero__link" href="<?= e(page_url('collections/premium-japa-bag.php')) ?>">View All Collection</a>
            </div>
        </section>

        <section class="footer-mid">
            <div class="container">
                <div class="footer-mid__grid">
                    <div class="newsletter">
                        <h3 class="newsletter__title">Let’s get in touch</h3>
                        <p class="newsletter__sub">Sign up for our newsletter Now.</p>
                        <form class="newsletter__form" onsubmit="return false">
                            <input type="email" placeholder="Enter your email address" aria-label="Email address">
                            <button type="submit">Subscribe now</button>
                        </form>
                    </div>
                    <div class="footer-mid__img">
                        <img src="<?= e(asset_url('images/jap_bags.png')) ?>" alt="Newsletter" width="600" height="400" loading="lazy">
                    </div>
                </div>
            </div>
        </section>

        <section class="footer-bottom">
            <div class="container">
                <div class="trust">
                    <div class="trust__item">
                        <div class="trust__icon">📦</div>
                        <div class="trust__title">Easy Returns & Replacement</div>
                        <div class="trust__text">Enjoy easy returns and quick replacement for a worry-free shopping experience.</div>
                    </div>
                    <div class="trust__item">
                        <div class="trust__icon">✅</div>
                        <div class="trust__title">Premium Quality Guaranteed</div>
                        <div class="trust__text">Every product goes through strict quality checks to ensure you get only the best.</div>
                    </div>
                    <div class="trust__item">
                        <div class="trust__icon">💬</div>
                        <div class="trust__title">Dedicated Customer Support</div>
                        <div class="trust__text">Our support team is always available to help with orders, returns, or any queries.</div>
                    </div>
                </div>

                <div class="footer-links">
                    <div>
                        <div class="footer-links__title">SAKHYAVRIND</div>
                        <div class="footer-links__text"><strong>Email:</strong> sakhyavrind@gmail.com</div>
                        <div class="footer-links__text"><strong>WhatsApp:</strong> +91 8866405058</div>
                        <div class="footer-links__text">Business Hours: Monday to Saturday, 10 AM – 7 PM (IST)</div>
                    </div>

                    <div>
                        <div class="footer-links__title">SUPPORT</div>
                        <a href="<?= e(page_url('collections/premium-japa-bag.php')) ?>">All Products</a>
                        <a href="#">About Us</a>
                        <a href="#">FAQS</a>
                        <a href="#">Contact Us</a>
                    </div>

                    <div>
                        <div class="footer-links__title">POLICIES</div>
                        <a href="https://sakhyavrind.com/pages/privacy-policy" target="_blank" rel="noreferrer">Privacy Policy</a>
                        <a href="https://sakhyavrind.com/pages/return-refund-policy" target="_blank" rel="noreferrer">Return & Refund Policy</a>
                        <a href="https://sakhyavrind.com/pages/shipping-policy" target="_blank" rel="noreferrer">Shipping & Delivery Policy</a>
                        <a href="https://sakhyavrind.com/pages/terms-and-conditions" target="_blank" rel="noreferrer">Terms and Conditions</a>
                    </div>

                    <div>
                        <div class="footer-links__title">FOLLOW US</div>
                        <div class="footer-links__text">Corporate Office Address: 318, Golden Square, Near D-Mart, Mota Varachha, Surat – 394105, Gujarat, India</div>
                        <div class="social">
                            <a href="#" aria-label="Facebook">f</a>
                            <a href="#" aria-label="Instagram">◎</a>
                            <a href="#" aria-label="YouTube">▶</a>
                        </div>
                    </div>
                </div>

                <div class="copyright">© 2025 -SAKHYAVRIND</div>
            </div>
        </section>
    </footer>

    <a class="fab fab--whatsapp" href="https://wa.me/918866405058" target="_blank" rel="noreferrer" aria-label="WhatsApp chat">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path fill="currentColor" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>
    <button type="button" class="fab fab--top" id="backToTop" aria-label="Back to top">↑</button>

    <script>
        (function () {
            document.getElementById('backToTop')?.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            const slides = Array.from(document.querySelectorAll('.hero__slide'));
            if (slides.length > 1) {
                let i = 0;
                setInterval(function () {
                    slides[i].classList.remove('is-active');
                    i = (i + 1) % slides.length;
                    slides[i].classList.add('is-active');
                }, 5000);
            }

            document.querySelectorAll('.reel').forEach(function (card) {
                const video = card.querySelector('video');
                const btn = card.querySelector('.reel__play');
                if (!video || !btn) return;
                btn.addEventListener('click', function () {
                    if (video.paused) {
                        video.play();
                        btn.textContent = '❚❚';
                    } else {
                        video.pause();
                        btn.textContent = '▶';
                    }
                });
            });

            document.querySelectorAll('.qty__btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const wrap = btn.closest('.qty');
                    const input = wrap ? wrap.querySelector('.qty__input') : null;
                    if (!input) return;
                    const delta = Number(btn.getAttribute('data-qty') || '0');
                    const next = Math.max(1, (Number(input.value) || 1) + delta);
                    input.value = String(next);
                });
            });
        })();
    </script>
<?php if (!empty($extraFooterScripts ?? '')) {
    echo $extraFooterScripts;
} ?>
</body>
</html>
