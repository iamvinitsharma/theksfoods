<?php
/** Checkout (simulated). WordPress equivalent: WooCommerce Checkout block / form-checkout.php skinned with theme CSS.
 *  Payment options mirror Razorpay (UPI, cards, net banking) + Cash on Delivery. NOTHING is charged here. */
require_once __DIR__ . '/inc/data.php';
$page = array('title' => 'Checkout | KS Khandaan', 'desc' => 'Secure checkout.', 'path' => 'checkout.php', 'class' => 'is-checkout');
include __DIR__ . '/inc/header.php';
$states = array('Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal','Andaman and Nicobar Islands','Chandigarh','Dadra and Nagar Haveli and Daman and Diu','Delhi','Jammu and Kashmir','Ladakh','Lakshadweep','Puducherry');
?>
<main id="main" class="ks-co">
	<div class="wrap">
		<div class="ks-co__head">
			<h1 class="h2">Secure <em>checkout</em></h1>
			<ol class="ks-co__steps" aria-label="Checkout progress"><li class="is-on">Details</li><li class="is-on">Payment</li><li>Done</li></ol>
		</div>
		<p class="ks-proto"><?php echo ks_icon('shield', 18); ?> Prototype checkout — no payment is taken and no order is created.</p>

		<div class="ks-co__grid" data-co>
			<form class="ks-co__form" data-co-form novalidate>
				<section class="ks-co__box">
					<header><span>1</span><h2 class="h3">Contact</h2><button type="button" class="ks-link" data-open="account">Have an account? Login</button></header>
					<div class="ks-co__row">
						<label class="ks-field"><span>Mobile number *</span><span class="ks-phone"><b>+91</b><input type="tel" inputmode="numeric" maxlength="10" pattern="[6-9][0-9]{9}" required autocomplete="tel-national" placeholder="For delivery updates"></span></label>
						<label class="ks-field"><span>Email (for invoice)</span><input type="email" autocomplete="email" placeholder="you@example.com"></label>
					</div>
					<label class="ks-check"><input type="checkbox" checked> Send order updates on WhatsApp</label>
				</section>

				<section class="ks-co__box">
					<header><span>2</span><h2 class="h3">Delivery address</h2></header>
					<div class="ks-co__row">
						<label class="ks-field"><span>Full name *</span><input required autocomplete="name"></label>
						<label class="ks-field"><span>Pincode *</span><input required inputmode="numeric" maxlength="6" pattern="[1-9][0-9]{5}" autocomplete="postal-code" data-co-pin></label>
					</div>
					<label class="ks-field"><span>Flat, house no., building, street *</span><input required autocomplete="address-line1"></label>
					<label class="ks-field"><span>Area, landmark</span><input autocomplete="address-line2"></label>
					<div class="ks-co__row">
						<label class="ks-field"><span>City *</span><input required autocomplete="address-level2"></label>
						<label class="ks-field"><span>State *</span><select required autocomplete="address-level1"><option value="">Select state</option><?php foreach ($states as $s) : ?><option><?php echo ks_e($s); ?></option><?php endforeach; ?></select></label>
					</div>
					<label class="ks-check"><input type="checkbox"> I need a GST invoice</label>
				</section>

				<section class="ks-co__box">
					<header><span>3</span><h2 class="h3">Payment</h2></header>
					<div class="ks-pay-opts" role="radiogroup" aria-label="Payment method">
						<label class="ks-payopt"><input type="radio" name="pay" value="upi" checked><span><strong>UPI</strong><small>GPay, PhonePe, Paytm, BHIM</small></span><em>Fastest</em></label>
						<label class="ks-payopt"><input type="radio" name="pay" value="card"><span><strong>Debit / Credit card</strong><small>Visa, Mastercard, RuPay</small></span></label>
						<label class="ks-payopt"><input type="radio" name="pay" value="nb"><span><strong>Net banking</strong><small>All major banks</small></span></label>
						<label class="ks-payopt"><input type="radio" name="pay" value="cod"><span><strong>Cash on delivery</strong><small>Pay when your order arrives</small></span></label>
					</div>
					<p class="ks-fine">In production, UPI, cards and net banking open the Razorpay secure checkout. Card details are never entered on this site.</p>
				</section>
				<button class="btn btn--saffron btn--lg btn--block" type="submit" data-co-place><?php echo ks_icon('lock', 18); ?> Place order · <span data-co-total>₹0</span></button>
			</form>

			<aside class="ks-co__sum" aria-label="Order summary">
				<h2 class="h3">Order summary</h2>
				<ul class="ks-cart__items" data-co-items></ul>
				<dl class="ks-totals">
					<div><dt>Subtotal</dt><dd data-co-sub>₹0</dd></div>
					<div data-co-disc-row hidden><dt>Discount (KHANDAAN10)</dt><dd data-co-disc></dd></div>
					<div><dt>Delivery</dt><dd data-co-ship>—</dd></div>
					<div class="is-total"><dt>Total <small>incl. GST</small></dt><dd data-co-tot>₹0</dd></div>
				</dl>
				<ul class="ks-co__trust"><li><?php echo ks_icon('shield', 18); ?> Secure payments</li><li><?php echo ks_icon('truck', 18); ?> Pan-India delivery</li></ul>
			</aside>
		</div>

		<div class="ks-co__done" data-co-done hidden>
			<div class="ks-tick" aria-hidden="true"></div>
			<h2 class="h2">Thank you — <em>order placed!</em></h2>
			<p class="ks-lead">Prototype order <b data-co-no></b> (simulated). In WordPress the customer receives a WooCommerce confirmation email and WhatsApp update, and can track the order from My Account.</p>
			<div class="ks-co__doneacts"><a class="btn btn--maroon" href="<?php echo ks_url('account.php'); ?>">View in My Account</a><a class="btn btn--ghost" href="<?php echo ks_url('shop.php'); ?>">Continue shopping</a></div>
		</div>
	</div>
</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
	var d = document, KS = window.KS, P = KS.products, inr = function (n) { return '₹' + Math.round(n).toLocaleString('en-IN'); };
	function render() {
		var c = KS.cart(), t = KS.totals();
		d.querySelector('[data-co-items]').innerHTML = c.length ? c.map(function (i) { var p = P[i.id], v = p.variants[i.v]; return '<li class="ks-ci"><span class="ks-ci__img" style="background:' + p.bg + '"><img src="' + p.img + '" alt=""></span><div><strong>' + p.name + '</strong><small>' + v.label + ' × ' + i.q + '</small></div><div class="ks-ci__right"><b>' + inr(v.price * i.q) + '</b></div></li>'; }).join('') : '<li class="ks-fine">Your cart is empty. <a class="ks-link" href="' + KS.base + 'shop.php">Shop now</a></li>';
		d.querySelector('[data-co-sub]').textContent = inr(t.sub);
		d.querySelector('[data-co-disc-row]').hidden = !t.disc; d.querySelector('[data-co-disc]').textContent = '−' + inr(t.disc);
		d.querySelector('[data-co-ship]').textContent = t.sub ? (t.ship ? inr(t.ship) : 'Free') : '—';
		d.querySelector('[data-co-tot]').textContent = inr(t.total); d.querySelector('[data-co-total]').textContent = inr(t.total);
	}
	render(); d.addEventListener('ks:cart', render);
	var f = d.querySelector('[data-co-form]');
	f.addEventListener('submit', function (e) {
		e.preventDefault();
		if (!KS.cart().length) { KS.toast('Your cart is empty'); return; }
		var bad = Array.prototype.filter.call(f.querySelectorAll('[required]'), function (x) { return !x.checkValidity(); });
		f.querySelectorAll('.is-bad').forEach(function (x) { x.classList.remove('is-bad'); });
		if (bad.length) { bad.forEach(function (x) { x.closest('.ks-field').classList.add('is-bad'); }); bad[0].focus(); KS.toast('Please complete the highlighted fields'); return; }
		d.querySelector('[data-co]').hidden = true; d.querySelector('[data-co-done]').hidden = false;
		d.querySelector('[data-co-no]').textContent = '#KS' + Math.floor(100000 + Math.random() * 899999);
		d.querySelectorAll('.ks-co__steps li').forEach(function (l) { l.classList.add('is-on'); });
		localStorage.setItem('ks_cart', '[]'); window.scrollTo({ top: 0, behavior: 'smooth' });
	});
});
</script>
<?php include __DIR__ . '/inc/footer.php'; ?>
