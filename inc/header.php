<?php
/**
 * Shared <head>, announcement bar and site header.
 * Pages set $page = array('title','desc','path','class','schema'=>array()) before including.
 * WordPress equivalent: header.php (+ wp_head(), nav menus, Customizer for the announcement bar).
 */
require_once __DIR__ . '/data.php';
$page = isset($page) ? $page : array();
$title = isset($page['title']) ? $page['title'] : 'KS Khandaan — Premium Saffron, Basmati Rice & Indian Spices';
$desc  = isset($page['desc']) ? $page['desc'] : 'Buy premium saffron (kesar) online in India from KS Khandaan, along with a saffron rice kit, premium basmati rice and Indian spices. Pan-India delivery.';
$canon = $KS_SITE['domain'] . '/' . (isset($page['path']) ? ltrim($page['path'], '/') : '');
$bodyc = isset($page['class']) ? $page['class'] : '';
$current = isset($page['nav']) ? $page['nav'] : '';
$nav = array(
	array('home', 'Home', 'index.php'),
	array('shop', 'Shop', 'shop.php'),
	array('saffron', 'Saffron', 'shop.php?cat=saffron'),
	array('rice-kit', 'Saffron Rice Kit', 'shop.php?cat=rice-kit'),
	array('basmati', 'Basmati Rice', 'shop.php?cat=basmati'),
	array('spices', 'Spices', 'shop.php?cat=spices'),
	array('story', 'Our Story', 'index.php#story'),
);
$org = array(
	'@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'KS Khandaan',
	'url' => $KS_SITE['domain'] . '/', 'logo' => $KS_SITE['domain'] . '/assets/img/brand/logo-khandaan.png',
);
$site = array(
	'@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'KS Khandaan', 'url' => $KS_SITE['domain'] . '/',
	'potentialAction' => array('@type' => 'SearchAction', 'target' => $KS_SITE['domain'] . '/shop.php?s={search_term_string}', 'query-input' => 'required name=search_term_string'),
);
$schemas = array_merge(array($org, $site), isset($page['schema']) ? $page['schema'] : array());
?><!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?php echo ks_e($title); ?></title>
<meta name="description" content="<?php echo ks_e($desc); ?>">
<link rel="canonical" href="<?php echo ks_e($canon); ?>">
<meta name="robots" content="noindex, nofollow"><!-- prototype: remove on launch -->
<meta name="theme-color" content="#B3141C">
<meta property="og:type" content="<?php echo isset($page['og']) ? ks_e($page['og']) : 'website'; ?>">
<meta property="og:site_name" content="KS Khandaan">
<meta property="og:title" content="<?php echo ks_e($title); ?>">
<meta property="og:description" content="<?php echo ks_e($desc); ?>">
<meta property="og:url" content="<?php echo ks_e($canon); ?>">
<meta property="og:image" content="<?php echo ks_e($KS_SITE['domain'] . '/assets/img/photos/saffron-plate.webp'); ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://api.fontshare.com" crossorigin>
<link rel="stylesheet" href="https://api.fontshare.com/v2/css?f[]=switzer@400,500,600&display=swap">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500&family=Lilita+One&family=Space+Grotesk:wght@400;500;600;700&family=Rozha+One&display=swap">
<link rel="stylesheet" href="<?php echo ks_url('assets/css/ks.css'); ?>?v=77">
<?php if (!empty($page['preload'])) : ?><link rel="preload" as="image" href="<?php echo ks_e($page['preload']); ?>"><?php endif; ?>
<?php foreach ($schemas as $s) : ?>
<script type="application/ld+json"><?php echo json_encode($s, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
<?php endforeach; ?>
<script>document.documentElement.classList.add('js');window.KS={base:<?php echo json_encode(ks_url('')); ?>};</script>
</head>
<body class="<?php echo ks_e($bodyc); ?>">
<a class="skip" href="#main">Skip to content</a>
<div class="ks-wipe" aria-hidden="true"></div>

<div class="ks-announce" role="region" aria-label="Offers">
	<div class="ks-announce__track">
		<?php for ($r = 0; $r < 2; $r++) : foreach ($KS_SITE['announce'] as $a) : ?>
			<span<?php echo $r ? ' aria-hidden="true"' : ''; ?>><?php echo ks_e($a); ?></span>
		<?php endforeach; endfor; ?>
	</div>
</div>

<header class="ks-header" data-header>
	<div class="ks-header__in wrap">
		<button class="ks-iconbtn ks-header__burger" type="button" aria-label="Open menu" aria-expanded="false" data-open="menu"><?php echo ks_icon('menu'); ?></button>
		<a class="ks-logo" href="<?php echo ks_url('index.php'); ?>" aria-label="KS Khandaan home">
			<!-- Original KS Khandaan logo (black background removed only). -->
			<img class="ks-logo__img" src="<?php echo ks_img('brand/logo-khandaan.png'); ?>" alt="KS Khandaan — Healthy for all Generations" width="888" height="552">
		</a>
		<nav class="ks-nav" aria-label="Primary">
			<ul>
				<?php foreach ($nav as $n) : $isShop = $n[0] === 'shop'; ?>
				<li class="<?php echo $isShop ? 'has-mega' : ''; ?>">
					<a href="<?php echo ks_url($n[2]); ?>"<?php echo $current === $n[0] ? ' aria-current="page"' : ''; ?>><?php echo ks_e($n[1]); ?><?php if ($isShop) : ?><svg class="ks-nav__chev" viewBox="0 0 12 12" width="11" height="11" aria-hidden="true"><path d="M2.5 4.5 6 8l3.5-3.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg><?php endif; ?></a>
					<?php if ($isShop) : ?>
					<div class="ks-mega" role="group" aria-label="Shop categories">
						<div class="ks-mega__in wrap">
							<?php foreach ($KS_CATS as $slug => $c) : ?>
							<a class="ks-mega__card ks-mega__card--<?php echo $slug; ?>" href="<?php echo ks_url('shop.php?cat=' . $slug); ?>">
								<span class="ks-mega__img"><img src="<?php echo ks_img($c['img']); ?>" alt="" width="120" height="160" loading="lazy"></span>
								<strong><?php echo ks_e($c['name']); ?></strong>
								<em><?php echo ks_e($c['line']); ?></em>
							</a>
							<?php endforeach; ?>
							<div class="ks-mega__aside">
								<a class="btn btn--sm btn--saffron" href="<?php echo ks_url('shop.php'); ?>">Shop all</a>
							</div>
						</div>
					</div>
					<?php endif; ?>
				</li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<div class="ks-header__tools">
			<button class="ks-searchpill" type="button" data-open="search" aria-label="Search products">
				<?php echo ks_icon('search', 18); ?><span class="ks-searchpill__txt">Search <q data-search-hint>Kesar</q></span>
			</button>
			<button class="ks-iconbtn ks-searchicon" type="button" aria-label="Search" data-open="search"><?php echo ks_icon('search', 20); ?></button>
			<button class="ks-iconbtn ks-hide-sm" type="button" aria-label="Wishlist" data-open="wishlist"><?php echo ks_icon('heart', 20); ?><span class="ks-dot" data-wish-count hidden>0</span></button>
			<button class="ks-iconbtn ks-hide-sm" type="button" aria-label="My account" data-open="account"><?php echo ks_icon('user', 20); ?></button>
			<button class="ks-cartpill" type="button" aria-label="Open cart" data-open="cart"><?php echo ks_icon('bag', 18); ?><span class="ks-cartpill__txt">Cart</span><span class="ks-cartpill__n" data-cart-count>0</span></button>
		</div>
	</div>
</header>
