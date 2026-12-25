<?php
/** My Account (prototype view). WordPress equivalent: WooCommerce My Account endpoints skinned by the theme. */
require_once __DIR__ . '/inc/data.php';
$page = array('title' => 'My Account | KS Khandaan', 'desc' => 'Your orders, addresses and wishlist.', 'path' => 'account.php', 'class' => 'is-account');
include __DIR__ . '/inc/header.php';
?>
<main id="main" class="ks-acct">
	<div class="wrap">
		<header class="ks-acct__head">
			<span class="eyebrow">My Account</span>
			<h1 class="h2">Namaste, <em data-acct-name>guest</em></h1>
			<p class="ks-fine" data-acct-signedout>You're viewing the account layout. <button type="button" class="ks-link" data-open="account">Login with mobile OTP</button> to see it as a member.</p>
		</header>
		<div class="ks-acct__grid">
			<nav class="ks-acct__nav" aria-label="Account">
				<a href="#orders" aria-current="page"><?php echo ks_icon('box', 18); ?> Orders</a>
				<a href="#track"><?php echo ks_icon('truck', 18); ?> Track order</a>
				<a href="#addresses"><?php echo ks_icon('pin', 18); ?> Addresses</a>
				<a href="#" data-open="wishlist"><?php echo ks_icon('heart', 18); ?> Wishlist</a>
				<a href="#details"><?php echo ks_icon('user', 18); ?> Account details</a>
				<a href="#" data-acct-logout><?php echo ks_icon('arrow', 18); ?> Logout</a>
			</nav>
			<div class="ks-acct__main">
				<section class="ks-co__box" id="orders">
					<header><h2 class="h3">Recent orders</h2></header>
					<div class="ks-emptystate ks-emptystate--sm">
						<p>No orders yet. Your WooCommerce orders will be listed here with status, invoice and a one-tap reorder.</p>
						<a class="btn btn--saffron" href="<?php echo ks_url('shop.php?cat=saffron'); ?>">Shop saffron</a>
					</div>
				</section>
				<section class="ks-co__box" id="track">
					<header><h2 class="h3">Track an order</h2></header>
					<form class="ks-co__row" data-fake-form="Tracking is shown from Shiprocket in production (prototype).">
						<label class="ks-field"><span>Order ID</span><input required placeholder="#KS123456"></label>
						<label class="ks-field"><span>Mobile or email</span><input required></label>
						<button class="btn btn--maroon" type="submit" style="align-self:end">Track</button>
					</form>
				</section>
				<section class="ks-co__box" id="addresses">
					<header><h2 class="h3">Saved addresses</h2></header>
					<p class="ks-fine">Addresses saved at checkout appear here for one-tap delivery next time.</p>
				</section>
			</div>
		</div>
	</div>
</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
	var u = null; try { u = JSON.parse(localStorage.getItem('ks_user')); } catch (e) {}
	if (u) { document.querySelector('[data-acct-name]').textContent = u.phone ? '+91 ' + u.phone.slice(0, 5) + ' ' + u.phone.slice(5) : 'member'; document.querySelector('[data-acct-signedout]').hidden = true; }
	document.querySelector('[data-acct-logout]').addEventListener('click', function (e) { e.preventDefault(); localStorage.removeItem('ks_user'); location.reload(); });
});
</script>
<?php include __DIR__ . '/inc/footer.php'; ?>
