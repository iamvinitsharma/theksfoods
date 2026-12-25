<?php
require_once __DIR__ . '/inc/data.php';
if (!headers_sent()) { http_response_code(404); }
$page = array('title' => 'Page not found | KS Khandaan', 'desc' => 'This page could not be found.', 'path' => '404', 'class' => 'is-404');
include __DIR__ . '/inc/header.php';
?>
<main id="main" class="ks-404">
	<div class="wrap ks-404__in">
		<p class="ks-404__num" aria-hidden="true">4<span><img src="<?php echo ks_img('brand/saffron-bottle.webp'); ?>" alt="" width="88" height="200"></span>4</p>
		<h1 class="h2">This strand <em>drifted away.</em></h1>
		<p class="ks-lead">The page you're looking for isn't here — but the saffron is.</p>
		<div class="ks-hero__ctas" style="justify-content:center"><a class="btn btn--saffron btn--lg" href="<?php echo ks_url('shop.php?cat=saffron'); ?>">Shop saffron</a><a class="btn btn--ghost btn--lg" href="<?php echo ks_url('index.php'); ?>">Back home</a></div>
	</div>
</main>
<?php include __DIR__ . '/inc/footer.php'; ?>
