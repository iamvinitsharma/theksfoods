<?php
/** Single product. WordPress equivalent: woocommerce/single-product.php + content-single-product.php */
require_once __DIR__ . '/inc/data.php';
require_once __DIR__ . '/inc/card.php';
$p = ks_product(isset($_GET['p']) ? $_GET['p'] : 'premium-saffron-kesar');
if (!$p) { http_response_code(404); include __DIR__ . '/404.php'; exit; }
$cat = $KS_CATS[$p['cat']];
$v0 = $p['variants'][0];
$isSaffron = $p['cat'] === 'saffron';
$crumbs = array(array('Home', 'index.php'), array($cat['name'], 'shop.php?cat=' . $p['cat']), array($p['name'], 'product.php?p=' . $p['slug']));
$bc = array('@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => array());
foreach ($crumbs as $i => $c) { $bc['itemListElement'][] = array('@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $KS_SITE['domain'] . '/' . $c[1]); }
// Product schema: in production these values come from WooCommerce (real price, stock, GTIN, reviews).
$offers = array();
foreach ($p['variants'] as $v) {
	$offers[] = array('@type' => 'Offer', 'name' => $v['label'], 'price' => $v['price'], 'priceCurrency' => 'INR', 'availability' => 'https://schema.org/InStock', 'url' => $KS_SITE['domain'] . '/product.php?p=' . $p['slug']);
}
$schema = array(
	'@context' => 'https://schema.org', '@type' => 'Product', 'name' => $p['name'], 'description' => $p['short'],
	'brand' => array('@type' => 'Brand', 'name' => 'KS Khandaan'), 'category' => $cat['name'],
	'image' => array_map(function ($g) use ($KS_SITE) { return $KS_SITE['domain'] . '/assets/img/' . $g; }, $p['gallery']),
	'offers' => $offers,
);
$faq = $isSaffron ? array(
	array('How much saffron should I use?', 'A small pinch of strands is usually enough for a family-sized dish. Bloom them in two to three tablespoons of warm milk or water for 10–15 minutes before adding.'),
	array('Should I crush the strands?', 'You can lightly crush the strands between your fingers or in a mortar before steeping. This helps them release colour and aroma faster.'),
	array('How should I store saffron?', 'Keep it in an airtight container in a cool, dark, dry place. Refer to the pack for the best-before date.'),
	array('Do you deliver across India?', 'Yes — we ship pan-India. Enter your pincode above to see delivery availability for your area.'),
) : array(
	array('How should I store this product?', 'Store in an airtight container in a cool, dry place away from direct sunlight. Refer to the pack for the best-before date.'),
	array('Do you deliver across India?', 'Yes — we ship pan-India. Enter your pincode above to see delivery availability for your area.'),
	array('Can I pay cash on delivery?', 'Cash on delivery will be available at checkout along with UPI, cards and net banking.'),
);
$faqSchema = array('@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(function ($f) { return array('@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $f[1])); }, $faq));
$page = array(
	'title'  => $p['name'] . ' — Buy Online | KS Khandaan',
	'desc'   => $p['short'] . ' Pan-India delivery from KS Khandaan.',
	'path'   => 'product.php?p=' . $p['slug'],
	'class'  => 'is-product',
	'nav'    => $p['cat'],
	'og'     => 'product',
	'schema' => array($bc, $schema, $faqSchema),
);
include __DIR__ . '/inc/header.php';
$related = array_values(array_filter($KS_PRODUCTS, function ($x) use ($p) { return $x['id'] !== $p['id']; }));
usort($related, function ($a, $b) use ($p) { return ($b['cat'] === $p['cat']) - ($a['cat'] === $p['cat']); });
$related = array_slice($related, 0, 4);
$fbt = $isSaffron ? array(ks_product('premium-basmati-rice'), ks_product('saffron-rice-kit')) : array(ks_product('premium-saffron-kesar'), ks_product('premium-basmati-rice'));
?>
<main id="main" class="ks-pdp" data-pdp data-product="<?php echo (int) $p['id']; ?>">
	<div class="wrap">
		<nav class="ks-crumbs ks-crumbs--dark" aria-label="Breadcrumb">
			<?php foreach ($crumbs as $i => $c) : ?><?php if ($i) { echo '<span aria-hidden="true">/</span>'; } ?><a href="<?php echo ks_url($c[1]); ?>"<?php echo $i === 2 ? ' aria-current="page"' : ''; ?>><?php echo ks_e($c[0]); ?></a><?php endforeach; ?>
		</nav>
		<div class="ks-pdp__top">
			<div class="ks-gallery" data-gallery>
				<div class="ks-gallery__main" style="--card:<?php echo ks_e($p['bg']); ?>" data-zoom>
					<img src="<?php echo ks_img($p['gallery'][0]); ?>" alt="<?php echo ks_e($p['name']); ?>" width="600" height="800" data-main>
					<button class="ks-card__wish" type="button" aria-label="Add to wishlist" aria-pressed="false" data-wish="<?php echo (int) $p['id']; ?>"><?php echo ks_icon('heart', 18); ?></button>
				</div>
				<div class="ks-gallery__thumbs" role="list">
					<?php foreach ($p['gallery'] as $i => $g) : ?>
					<button type="button" role="listitem" class="<?php echo $i ? '' : 'is-on'; ?>" data-thumb="<?php echo ks_img($g); ?>" aria-label="Show image <?php echo $i + 1; ?>" style="--card:<?php echo ks_e($p['bg']); ?>"><img src="<?php echo ks_img($g); ?>" alt="" width="90" height="110" loading="lazy"></button>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="ks-pdp__info">
				<span class="eyebrow"><?php echo ks_e($cat['name']); ?> · <span lang="hi"><?php echo ks_e($p['hindi']); ?></span></span>
				<h1 class="ks-pdp__h"><?php echo ks_e($p['name']); ?></h1>
				<p class="ks-fine"><a class="ks-link" href="#reviews">No reviews yet — be the first</a></p>
				<p class="ks-pdp__lead"><?php echo ks_e($p['short']); ?></p>

				<div class="ks-pdp__price">
					<p class="ks-price ks-price--lg"><b data-price-now><?php echo ks_inr($v0['price']); ?></b> <s data-price-mrp><?php echo ks_inr($v0['mrp']); ?></s> <span class="ks-card__off" style="position:static" data-price-off><?php echo ks_off($v0); ?>% off</span></p>
					<p class="ks-fine">MRP inclusive of all taxes</p>
				</div>

				<div class="ks-pdp__opt">
					<span class="ks-pdp__label">Net quantity</span>
					<div class="ks-sizes ks-sizes--lg" role="radiogroup" aria-label="Pack size">
						<?php foreach ($p['variants'] as $i => $v) : ?>
						<button type="button" role="radio" aria-checked="<?php echo $i ? 'false' : 'true'; ?>" data-variant="<?php echo $i; ?>" data-price="<?php echo (int) $v['price']; ?>" data-mrp="<?php echo (int) $v['mrp']; ?>"><strong><?php echo ks_e($v['label']); ?></strong><small><?php echo ks_inr($v['price']); ?></small></button>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="ks-pdp__buy" data-buybar>
					<span class="ks-qty ks-qty--lg"><button type="button" data-step="-1" aria-label="Decrease quantity"><?php echo ks_icon('minus', 16); ?></button><input data-qty-input value="1" inputmode="numeric" aria-label="Quantity"><button type="button" data-step="1" aria-label="Increase quantity"><?php echo ks_icon('plus', 16); ?></button></span>
					<button class="btn btn--maroon btn--lg" type="button" data-add="<?php echo (int) $p['id']; ?>"><?php echo ks_icon('bag', 18); ?> Add to cart</button>
					<button class="btn btn--saffron btn--lg" type="button" data-buynow="<?php echo (int) $p['id']; ?>">Buy now</button>
				</div>

				<form class="ks-pin" data-pin>
					<label for="pin"><?php echo ks_icon('pin', 18); ?> Check delivery</label>
					<div><input id="pin" inputmode="numeric" maxlength="6" placeholder="Enter 6-digit pincode" autocomplete="postal-code"><button class="btn btn--ghost btn--sm" type="submit">Check</button></div>
					<p class="ks-fine" data-pin-out aria-live="polite">Pan-India delivery. Shiprocket serviceability check in production.</p>
				</form>

				<ul class="ks-pdp__assure">
					<li><?php echo ks_icon('truck', 20); ?><span>Pan-India<br>delivery</span></li>
					<li><?php echo ks_icon('shield', 20); ?><span>Secure<br>payments</span></li>
					<li><?php echo ks_icon('box', 20); ?><span>Carefully<br>packed</span></li>
					<li><?php echo ks_icon('chat', 20); ?><span>WhatsApp<br>support</span></li>
				</ul>
			</div>
		</div>

		<div class="ks-pdp__details">
			<div class="ks-acc-list">
				<details open>
					<summary>Description</summary>
					<div><p><?php echo ks_e($p['short']); ?></p><p class="ks-fine ks-note">Full product description will be written from verified brand information.</p></div>
				</details>
				<details>
					<summary>How to use</summary>
					<div><?php if ($isSaffron) : ?><p>Lightly crush a pinch of strands and steep in 2–3 tablespoons of warm milk or water for 10–15 minutes. Add the liquid — strands and all — to biryani, pulao, kheer, kesar milk or sweets towards the end of cooking.</p><?php else : ?><p>Usage instructions will be taken from the pack.</p><?php endif; ?></div>
				</details>
				<details>
					<summary>Ingredients &amp; nutritional information</summary>
					<div>
						<table class="ks-spec">
							<tr><th>Ingredients</th><td><em class="ks-tbd">As printed on pack — to be added</em></td></tr>
							<tr><th>Nutritional information (per 100 g)</th><td><em class="ks-tbd">To be added from the pack label</em></td></tr>
							<tr><th>Allergen information</th><td><em class="ks-tbd">To be added</em></td></tr>
						</table>
					</div>
				</details>
				<details>
					<summary>Storage &amp; shelf life</summary>
					<div><table class="ks-spec"><tr><th>Storage</th><td><em class="ks-tbd">As printed on pack — to be added</em></td></tr><tr><th>Best before</th><td><em class="ks-tbd">To be added</em></td></tr></table></div>
				</details>
				<details>
					<summary>Legal &amp; labelling information</summary>
					<div>
						<table class="ks-spec">
							<tr><th>Brand</th><td>KS Khandaan</td></tr>
							<tr><th>Net quantity</th><td data-netqty><?php echo ks_e($v0['label']); ?></td></tr>
							<tr><th>MRP</th><td><span data-price-mrp><?php echo ks_inr($v0['mrp']); ?></span> (incl. of all taxes)</td></tr>
							<tr><th>FSSAI licence no.</th><td><em class="ks-tbd">To be added</em></td></tr>
							<tr><th>Manufactured / packed by</th><td><em class="ks-tbd">Name &amp; address to be added</em></td></tr>
							<tr><th>Marketed by</th><td><em class="ks-tbd">To be added</em></td></tr>
							<tr><th>Country of origin</th><td><em class="ks-tbd">To be added</em></td></tr>
							<tr><th>Customer care</th><td><em class="ks-tbd">To be added</em></td></tr>
						</table>
					</div>
				</details>
				<details>
					<summary>Delivery &amp; returns</summary>
					<div><p>We deliver across India. Delivery timelines, charges and the return policy will be confirmed in our <a class="ks-link" href="<?php echo ks_url('page.php?p=shipping-policy'); ?>">Shipping Policy</a> and <a class="ks-link" href="<?php echo ks_url('page.php?p=refund-policy'); ?>">Return &amp; Refund Policy</a>.</p></div>
				</details>
			</div>

			<aside class="ks-fbt" aria-labelledby="fbt-h">
				<h2 id="fbt-h" class="h3">Frequently bought together</h2>
				<?php $all = array_merge(array($p), $fbt); $sum = 0; ?>
				<ul>
					<?php foreach ($all as $i => $x) : $sum += $x['variants'][0]['price']; ?>
					<li><span class="ks-ci__img" style="background:<?php echo ks_e($x['bg']); ?>"><img src="<?php echo ks_img($x['img']); ?>" alt="" width="60" height="80"></span><div><strong><?php echo $i ? '' : 'This item: '; ?><?php echo ks_e($x['name']); ?></strong><small><?php echo ks_e($x['variants'][0]['label']); ?> · <?php echo ks_inr($x['variants'][0]['price']); ?></small></div></li>
					<?php endforeach; ?>
				</ul>
				<p class="ks-price"><span class="ks-fine">Total</span> <b><?php echo ks_inr($sum); ?></b></p>
				<button class="btn btn--maroon btn--block" type="button" data-addset="<?php echo implode(',', array_map(function ($x) { return $x['id']; }, $all)); ?>">Add all three to cart</button>
			</aside>
		</div>

		<section class="ks-pdp__sec" aria-labelledby="faq-h">
			<h2 id="faq-h" class="h2">Questions, <em>answered</em></h2>
			<div class="ks-acc-list ks-acc-list--faq">
				<?php foreach ($faq as $i => $f) : ?><details<?php echo $i ? '' : ' open'; ?>><summary><?php echo ks_e($f[0]); ?></summary><div><p><?php echo ks_e($f[1]); ?></p></div></details><?php endforeach; ?>
			</div>
		</section>

		<section class="ks-pdp__sec" id="reviews" aria-labelledby="rv-h">
			<h2 id="rv-h" class="h2">Customer <em>reviews</em></h2>
			<div class="ks-rv">
				<div class="ks-rv__empty">
					<p class="h3">No reviews yet</p>
					<p class="ks-fine">Only customers who bought this product can leave a review (WooCommerce “verified owner” setting). Ratings are never added manually.</p>
				</div>
				<form class="ks-rv__form" data-fake-form="Thanks! In WordPress your review would be held for moderation.">
					<p class="ks-pdp__label">Write a review</p>
					<div class="ks-stars" role="radiogroup" aria-label="Your rating">
						<?php for ($s = 5; $s >= 1; $s--) : ?><input type="radio" name="rating" id="st<?php echo $s; ?>" value="<?php echo $s; ?>" required><label for="st<?php echo $s; ?>" title="<?php echo $s; ?> stars">★</label><?php endfor; ?>
					</div>
					<label class="ks-field"><span>Your review</span><textarea rows="4" required></textarea></label>
					<button class="btn btn--maroon" type="submit">Submit review</button>
				</form>
			</div>
		</section>

		<section class="ks-pdp__sec" aria-labelledby="rel-h">
			<h2 id="rel-h" class="h2">You may <em>also like</em></h2>
			<div class="ks-grid">
				<?php foreach ($related as $r) : ?><div class="ks-grid__cell ks-reveal"><?php echo ks_card($r); ?></div><?php endforeach; ?>
			</div>
		</section>
	</div>

	<!-- Sticky add-to-cart (mobile, and desktop once the main buttons scroll away) -->
	<div class="ks-sticky" data-sticky aria-hidden="true">
		<div class="wrap ks-sticky__in">
			<img src="<?php echo ks_img($p['img']); ?>" alt="" width="40" height="54">
			<div class="ks-sticky__name"><strong><?php echo ks_e($p['name']); ?></strong><span data-price-now><?php echo ks_inr($v0['price']); ?></span></div>
			<button class="btn btn--maroon" type="button" data-add="<?php echo (int) $p['id']; ?>" tabindex="-1">Add to cart</button>
			<button class="btn btn--saffron ks-hide-sm" type="button" data-buynow="<?php echo (int) $p['id']; ?>" tabindex="-1">Buy now</button>
		</div>
	</div>
</main>
<script>
(function () {
	var d = document, g = d.querySelector('[data-gallery]'), main = g.querySelector('[data-main]'), z = g.querySelector('[data-zoom]');
	g.addEventListener('click', function (e) {
		var t = e.target.closest('[data-thumb]'); if (!t) { return; }
		g.querySelectorAll('[data-thumb]').forEach(function (b) { b.classList.toggle('is-on', b === t); });
		main.style.opacity = 0; setTimeout(function () { main.src = t.dataset.thumb; main.style.opacity = 1; }, 180);
		z.classList.toggle('is-photo', !/\.svg(\?|$)|\/(packs|brand)\//.test(t.dataset.thumb));
	});
	d.addEventListener('ks:variant', function (e) { var n = d.querySelector('[data-netqty]'); if (n) { n.textContent = e.detail.querySelector('strong') ? e.detail.querySelector('strong').textContent : e.detail.textContent; } d.querySelectorAll('.ks-sticky [data-price-now]').forEach(function (x) { x.textContent = '₹' + (+e.detail.dataset.price).toLocaleString('en-IN'); }); });
	var pin = d.querySelector('[data-pin]');
	pin.addEventListener('submit', function (e) {
		e.preventDefault();
		var v = pin.querySelector('input').value.trim(), out = pin.querySelector('[data-pin-out]');
		if (!/^[1-9][0-9]{5}$/.test(v)) { out.innerHTML = '<b style="color:#B5140C">Please enter a valid 6-digit pincode.</b>'; return; }
		out.innerHTML = '<b style="color:#2f7a3b">✓ Delivery available to ' + v + '</b> · estimated 3–7 days · COD available <span class="ks-sample">simulated</span>';
	});
	d.addEventListener('click', function (e) {
		var b = e.target.closest('[data-addset]'); if (!b) { return; }
		b.dataset.addset.split(',').forEach(function (id) { window.KS.addToCart(id, 0, 1, b); });
		window.KS.open('cart');
	});
	var sticky = d.querySelector('[data-sticky]'), bar = d.querySelector('[data-buybar]');
	if ('IntersectionObserver' in window) {
		new IntersectionObserver(function (en) { var show = !en[0].isIntersecting && en[0].boundingClientRect.top < 0; sticky.classList.toggle('is-on', show); sticky.setAttribute('aria-hidden', show ? 'false' : 'true'); sticky.querySelectorAll('button').forEach(function (x) { x.tabIndex = show ? 0 : -1; }); }).observe(bar);
	}
})();
</script>
<?php include __DIR__ . '/inc/footer.php'; ?>
