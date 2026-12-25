<?php
/** Content pages: About, Contact, FAQ, policies, Track Order, Recipes list and single recipe.
 *  WordPress equivalent: page.php / single.php / archive.php — content edited in the block editor. */
require_once __DIR__ . '/inc/data.php';
$slug = isset($_GET['p']) ? $_GET['p'] : 'about';
$pending = '<p class="ks-note">This page is being prepared. Final wording will be added from verified business information before launch.</p>';

$recipes = array(
	'kesar-milk' => array(
		'title' => 'Traditional kesar milk', 'time' => 'PT15M', 'yield' => '2 glasses', 'img' => 'photos/saffron-bowl-wood.webp',
		'intro' => 'Warm, golden and gently perfumed — kesar milk is the simplest way to taste good saffron.',
		'ing' => array('2 cups (500 ml) whole milk', 'A pinch (10–12 strands) of KS Khandaan saffron', '2 tbsp warm milk for blooming', '2–3 tsp sugar, to taste', '2 green cardamom pods, lightly crushed (optional)', 'A few slivered almonds or pistachios (optional)'),
		'steps' => array('Lightly crush the saffron strands and soak them in 2 tbsp warm milk for 10–15 minutes.', 'Bring the rest of the milk to a gentle boil with the cardamom, stirring so it does not catch.', 'Lower the heat, add the sugar and the bloomed saffron with its milk. Simmer for 3–4 minutes until the colour deepens.', 'Pour into glasses, garnish with nuts and a couple of strands, and serve warm.'),
	),
	'saffron-rice' => array(
		'title' => 'Saffron rice', 'time' => 'PT40M', 'yield' => '4 servings', 'img' => 'photos/saffron-rice.webp',
		'intro' => 'Fluffy basmati, layered with bloomed saffron and whole spices — the dish our homepage journey ends with.',
		'ing' => array('1½ cups KS Khandaan premium basmati rice', 'A generous pinch of KS Khandaan saffron', '3 tbsp warm milk', '2 tbsp ghee', '1 bay leaf, 4 green cardamom, 4 cloves, 1 small cinnamon stick', 'Salt to taste', '3 cups water'),
		'steps' => array('Rinse the rice until the water runs clear and soak for 20–30 minutes. Drain.', 'Bloom the saffron in the warm milk for 15 minutes.', 'Heat the ghee, add the whole spices and let them sizzle for 30 seconds. Add the rice and stir gently for a minute.', 'Add the water and salt, bring to a boil, then cover and cook on low until the water is absorbed (about 12–15 minutes).', 'Drizzle the saffron milk over the rice, cover again and rest for 5–10 minutes off the heat. Fluff gently and serve.'),
	),
);

$pages = array(
	'about'           => array('Our Story', 'Rooted in Tradition. Crafted for Today.', '<p class="ks-lead">In Indian homes, recipes are an heirloom. <i>Khandaan</i> means family — and that is the spirit we bring to every pack of saffron, basmati and spice we make.</p>' . $pending),
	'contact'         => array('Contact Us', 'We\'d love to hear from you', '<div class="ks-co__row"><div><h2 class="h3">Customer support</h2><p>WhatsApp: <em class="ks-tbd">to be added</em><br>Email: <em class="ks-tbd">to be added</em><br>Hours: <em class="ks-tbd">to be added</em></p></div><form data-fake-form="Thanks — in production this message goes to the support inbox." class="ks-co__box"><label class="ks-field"><span>Name</span><input required></label><label class="ks-field"><span>Mobile or email</span><input required></label><label class="ks-field"><span>Message</span><textarea rows="4" required></textarea></label><button class="btn btn--maroon">Send message</button></form></div>'),
	'faq'             => array('FAQ', 'Frequently asked questions', ''),
	'shipping-policy' => array('Shipping Policy', 'Shipping Policy', $pending),
	'refund-policy'   => array('Return & Refund Policy', 'Return & Refund Policy', $pending),
	'privacy-policy'  => array('Privacy Policy', 'Privacy Policy', $pending),
	'terms'           => array('Terms & Conditions', 'Terms & Conditions', $pending),
	'track-order'     => array('Track Order', 'Track your order', '<form class="ks-co__box ks-co__row" data-fake-form="Tracking is shown from Shiprocket in production (prototype)."><label class="ks-field"><span>Order ID</span><input required placeholder="#KS123456"></label><label class="ks-field"><span>Billing email or mobile</span><input required></label><button class="btn btn--maroon" style="align-self:end">Track</button></form>'),
	'recipes'         => array('Recipes', 'Recipes & culinary inspiration', ''),
	'recipe'          => array('Recipe', '', ''),
);
if (!isset($pages[$slug])) { http_response_code(404); include __DIR__ . '/404.php'; exit; }
list($label, $h1, $body) = $pages[$slug];
$schema = array();
$r = null;
if ($slug === 'recipe') {
	$rs = isset($_GET['r']) ? $_GET['r'] : '';
	$meta = null; foreach ($KS_RECIPES as $x) { if ($x['slug'] === $rs) { $meta = $x; } }
	if (!$meta) { http_response_code(404); include __DIR__ . '/404.php'; exit; }
	$label = 'Recipe'; $h1 = $meta['title'];
	$r = isset($recipes[$rs]) ? $recipes[$rs] : null;
	if ($r) {
		$schema[] = array('@context' => 'https://schema.org', '@type' => 'Recipe', 'name' => $r['title'], 'description' => $r['intro'], 'image' => $KS_SITE['domain'] . '/assets/img/' . $r['img'], 'totalTime' => $r['time'], 'recipeYield' => $r['yield'], 'recipeCuisine' => 'Indian', 'author' => array('@type' => 'Organization', 'name' => 'KS Khandaan'), 'recipeIngredient' => $r['ing'], 'recipeInstructions' => array_map(function ($s) { return array('@type' => 'HowToStep', 'text' => $s); }, $r['steps']));
	}
}
$faq = array(
	array('Do you deliver across India?', 'Yes. We ship pan-India. You can check delivery availability for your pincode on any product page.'),
	array('Which payment methods do you accept?', 'UPI, debit and credit cards, net banking and cash on delivery.'),
	array('How do I use saffron?', 'Lightly crush a pinch of strands and steep them in 2–3 tablespoons of warm milk or water for 10–15 minutes, then add to your dish.'),
	array('How do I track my order?', 'Use the Track Order page or the link in your order confirmation message.'),
	array('Can I return a product?', 'Please see our Return & Refund Policy for eligibility and timelines.'),
);
if ($slug === 'faq') {
	$schema[] = array('@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(function ($f) { return array('@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $f[1])); }, $faq));
}
$page = array('title' => $h1 . ' | KS Khandaan', 'desc' => $label . ' — KS Khandaan premium saffron, basmati rice and Indian spices.', 'path' => 'page.php?p=' . $slug, 'class' => 'is-page', 'nav' => $slug === 'about' ? 'story' : '', 'schema' => $schema, 'og' => $slug === 'recipe' ? 'article' : 'website');
include __DIR__ . '/inc/header.php';
?>
<main id="main">
	<section class="ks-pagehead ks-pagehead--slim">
		<div class="wrap ks-pagehead__in">
			<nav class="ks-crumbs" aria-label="Breadcrumb"><a href="<?php echo ks_url('index.php'); ?>">Home</a><span aria-hidden="true">/</span><?php if ($slug === 'recipe') : ?><a href="<?php echo ks_url('page.php?p=recipes'); ?>">Recipes</a><span aria-hidden="true">/</span><?php endif; ?><a aria-current="page" href="#"><?php echo ks_e($label); ?></a></nav>
			<h1 class="ks-pagehead__h"><?php echo ks_e($h1); ?></h1>
		</div>
	</section>
	<div class="wrap ks-prose">
		<?php if ($slug === 'faq') : ?>
			<div class="ks-acc-list ks-acc-list--faq"><?php foreach ($faq as $i => $f) : ?><details<?php echo $i ? '' : ' open'; ?>><summary><?php echo ks_e($f[0]); ?></summary><div><p><?php echo ks_e($f[1]); ?></p></div></details><?php endforeach; ?></div>
		<?php elseif ($slug === 'recipes') : ?>
			<div class="ks-recipes__rail ks-recipes__rail--page">
				<?php foreach ($KS_RECIPES as $x) : ?><a class="ks-recipe" href="<?php echo ks_url('page.php?p=recipe&r=' . $x['slug']); ?>"><span class="ks-recipe__img"><img src="<?php echo ks_img($x['img']); ?>" alt="" loading="lazy" width="600" height="400"></span><span class="ks-recipe__meta"><span class="eyebrow"><?php echo ks_e($x['kicker']); ?></span> · <?php echo ks_e($x['time']); ?></span><strong><?php echo ks_e($x['title']); ?></strong></a><?php endforeach; ?>
			</div>
		<?php elseif ($slug === 'recipe') : ?>
			<?php if ($r) : ?>
			<article class="ks-recipepage">
				<img class="ks-recipepage__img" src="<?php echo ks_img($r['img']); ?>" alt="<?php echo ks_e($r['title']); ?>" width="679" height="575">
				<p class="ks-lead"><?php echo ks_e($r['intro']); ?></p>
				<p class="ks-fine">Serves: <?php echo ks_e($r['yield']); ?></p>
				<div class="ks-recipepage__cols">
					<div><h2 class="h3">Ingredients</h2><ul class="ks-ticks"><?php foreach ($r['ing'] as $i) : ?><li><?php echo ks_e($i); ?></li><?php endforeach; ?></ul>
						<a class="btn btn--saffron" href="<?php echo ks_url('product.php?p=premium-saffron-kesar'); ?>">Shop the saffron</a></div>
					<div><h2 class="h3">Method</h2><ol class="ks-steps ks-steps--light"><?php foreach ($r['steps'] as $k => $s) : ?><li><b><?php echo str_pad($k + 1, 2, '0', STR_PAD_LEFT); ?></b><div><span><?php echo ks_e($s); ?></span></div></li><?php endforeach; ?></ol></div>
				</div>
			</article>
			<?php else : ?>
			<?php echo $pending; ?>
			<?php endif; ?>
		<?php else : ?>
			<?php echo $body; ?>
		<?php endif; ?>
	</div>
</main>
<?php include __DIR__ . '/inc/footer.php'; ?>
