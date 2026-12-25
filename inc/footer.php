<?php
/**
 * Footer, overlays (menu, search, account, offer, cart, wishlist, quick view), mobile bottom bar, scripts.
 * WordPress equivalent: footer.php + WooCommerce fragments for the cart drawer.
 */
$jsProducts = array();
foreach ($KS_PRODUCTS as $p) {
	$jsProducts[$p['id']] = array('id' => $p['id'], 'name' => $p['name'], 'slug' => $p['slug'], 'img' => ks_img($p['img']), 'bg' => $p['bg'], 'short' => $p['short'], 'variants' => $p['variants'], 'url' => ks_url('product.php?p=' . $p['slug']));
}
?>
<section class="ks-news" aria-labelledby="news-h">
	<div class="wrap ks-news__in">
		<div>
			<span class="eyebrow eyebrow--gold">The Khandaan Kitchen Letter</span>
			<h2 id="news-h" class="h2">Recipes, kitchen tips and offers, once a month.</h2>
		</div>
		<form class="ks-news__form" data-fake-form="Thanks! You're on the list (prototype — nothing was sent).">
			<label class="sr" for="news-email">Email address</label>
			<input id="news-email" type="email" required placeholder="Your email address" autocomplete="email">
			<button class="btn btn--saffron" type="submit">Subscribe</button>
			<p class="ks-fine">No spam. Unsubscribe anytime.</p>
		</form>
	</div>
</section>

<footer class="ks-footer">
	<p class="wrap ks-footer__big" aria-hidden="true">For every Indian kitchen.</p>
	<div class="wrap ks-footer__grid">
		<div class="ks-footer__brand">
			<a class="ks-logo ks-logo--light" href="<?php echo ks_url('index.php'); ?>" aria-label="KS Khandaan home">
<img class="ks-logo__img" src="<?php echo ks_img('brand/logo-khandaan.png'); ?>" alt="KS Khandaan — Healthy for all Generations" width="888" height="552">
			</a>
			<p>Premium saffron, fragrant basmati and everyday Indian spices — bringing the flavours of a royal Indian kitchen to homes across India.</p>
			<ul class="ks-social" aria-label="Social media">
				<li><a href="<?php echo ks_e($KS_SITE['social']['instagram']); ?>" aria-label="Instagram"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a></li>
				<li><a href="<?php echo ks_e($KS_SITE['social']['facebook']); ?>" aria-label="Facebook"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M14 8h3V4h-3c-2.8 0-4 1.8-4 4.5V11H7v4h3v6h4v-6h3l1-4h-4V8.8c0-.5.4-.8 1-.8z"/></svg></a></li>
				<li><a href="<?php echo ks_e($KS_SITE['social']['youtube']); ?>" aria-label="YouTube"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M22 8.2a3 3 0 0 0-2.1-2.1C18 5.6 12 5.6 12 5.6s-6 0-7.9.5A3 3 0 0 0 2 8.2 31 31 0 0 0 1.6 12 31 31 0 0 0 2 15.8a3 3 0 0 0 2.1 2.1c1.9.5 7.9.5 7.9.5s6 0 7.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .4-3.8 31 31 0 0 0-.4-3.8zM10 15V9l5.2 3z"/></svg></a></li>
			</ul>
		</div>
		<nav aria-label="Shop">
			<h3>Shop</h3>
			<?php foreach ($KS_CATS as $slug => $c) : ?><a href="<?php echo ks_url('shop.php?cat=' . $slug); ?>"><?php echo ks_e($c['name']); ?></a><?php endforeach; ?>
			<a href="<?php echo ks_url('shop.php'); ?>">All products</a>
		</nav>
		<nav aria-label="Customer care">
			<h3>Customer care</h3>
			<a href="#" data-open="account">My Account</a>
			<a href="<?php echo ks_url('page.php?p=track-order'); ?>">Track Order</a>
			<a href="<?php echo ks_url('page.php?p=shipping-policy'); ?>">Shipping Policy</a>
			<a href="<?php echo ks_url('page.php?p=refund-policy'); ?>">Return &amp; Refund Policy</a>
			<a href="<?php echo ks_url('page.php?p=faq'); ?>">FAQ</a>
		</nav>
		<nav aria-label="Company">
			<h3>Company</h3>
			<a href="<?php echo ks_url('index.php#story'); ?>">Our Story</a>
			<a href="<?php echo ks_url('index.php#recipes'); ?>">Recipes &amp; Blog</a>
			<a href="<?php echo ks_url('page.php?p=contact'); ?>">Contact Us</a>
			<a href="<?php echo ks_url('page.php?p=privacy-policy'); ?>">Privacy Policy</a>
			<a href="<?php echo ks_url('page.php?p=terms'); ?>">Terms &amp; Conditions</a>
		</nav>
		<div class="ks-footer__contact">
			<h3>Get in touch</h3>
			<!-- Business details are filled from verified brand data (Customizer → Business). -->
			<p><?php echo ks_icon('chat', 16); ?> WhatsApp: <em class="ks-tbd">to be added</em></p>
			<p><?php echo ks_icon('user', 16); ?> Email: <em class="ks-tbd">to be added</em></p>
			<p><?php echo ks_icon('pin', 16); ?> Address: <em class="ks-tbd">to be added</em></p>
			<p class="ks-fine">FSSAI Lic. No.: <em class="ks-tbd">to be added</em></p>
		</div>
	</div>
	<div class="wrap ks-footer__base">
		<ul class="ks-pay" aria-label="Payment methods accepted">
			<li title="UPI"><span class="ks-sr">UPI</span><svg viewBox="0 0 64 28" aria-hidden="true"><text x="2" y="21" font-family="Arial,Helvetica,sans-serif" font-size="19" font-weight="700" font-style="italic" fill="#5F6368" letter-spacing="-.5">UPI</text><path d="M44 4l9 10-9 10z" fill="#F58220"/><path d="M51 4l9 10-9 10z" fill="#097939"/></svg></li><li title="Visa"><span class="ks-sr">Visa</span><svg viewBox="0 0 64 28" aria-hidden="true"><text x="32" y="21" text-anchor="middle" font-family="Arial Black,Arial,Helvetica,sans-serif" font-size="19" font-weight="900" font-style="italic" fill="#1A1F71" letter-spacing="-.5">VISA</text></svg></li><li title="Mastercard"><span class="ks-sr">Mastercard</span><svg viewBox="0 0 64 28" aria-hidden="true"><circle cx="25" cy="14" r="11" fill="#EB001B"/><circle cx="39" cy="14" r="11" fill="#F79E1B"/><path d="M32 5.5a11 11 0 0 1 0 17 11 11 0 0 1 0-17z" fill="#FF5F00"/></svg></li><li title="RuPay"><span class="ks-sr">RuPay</span><svg viewBox="0 0 64 28" aria-hidden="true"><text x="2" y="20" font-family="Arial,Helvetica,sans-serif" font-size="16" font-weight="700" font-style="italic" fill="#1B3F8F" letter-spacing="-.4">RuPay</text><path d="M52 6l8 8-8 8z" fill="#097939"/><path d="M48 6l8 8-8 8z" fill="#F58220"/></svg></li><li title="Net banking"><span class="ks-sr">Net banking</span><svg viewBox="0 0 64 28" aria-hidden="true"><g fill="#2A1512"><path d="M4 11L14 5l10 6z"/><rect x="5" y="12" width="18" height="2" rx=".5"/><rect x="6.5" y="15" width="2.4" height="6"/><rect x="12.8" y="15" width="2.4" height="6"/><rect x="19.1" y="15" width="2.4" height="6"/><rect x="4.5" y="22" width="19" height="2.2" rx=".5"/></g><text x="28" y="13" font-family="Arial,Helvetica,sans-serif" font-size="8.5" font-weight="700" fill="#2A1512">Net</text><text x="28" y="23" font-family="Arial,Helvetica,sans-serif" font-size="8.5" font-weight="700" fill="#2A1512">banking</text></svg></li><li title="Cash on delivery"><span class="ks-sr">Cash on delivery</span><svg viewBox="0 0 64 28" aria-hidden="true"><rect x="3" y="7" width="24" height="14" rx="2" fill="#2F8A4A"/><circle cx="15" cy="14" r="4" fill="#BFE6C8"/><rect x="5.5" y="9.5" width="19" height="9" rx="1" fill="none" stroke="#BFE6C8" stroke-width=".8"/><text x="31" y="19.5" font-family="Arial,Helvetica,sans-serif" font-size="13" font-weight="700" fill="#2A1512">COD</text></svg></li>
		</ul>
		<img class="ks-footer__ksf" src="<?php echo ks_img('brand/logo-ksfoods.png'); ?>" alt="KS Foods" width="861" height="359" loading="lazy">
		<p>© <?php echo date('Y'); ?> KS Khandaan. All rights reserved.</p>
	</div>
</footer>

<!-- Mobile bottom navigation -->
<nav class="ks-bottombar" aria-label="Quick links">
	<a href="<?php echo ks_url('index.php'); ?>"<?php echo $current === 'home' ? ' aria-current="page"' : ''; ?>><?php echo ks_icon('home', 20); ?><span>Home</span></a>
	<a href="<?php echo ks_url('shop.php'); ?>"<?php echo $current === 'shop' ? ' aria-current="page"' : ''; ?>><?php echo ks_icon('grid', 20); ?><span>Shop</span></a>
	<button type="button" data-open="search"><?php echo ks_icon('search', 20); ?><span>Search</span></button>
	<button type="button" data-open="account"><?php echo ks_icon('user', 20); ?><span>Account</span></button>
	<button type="button" data-open="cart"><?php echo ks_icon('bag', 20); ?><span>Cart <b data-cart-count>0</b></span></button>
</nav>

<div class="ks-scrim" data-scrim hidden></div>

<!-- Mobile menu -->
<aside class="ks-drawer ks-drawer--left" id="menu" aria-label="Menu" aria-hidden="true" data-panel="menu">
	<div class="ks-drawer__head">
		<span class="ks-logo"><img class="ks-logo__img" src="<?php echo ks_img('brand/logo-khandaan.png'); ?>" alt="KS Khandaan — Healthy for all Generations" width="888" height="552"></span>
		<button class="ks-iconbtn" type="button" aria-label="Close menu" data-close><?php echo ks_icon('close'); ?></button>
	</div>
	<nav class="ks-mnav" aria-label="Mobile">
		<div class="ks-mnav__cats">
			<?php foreach ($KS_CATS as $slug => $c) : ?>
			<a href="<?php echo ks_url('shop.php?cat=' . $slug); ?>" class="ks-mnav__cat ks-mega__card--<?php echo $slug; ?>"><img src="<?php echo ks_img($c['img']); ?>" alt="" width="60" height="80" loading="lazy"><span><?php echo ks_e($c['short']); ?></span></a>
			<?php endforeach; ?>
		</div>
		<?php foreach ($nav as $n) : ?><a class="ks-mnav__link" href="<?php echo ks_url($n[2]); ?>"><?php echo ks_e($n[1]); ?> <?php echo ks_icon('chevron', 16); ?></a><?php endforeach; ?>
		<a class="ks-mnav__link" href="<?php echo ks_url('page.php?p=track-order'); ?>">Track Order <?php echo ks_icon('chevron', 16); ?></a>
		<a class="ks-mnav__link" href="<?php echo ks_url('page.php?p=contact'); ?>">Contact <?php echo ks_icon('chevron', 16); ?></a>
	</nav>
</aside>

<!-- Search -->
<div class="ks-search" id="search" role="dialog" aria-modal="true" aria-label="Search products" aria-hidden="true" data-panel="search">
	<div class="wrap">
		<form class="ks-search__bar" action="<?php echo ks_url('shop.php'); ?>" role="search">
			<?php echo ks_icon('search'); ?>
			<label class="sr" for="ks-q">Search products</label>
			<input id="ks-q" name="s" type="search" placeholder="Search “saffron”, “basmati”, “turmeric”…" autocomplete="off" data-search-input>
			<button class="ks-iconbtn" type="button" aria-label="Close search" data-close><?php echo ks_icon('close'); ?></button>
		</form>
		<div class="ks-search__chips" aria-label="Popular searches">
			<span>Popular:</span>
			<button type="button" data-chip="saffron">Saffron</button><button type="button" data-chip="kesar">Kesar</button><button type="button" data-chip="rice kit">Rice kit</button><button type="button" data-chip="basmati">Basmati</button><button type="button" data-chip="turmeric">Turmeric</button>
		</div>
		<ul class="ks-search__results" data-search-results aria-live="polite"></ul>
	</div>
</div>

<!-- Account (login / register) popup — mobile OTP like the reference, plus email -->
<div class="ks-modal" id="account" role="dialog" aria-modal="true" aria-labelledby="acc-h" aria-hidden="true" data-panel="account">
	<div class="ks-modal__box ks-acc">
		<button class="ks-iconbtn ks-modal__x" type="button" aria-label="Close" data-close><?php echo ks_icon('close'); ?></button>
		<div class="ks-acc__art" aria-hidden="true">
			<img src="<?php echo ks_img('photos/crocus-dark.webp'); ?>" alt="" width="679" height="575" loading="lazy">
			<div class="ks-acc__artcopy">
				<span class="eyebrow eyebrow--gold">Welcome to the Khandaan</span>
				<p class="ks-acc__big">Sign in for faster checkout, order tracking &amp; members-only offers.</p>
			</div>
		</div>
		<div class="ks-acc__form">
			<h2 id="acc-h" class="h3">Login or sign up</h2>
			<div class="ks-tabs" role="tablist">
				<button role="tab" aria-selected="true" data-acc-tab="otp">Mobile</button>
				<button role="tab" aria-selected="false" data-acc-tab="email">Email</button>
			</div>
			<form data-acc-step="otp" class="ks-acc__step is-on" novalidate>
				<label class="ks-field">
					<span>Mobile number</span>
					<span class="ks-phone"><b>+91</b><input type="tel" inputmode="numeric" maxlength="10" pattern="[6-9][0-9]{9}" placeholder="10-digit mobile number" autocomplete="tel-national" required data-phone></span>
				</label>
				<button class="btn btn--maroon btn--block" type="submit">Send OTP</button>
				<label class="ks-check"><input type="checkbox" checked> Send me order updates and offers on WhatsApp</label>
			</form>
			<form data-acc-step="code" class="ks-acc__step" novalidate>
				<p class="ks-fine">Enter the 4-digit code sent to <b data-phone-echo></b> <button type="button" class="ks-link" data-acc-back>Change</button></p>
				<div class="ks-otp" data-otp><input inputmode="numeric" maxlength="1" aria-label="Digit 1"><input inputmode="numeric" maxlength="1" aria-label="Digit 2"><input inputmode="numeric" maxlength="1" aria-label="Digit 3"><input inputmode="numeric" maxlength="1" aria-label="Digit 4"></div>
				<button class="btn btn--maroon btn--block" type="submit">Verify &amp; continue</button>
				<p class="ks-fine">Prototype: any 4 digits work. Real OTP is sent by the SMS/WhatsApp provider in production.</p>
			</form>
			<form data-acc-step="email" class="ks-acc__step" novalidate>
				<label class="ks-field"><span>Email</span><input type="email" autocomplete="email" required></label>
				<label class="ks-field"><span>Password</span><input type="password" autocomplete="current-password" required></label>
				<button class="btn btn--maroon btn--block" type="submit">Login</button>
				<p class="ks-fine"><a class="ks-link" href="#">Forgot password?</a> · New here? <a class="ks-link" href="#">Create account</a></p>
			</form>
			<div data-acc-step="done" class="ks-acc__step ks-acc__done">
				<div class="ks-tick" aria-hidden="true"></div>
				<h3 class="h3">You're in!</h3>
				<p>Prototype sign-in complete. In WordPress this opens <b>My Account</b> — orders, addresses, wishlist and tracking.</p>
				<a class="btn btn--saffron btn--block" href="<?php echo ks_url('account.php'); ?>">Go to My Account</a>
			</div>
			<p class="ks-fine ks-acc__legal">By continuing you agree to our <a class="ks-link" href="<?php echo ks_url('page.php?p=terms'); ?>">Terms</a> and <a class="ks-link" href="<?php echo ks_url('page.php?p=privacy-policy'); ?>">Privacy Policy</a>.</p>
		</div>
	</div>
</div>

<!-- First-visit offer popup (shown once per session, after a delay; never on checkout) -->
<div class="ks-modal" id="offer" role="dialog" aria-modal="true" aria-labelledby="offer-h" aria-hidden="true" data-panel="offer">
	<div class="ks-modal__box ks-offer">
		<button class="ks-iconbtn ks-modal__x" type="button" aria-label="Close" data-close><?php echo ks_icon('close'); ?></button>
		<div class="ks-offer__art" aria-hidden="true">
			<img src="<?php echo ks_img('brand/saffron-bottle.webp'); ?>" alt="" width="486" height="1100">
		</div>
		<div class="ks-offer__copy">
			<span class="eyebrow eyebrow--gold">Your first order</span>
			<h2 id="offer-h" class="ks-offer__big"><span>10%</span> off<br><em>a taste of royalty</em></h2>
			<p>Join the Khandaan list and we'll send your welcome code.</p>
			<form class="ks-offer__form" data-fake-form="Your code is KHANDAAN10 — apply it in the cart.">
				<label class="sr" for="offer-email">Email or mobile</label>
				<input id="offer-email" required placeholder="Email or mobile number">
				<button class="btn btn--saffron btn--block" type="submit">Send my code</button>
			</form>
			<button type="button" class="ks-link ks-offer__no" data-close>No thanks</button>
		</div>
	</div>
</div>

<!-- Cart drawer -->
<aside class="ks-drawer ks-drawer--right ks-cart" id="cart" aria-label="Your cart" aria-hidden="true" data-panel="cart">
	<div class="ks-drawer__head">
		<h2 class="h3">Your cart <small data-cart-count-label></small></h2>
		<button class="ks-iconbtn" type="button" aria-label="Close cart" data-close><?php echo ks_icon('close'); ?></button>
	</div>
	<div class="ks-cart__ship" data-ship-meter>
		<p data-ship-text>Add items worth ₹499 for free delivery</p>
		<div class="ks-meter"><i data-ship-bar></i></div>
	</div>
	<ul class="ks-cart__items" data-cart-items></ul>
	<div class="ks-cart__empty" data-cart-empty>
		<img src="<?php echo ks_img('brand/kashmiri-saffron-jar.webp'); ?>" alt="" width="120" height="112">
		<p>Your cart is waiting for something royal.</p>
		<a class="btn btn--saffron" href="<?php echo ks_url('shop.php?cat=saffron'); ?>">Shop saffron</a>
	</div>
	<div class="ks-cart__foot" data-cart-foot>
		<form class="ks-coupon" data-coupon>
			<label class="sr" for="coupon">Coupon code</label>
			<input id="coupon" placeholder="Coupon code (try KHANDAAN10)">
			<button class="btn btn--ghost btn--sm" type="submit">Apply</button>
		</form>
		<dl class="ks-totals">
			<div><dt>Subtotal</dt><dd data-sub>₹0</dd></div>
			<div data-disc-row hidden><dt>Discount</dt><dd data-disc>−₹0</dd></div>
			<div><dt>Delivery</dt><dd data-ship>—</dd></div>
			<div class="is-total"><dt>Total <small>incl. GST</small></dt><dd data-total>₹0</dd></div>
		</dl>
		<a class="btn btn--maroon btn--block" href="<?php echo ks_url('checkout.php'); ?>"><?php echo ks_icon('lock', 18); ?> Checkout securely</a>
		<p class="ks-fine ks-center">UPI · Cards · Net banking · Cash on delivery</p>
	</div>
</aside>

<!-- Wishlist drawer -->
<aside class="ks-drawer ks-drawer--right" id="wishlist" aria-label="Wishlist" aria-hidden="true" data-panel="wishlist">
	<div class="ks-drawer__head">
		<h2 class="h3">Wishlist</h2>
		<button class="ks-iconbtn" type="button" aria-label="Close wishlist" data-close><?php echo ks_icon('close'); ?></button>
	</div>
	<ul class="ks-cart__items" data-wish-items></ul>
	<p class="ks-cart__empty" data-wish-empty>Tap the heart on any product to save it here.</p>
</aside>

<!-- Quick view -->
<div class="ks-modal" id="quickview" role="dialog" aria-modal="true" aria-label="Quick view" aria-hidden="true" data-panel="quickview">
	<div class="ks-modal__box ks-qv" data-qv></div>
</div>

<div class="ks-toast" role="status" aria-live="polite" data-toast></div>

<a class="ks-wa" href="#" aria-label="Chat on WhatsApp (number to be added)"><svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.5 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.1-4.5-3.9-4.7-4.1-.1-.2-1.1-1.5-1.1-2.8s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.9 2.1c.1.2.1.4 0 .5l-.4.6-.4.4c-.1.1-.3.3-.1.6.2.3.8 1.3 1.7 2.1 1.2 1 2.1 1.3 2.4 1.5.3.1.5.1.6-.1l.9-1c.2-.3.4-.2.6-.1l2 1c.3.1.5.2.5.3.1.1.1.6-.1 1.1z"/></svg></a>

<script>window.KS.products=<?php echo json_encode($jsProducts, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;</script>
<script src="<?php echo ks_url('assets/js/ks.js'); ?>?v=19" defer></script>
<?php if (!empty($page['journey'])) : ?>
<script src="<?php echo ks_url('assets/js/vendor/gsap.min.js'); ?>" defer></script>
<script src="<?php echo ks_url('assets/js/vendor/ScrollTrigger.min.js'); ?>" defer></script>
<script src="<?php echo ks_url('assets/js/journey.js'); ?>?v=12" defer></script>
<script src="<?php echo ks_url('assets/js/farm.js'); ?>?v=4" defer></script>
<script src="<?php echo ks_url('assets/js/motion.js'); ?>?v=5" defer></script>
<?php endif; ?>
</body>
</html>
