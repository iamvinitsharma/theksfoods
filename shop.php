<?php
/** Shop + category archive. WordPress equivalent: woocommerce/archive-product.php */
require_once __DIR__ . '/inc/data.php';
require_once __DIR__ . '/inc/card.php';
$cat = isset($_GET['cat']) && isset($KS_CATS[$_GET['cat']]) ? $_GET['cat'] : '';
$q = isset($_GET['s']) ? trim($_GET['s']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'featured';
$list = array_values(array_filter($KS_PRODUCTS, function ($p) use ($cat, $q) {
	if ($cat && $p['cat'] !== $cat) { return false; }
	if ($q !== '') {
		$alias = array('kesar' => 'saffron', 'haldi' => 'turmeric', 'mirch' => 'chilli', 'jeera' => 'cumin', 'chawal' => 'basmati');
		$qq = strtolower(isset($alias[strtolower($q)]) ? $alias[strtolower($q)] : $q);
		return strpos(strtolower($p['name'] . ' ' . $p['short'] . ' ' . $p['slug']), $qq) !== false;
	}
	return true;
}));
if ($sort === 'price-asc') { usort($list, function ($a, $b) { return ks_from_price($a) - ks_from_price($b); }); }
if ($sort === 'price-desc') { usort($list, function ($a, $b) { return ks_from_price($b) - ks_from_price($a); }); }


/* Filter tags for each product: type, price band and pack-size bands (read from the variant labels). */
function ks_ftags($p) {
	if ($p['cat'] === 'combos') { $type = 'combo'; }
	elseif ($p['cat'] === 'spices') { $type = preg_match('/powder|masala/i', $p['name']) ? 'ground' : 'whole'; }
	elseif ($p['cat'] === 'saffron') { $type = 'whole'; }
	else { $type = 'rice'; }
	$sizes = array();
	foreach ($p['variants'] as $v) {
		if (!preg_match('/^(\d+(?:\.\d+)?)\s*(g|kg)\b/i', $v['label'], $m)) { continue; }
		$g = (float) $m[1] * (strtolower($m[2]) === 'kg' ? 1000 : 1);
		$sizes[] = $g <= 50 ? 'small' : ($g <= 100 ? '100' : ($g < 1000 ? 'mid' : 'kg'));
	}
	return array('type' => $type, 'price' => ks_from_price($p), 'size' => implode(' ', array_unique($sizes)));
}

$intro = array(
	''         => array('Shop all', 'The KS Khandaan pantry', 'Premium saffron, a ready-to-cook saffron rice kit, fragrant basmati and everyday Indian spices — delivered across India.'),
	'saffron'  => array('Premium Saffron · केसर', 'Buy premium saffron (kesar) online', 'Deep-red saffron threads for biryani, kheer, kesar milk and festive sweets. A few strands are enough to colour and perfume a whole dish.'),
	'rice-kit' => array('Saffron Rice Kit', 'Saffron Rice Kit', 'Basmati, saffron and whole spices portioned together for one pot of fragrant, golden saffron rice.'),
	'basmati'  => array('Premium Basmati Rice · बासमती', 'Buy premium basmati rice online', 'Long, slender basmati grains that cook up separate and aromatic — for biryani, pulao and everyday meals.'),
	'spices'   => array('Indian Spices · मसाले', 'Indian spices online', 'Turmeric powder, red chilli powder and kitchen essentials to bring colour and warmth to everyday cooking.'),
);
$in = $intro[$cat];
$h1 = $q !== '' ? 'Search results for “' . $q . '”' : $in[1];
$crumbs = array(array('Home', 'index.php'), array('Shop', 'shop.php'));
if ($cat) { $crumbs[] = array($KS_CATS[$cat]['name'], 'shop.php?cat=' . $cat); }
$bc = array('@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => array());
foreach ($crumbs as $i => $c) { $bc['itemListElement'][] = array('@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $KS_SITE['domain'] . '/' . $c[1]); }
$page = array(
	'title'  => ($q !== '' ? 'Search: ' . $q : ($cat ? $KS_CATS[$cat]['name'] . ' — Buy Online in India' : 'Shop Saffron, Basmati Rice & Indian Spices')) . ' | KS Khandaan',
	'desc'   => $in[2],
	'path'   => 'shop.php' . ($cat ? '?cat=' . $cat : ''),
	'class'  => 'is-shop',
	'nav'    => $cat ? $cat : 'shop',
	'schema' => array($bc),
);
include __DIR__ . '/inc/header.php';
?>
<main id="main">
	<section class="ks-pagehead ks-pagehead--<?php echo $cat ? $cat : 'all'; ?><?php echo $cat === 'spices' ? ' ks-pagehead--photo' : ''; ?>">
		<?php if ($cat === 'spices') : ?><img class="ks-pagehead__photo" src="<?php echo ks_img('photos/spoons-silver.webp'); ?>" alt="" width="1024" height="617"><?php endif; ?>
		<div class="wrap ks-pagehead__in">
			<nav class="ks-crumbs" aria-label="Breadcrumb">
				<?php foreach ($crumbs as $i => $c) : ?><?php if ($i) { echo '<span aria-hidden="true">/</span>'; } ?><a href="<?php echo ks_url($c[1]); ?>"<?php echo $i === count($crumbs) - 1 ? ' aria-current="page"' : ''; ?>><?php echo ks_e($c[0]); ?></a><?php endforeach; ?>
			</nav>
			<span class="eyebrow eyebrow--gold"><?php echo ks_e($in[0]); ?></span>
			<h1 class="ks-pagehead__h"><?php echo ks_e($h1); ?></h1>
			<p class="ks-lead"><?php echo ks_e($in[2]); ?></p>
			<?php if (!$cat && !$q) : ?><div class="ks-pagehead__trio" aria-hidden="true"><img src="<?php echo ks_img('packs/basmati.webp'); ?>" alt="" width="300" height="400"><img src="<?php echo ks_img('packs/rice-kit.webp'); ?>" alt="" width="300" height="400"><img src="<?php echo ks_img('packs/turmeric.webp'); ?>" alt="" width="300" height="400"></div><?php endif; ?>
			<?php if ($cat && $cat !== 'spices') : ?><img class="ks-pagehead__pack" src="<?php echo ks_img($KS_CATS[$cat]['img']); ?>" alt="" width="300" height="400"><?php endif; ?>
		</div>
	</section>

	<section class="ks-shop wrap">
		<div class="ks-shop__bar">
			<div class="ks-shop__left">
				<button type="button" class="ks-filterbtn" data-filter-open aria-haspopup="dialog" aria-controls="ks-filter"><?php echo ks_icon('filter', 20); ?> Filter <span class="ks-filterbtn__n" data-filter-badge hidden>0</span></button>
				<p class="ks-shop__count"><span data-filter-count><?php echo count($list); ?></span> products</p>
			</div>
			<div class="ks-filterchips" role="list" aria-label="Categories">
				<a role="listitem" class="ks-chip<?php echo !$cat ? ' is-on' : ''; ?>" href="<?php echo ks_url('shop.php'); ?>">All</a>
				<?php foreach ($KS_CATS as $slug => $c) : ?><a role="listitem" class="ks-chip<?php echo $cat === $slug ? ' is-on' : ''; ?>" href="<?php echo ks_url('shop.php?cat=' . $slug); ?>"><?php echo ks_e($c['short']); ?></a><?php endforeach; ?>
			</div>
			<form class="ks-sort" method="get">
				<?php if ($cat) : ?><input type="hidden" name="cat" value="<?php echo ks_e($cat); ?>"><?php endif; ?>
				<?php if ($q !== '') : ?><input type="hidden" name="s" value="<?php echo ks_e($q); ?>"><?php endif; ?>
				<label for="sort" class="ks-fine">Sort by</label>
				<select id="sort" name="sort" onchange="this.form.submit()">
					<option value="featured"<?php echo $sort === 'featured' ? ' selected' : ''; ?>>Featured</option>
					<option value="price-asc"<?php echo $sort === 'price-asc' ? ' selected' : ''; ?>>Price: low to high</option>
					<option value="price-desc"<?php echo $sort === 'price-desc' ? ' selected' : ''; ?>>Price: high to low</option>
				</select>
			</form>
		</div>
		<p class="ks-filter__active" data-filter-active hidden></p>
		<?php if ($list) : ?>
		<div class="ks-grid">
			<?php foreach ($list as $p) : $t = ks_ftags($p); ?><div class="ks-grid__cell ks-reveal" data-f-cat="<?php echo ks_e($p['cat']); ?>" data-f-type="<?php echo $t['type']; ?>" data-f-price="<?php echo (int) $t['price']; ?>" data-f-size="<?php echo $t['size']; ?>"><?php echo ks_card($p); ?></div><?php endforeach; ?>
		</div>
		<div class="ks-emptystate" data-filter-empty hidden>
			<h2 class="h3">No products match these filters</h2>
			<p class="ks-fine">Remove a filter or clear them all to see more.</p>
			<button type="button" class="btn btn--maroon" data-filter-clear>Clear all filters</button>
		</div>
		<?php else : ?>
		<div class="ks-emptystate">
			<img src="<?php echo ks_img('brand/kashmiri-saffron-jar.webp'); ?>" alt="" width="136" height="127">
			<h2 class="h3">Nothing matched that search</h2>
			<p class="ks-fine">Try “saffron”, “basmati”, “turmeric” or browse all products.</p>
			<a class="btn btn--maroon" href="<?php echo ks_url('shop.php'); ?>">Browse all products</a>
		</div>
		<?php endif; ?>

		<?php if ($cat === 'saffron') : ?>
		<article class="ks-seo">
			<h2 class="h3">Buying saffron online in India — what to look for</h2>
			<div class="ks-seo__cols">
				<div>
					<h3>Colour and form</h3>
					<p>Good saffron is sold as whole threads (stigmas) that are deep red, sometimes with a little lighter colour at the base. Whole threads make it easier to see what you are buying than powder.</p>
					<h3>How much to use</h3>
					<p>Saffron is potent. A small pinch of strands, bloomed in a few spoons of warm milk or water, is usually enough to colour and perfume a family-sized pot of rice or kheer.</p>
				</div>
				<div>
					<h3>How to store it</h3>
					<p>Keep saffron in an airtight container away from light, heat and moisture. Check the pack for the best-before date and storage instructions.</p>
					<h3>Saffron price in India</h3>
					<p>Saffron is sold by the gram and is one of the costliest spices because each flower yields only three stigmas, picked by hand. Compare pack weight and price per gram when shopping.</p>
				</div>
			</div>
		</article>
		<?php endif; ?>
	</section>
</main>
<?php
$fc = array('cat' => array(), 'type' => array(), 'size' => array());
foreach ($list as $p) { $t = ks_ftags($p); $fc['cat'][$p['cat']] = 1; $fc['type'][$t['type']] = 1; foreach (array_filter(explode(' ', $t['size'])) as $z) { $fc['size'][$z] = 1; } }
$types = array('whole' => 'Whole spices & threads', 'ground' => 'Ground spices & masalas', 'combo' => 'Combos', 'rice' => 'Rice & rice kit');
$sizes = array('small' => 'Up to 50 g', '100' => '100 g', 'mid' => '200 – 500 g', 'kg' => '1 kg and above');
$prices = array('0-99' => 'Under ₹100', '100-299' => '₹100 – ₹299', '300-599' => '₹300 – ₹599', '600-99999' => '₹600 and above');
?>
<div class="ks-filter" id="ks-filter" role="dialog" aria-modal="true" aria-labelledby="ks-filter-h" hidden>
	<div class="ks-filter__scrim" data-filter-close></div>
	<form class="ks-filter__panel" data-filter-form>
		<header class="ks-filter__head">
			<h2 id="ks-filter-h">Filter</h2>
			<button type="button" class="ks-filter__x" data-filter-close aria-label="Close filters">&times;</button>
		</header>
		<div class="ks-filter__body">
			<?php if (!$cat && count($fc['cat']) > 1) : ?>
			<fieldset class="ks-filter__group"><legend>Category</legend>
				<?php foreach ($KS_CATS as $slug => $c) : if (empty($fc['cat'][$slug])) { continue; } ?><label class="ks-check"><input type="checkbox" name="cat" value="<?php echo $slug; ?>"><span><?php echo ks_e($c['name']); ?></span></label><?php endforeach; ?>
			</fieldset>
			<?php endif; ?>
			<?php if (count($fc['type']) > 1) : ?>
			<fieldset class="ks-filter__group"><legend>Type</legend>
				<?php foreach ($types as $k => $l) : if (empty($fc['type'][$k])) { continue; } ?><label class="ks-check"><input type="checkbox" name="type" value="<?php echo $k; ?>"><span><?php echo ks_e($l); ?></span></label><?php endforeach; ?>
			</fieldset>
			<?php endif; ?>
			<fieldset class="ks-filter__group"><legend>Price</legend>
				<?php foreach ($prices as $k => $l) : ?><label class="ks-check"><input type="checkbox" name="price" value="<?php echo $k; ?>"><span><?php echo ks_e($l); ?></span></label><?php endforeach; ?>
			</fieldset>
			<?php if (count($fc['size']) > 1) : ?>
			<fieldset class="ks-filter__group"><legend>Pack size</legend>
				<?php foreach ($sizes as $k => $l) : if (empty($fc['size'][$k])) { continue; } ?><label class="ks-check"><input type="checkbox" name="size" value="<?php echo $k; ?>"><span><?php echo ks_e($l); ?></span></label><?php endforeach; ?>
			</fieldset>
			<?php endif; ?>
		</div>
		<footer class="ks-filter__foot">
			<button type="button" class="ks-filter__clear" data-filter-clear>Clear all</button>
			<button type="button" class="btn btn--red ks-filter__show" data-filter-close>Show <span data-filter-count><?php echo count($list); ?></span> products</button>
		</footer>
	</form>
</div>
<script>
(function () {
	var dlg = document.getElementById('ks-filter'); if (!dlg) return;
	var form = dlg.querySelector('[data-filter-form]');
	var cells = [].slice.call(document.querySelectorAll('[data-f-cat]'));
	var opener = document.querySelector('[data-filter-open]');
	var badge = document.querySelector('[data-filter-badge]');
	var empty = document.querySelector('[data-filter-empty]');
	var active = document.querySelector('[data-filter-active]');
	var last;
	function vals(n) { return [].slice.call(form.querySelectorAll('input[name="' + n + '"]:checked')).map(function (i) { return i.value; }); }
	function apply() {
		var c = vals('cat'), t = vals('type'), p = vals('price'), z = vals('size'), shown = 0;
		cells.forEach(function (el) {
			var d = el.dataset, pr = +d.fPrice, sz = (d.fSize || '').split(' ');
			var ok = (!c.length || c.indexOf(d.fCat) > -1) && (!t.length || t.indexOf(d.fType) > -1) &&
				(!p.length || p.some(function (r) { var a = r.split('-'); return pr >= +a[0] && pr <= +a[1]; })) &&
				(!z.length || z.some(function (s) { return sz.indexOf(s) > -1; }));
			el.hidden = !ok; if (ok) shown++;
		});
		document.querySelectorAll('[data-filter-count]').forEach(function (n) { n.textContent = shown; });
		var on = form.querySelectorAll('input:checked');
		badge.hidden = !on.length; badge.textContent = on.length;
		if (empty) empty.hidden = shown > 0;
		active.innerHTML = ''; active.hidden = !on.length;
		[].forEach.call(on, function (i) {
			var b = document.createElement('button'); b.type = 'button'; b.className = 'ks-chip ks-chip--x';
			b.innerHTML = i.nextElementSibling.textContent + ' <span aria-hidden="true">&times;</span>';
			b.setAttribute('aria-label', 'Remove filter: ' + i.nextElementSibling.textContent);
			b.onclick = function () { i.checked = false; apply(); };
			active.appendChild(b);
		});
	}
	function open() { last = document.activeElement; dlg.hidden = false; requestAnimationFrame(function () { dlg.classList.add('is-open'); }); document.documentElement.classList.add('ks-lock'); dlg.querySelector('.ks-filter__x').focus(); }
	function close() { dlg.classList.remove('is-open'); document.documentElement.classList.remove('ks-lock'); setTimeout(function () { dlg.hidden = true; }, 300); if (last) last.focus(); }
	opener.addEventListener('click', open);
	dlg.querySelectorAll('[data-filter-close]').forEach(function (b) { b.addEventListener('click', close); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !dlg.hidden) close(); });
	form.addEventListener('change', apply);
	document.querySelectorAll('[data-filter-clear]').forEach(function (b) { b.addEventListener('click', function () { form.reset(); apply(); }); });
})();
</script>
<?php include __DIR__ . '/inc/footer.php'; ?>
