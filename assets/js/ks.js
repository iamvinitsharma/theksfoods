/* KS Khandaan — site UI (prototype). No dependencies.
 * Cart & wishlist are simulated in localStorage. In WordPress the same UI talks to
 * WooCommerce (wc-ajax add_to_cart / cart fragments); no real payment happens here. */
(function () {
	'use strict';
	var doc = document, root = doc.documentElement;
	var $ = function (s, c) { return (c || doc).querySelector(s); };
	var $$ = function (s, c) { return Array.prototype.slice.call((c || doc).querySelectorAll(s)); };
	var KS = window.KS || {};
	var P = KS.products || {};
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var FREE_SHIP = 499, SHIP_FEE = 49;
	var inr = function (n) { return '₹' + Math.round(n).toLocaleString('en-IN'); };
	var store = {
		get: function (k, d) { try { return JSON.parse(localStorage.getItem(k)) || d; } catch (e) { return d; } },
		set: function (k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} }
	};

	/* Header: stuck state + hide on scroll down ---------------------------- */
	var header = $('[data-header]'), lastY = 0;
	function onScroll() {
		var y = window.scrollY;
		if (header) {
			header.classList.toggle('is-stuck', y > 40);
		}
		lastY = y;
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	/* Toast -------------------------------------------------------------------- */
	var toastEl = $('[data-toast]'), toastT;
	function toast(msg) {
		if (!toastEl) { return; }
		toastEl.textContent = msg;
		toastEl.classList.add('is-on');
		clearTimeout(toastT);
		toastT = setTimeout(function () { toastEl.classList.remove('is-on'); }, 2800);
	}
	KS.toast = toast;

	/* Panels: drawers, modals, search ----------------------------------------- */
	var scrim = $('[data-scrim]'), openPanel = null, lastFocus = null;
	function open(name) {
		var el = $('[data-panel="' + name + '"]');
		if (!el) { return; }
		if (openPanel && openPanel !== el) { close(true); }
		lastFocus = doc.activeElement;
		openPanel = el;
		el.classList.add('is-open');
		el.setAttribute('aria-hidden', 'false');
		scrim.hidden = false;
		requestAnimationFrame(function () { scrim.classList.add('is-on'); });
		doc.body.classList.add('is-locked');
		doc.body.style.overflow = 'hidden';
		if (name === 'cart') { renderCart(); }
		if (name === 'wishlist') { renderWish(); }
		setTimeout(function () {
			var f = el.querySelector('[data-search-input], .ks-acc__step.is-on input, input, button:not([data-close])');
			if (f) { f.focus({ preventScroll: true }); }
		}, 60);
	}
	function close(silent) {
		if (!openPanel) { return; }
		var el = openPanel;
		el.classList.remove('is-open');
		el.setAttribute('aria-hidden', 'true');
		openPanel = null;
		if (!silent) {
			scrim.classList.remove('is-on');
			setTimeout(function () { if (!openPanel) { scrim.hidden = true; } }, 350);
			doc.body.classList.remove('is-locked');
			doc.body.style.overflow = '';
			if (lastFocus && lastFocus.focus) { lastFocus.focus({ preventScroll: true }); }
		}
	}
	KS.open = open;
	doc.addEventListener('click', function (e) {
		var o = e.target.closest('[data-open]');
		if (o) { e.preventDefault(); open(o.getAttribute('data-open')); return; }
		if (e.target.closest('[data-close]') || e.target === scrim) { close(); return; }
		if (openPanel && openPanel.classList.contains('ks-modal') && e.target === openPanel) { close(); }
	});
	doc.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') { close(); }
		if (e.key === 'Tab' && openPanel) {
			var f = $$('a[href], button:not([disabled]), input, select, textarea', openPanel).filter(function (n) { return n.offsetParent !== null; });
			if (!f.length) { return; }
			if (e.shiftKey && doc.activeElement === f[0]) { e.preventDefault(); f[f.length - 1].focus(); }
			else if (!e.shiftKey && doc.activeElement === f[f.length - 1]) { e.preventDefault(); f[0].focus(); }
		}
	});
	$$('[data-open="menu"]').forEach(function (b) { b.addEventListener('click', function () { b.setAttribute('aria-expanded', 'true'); }); });

	/* Cart --------------------------------------------------------------------- */
	var cart = store.get('ks_cart', []);
	var coupon = store.get('ks_coupon', '');
	function cartCount() { return cart.reduce(function (n, i) { return n + i.q; }, 0); }
	function cartSub() { return cart.reduce(function (n, i) { var p = P[i.id]; return n + (p ? p.variants[i.v].price * i.q : 0); }, 0); }
	function saveCart() { store.set('ks_cart', cart); syncCount(); }
	function syncCount() {
		var n = cartCount();
		$$('[data-cart-count]').forEach(function (el) { el.textContent = n; });
		var l = $('[data-cart-count-label]'); if (l) { l.textContent = n ? '(' + n + ')' : ''; }
	}
	function addToCart(id, v, q, from) {
		id = +id; v = +v || 0; q = q || 1;
		if (!P[id]) { return; }
		var line = cart.filter(function (i) { return i.id === id && i.v === v; })[0];
		if (line) { line.q += q; } else { cart.push({ id: id, v: v, q: q }); }
		saveCart();
		flyToCart(from, P[id].img);
		var pill = $('.ks-cartpill');
		if (pill) { pill.classList.remove('is-bump'); void pill.offsetWidth; pill.classList.add('is-bump'); }
		toast(P[id].name + ' (' + P[id].variants[v].label + ') added to cart');
	}
	KS.addToCart = addToCart;
	function flyToCart(from, src) {
		if (reduce || !from) { return; }
		var target = window.innerWidth <= 900 ? $('.ks-bottombar [data-open="cart"]') : $('.ks-cartpill');
		var card = from.closest('[data-product]');
		var img = card ? card.querySelector('img') : null;
		var a = (img || from).getBoundingClientRect();
		if (!target) { return; }
		var b = target.getBoundingClientRect();
		var f = doc.createElement('img');
		f.src = src; f.className = 'ks-fly'; f.alt = '';
		f.style.left = (a.left + a.width / 2 - 35) + 'px';
		f.style.top = (a.top + a.height / 2 - 45) + 'px';
		doc.body.appendChild(f);
		requestAnimationFrame(function () {
			requestAnimationFrame(function () {
				f.style.transform = 'translate(' + (b.left + b.width / 2 - (a.left + a.width / 2)) + 'px,' + (b.top + b.height / 2 - (a.top + a.height / 2)) + 'px) scale(.2) rotate(-20deg)';
				f.style.opacity = '.4';
			});
		});
		setTimeout(function () { f.remove(); }, 850);
	}
	function totals() {
		var sub = cartSub();
		var disc = coupon === 'KHANDAAN10' ? Math.round(sub * 0.1) : 0;
		var ship = !sub ? 0 : (sub - disc >= FREE_SHIP ? 0 : SHIP_FEE);
		return { sub: sub, disc: disc, ship: ship, total: sub - disc + ship };
	}
	KS.totals = totals;
	KS.cart = function () { return cart; };
	function renderCart() {
		var list = $('[data-cart-items]');
		if (!list) { return; }
		list.innerHTML = cart.map(function (i, k) {
			var p = P[i.id]; if (!p) { return ''; }
			var v = p.variants[i.v];
			return '<li class="ks-ci"><a class="ks-ci__img" style="background:' + p.bg + '" href="' + p.url + '"><img src="' + p.img + '" alt="" width="60" height="80"></a>' +
				'<div><strong>' + p.name + '</strong><small>' + v.label + ' · ' + inr(v.price) + '</small><br>' +
				'<span class="ks-qty"><button type="button" aria-label="Decrease quantity" data-q="' + k + '" data-d="-1">−</button><span>' + i.q + '</span><button type="button" aria-label="Increase quantity" data-q="' + k + '" data-d="1">+</button></span></div>' +
				'<div class="ks-ci__right"><b>' + inr(v.price * i.q) + '</b><button type="button" class="ks-ci__rm" data-rm="' + k + '">Remove</button></div></li>';
		}).join('');
		var empty = !cart.length;
		$('[data-cart-empty]').hidden = !empty;
		$('[data-cart-foot]').hidden = empty;
		$('[data-ship-meter]').hidden = empty;
		var t = totals();
		$('[data-sub]').textContent = inr(t.sub);
		$('[data-disc-row]').hidden = !t.disc;
		$('[data-disc]').textContent = '−' + inr(t.disc);
		$('[data-ship]').textContent = t.ship ? inr(t.ship) : 'Free';
		$('[data-total]').textContent = inr(t.total);
		var left = FREE_SHIP - (t.sub - t.disc);
		$('[data-ship-text]').innerHTML = left > 0 ? 'Add <b>' + inr(left) + '</b> more for free delivery' : '🎉 You\'ve unlocked <b>free delivery</b>';
		$('[data-ship-bar]').style.width = Math.min(100, (t.sub - t.disc) / FREE_SHIP * 100) + '%';
		var cin = $('#coupon'); if (cin && coupon) { cin.value = coupon; }
		doc.dispatchEvent(new CustomEvent('ks:cart'));
	}
	KS.renderCart = renderCart;
	doc.addEventListener('click', function (e) {
		var q = e.target.closest('[data-q]');
		if (q) { var line = cart[+q.dataset.q]; line.q += +q.dataset.d; if (line.q < 1) { cart.splice(+q.dataset.q, 1); } saveCart(); renderCart(); return; }
		var rm = e.target.closest('[data-rm]');
		if (rm) { cart.splice(+rm.dataset.rm, 1); saveCart(); renderCart(); return; }
		var add = e.target.closest('[data-add]');
		if (add) { var pk = add.closest('.ks-card__pick'); if (pk) { closePick(pk); } addToCart(add.dataset.add, selectedVariant(add), qtyFor(add), add); if (!add.hasAttribute('data-noopen')) { setTimeout(function () { open('cart'); }, reduce ? 0 : 650); } return; }
		var buy = e.target.closest('[data-buynow]');
		if (buy) { addToCart(buy.dataset.buynow, selectedVariant(buy), qtyFor(buy), buy); setTimeout(function () { location.href = KS.base + 'checkout.html'; }, 250); return; }
	});
	function selectedVariant(btn) {
		if (btn.dataset.v != null) { return +btn.dataset.v; }
		var scope = btn.closest('[data-product], [data-pdp], [data-qv]') || doc;
		var sel = scope.querySelector('[data-variant][aria-checked="true"]');
		return sel ? +sel.dataset.variant : 0;
	}
	function qtyFor(btn) {
		var scope = btn.closest('[data-pdp], [data-qv]');
		var q = scope && scope.querySelector('[data-qty-input]');
		return q ? Math.max(1, +q.value || 1) : 1;
	}
	var cform = $('[data-coupon]');
	if (cform) {
		cform.addEventListener('submit', function (e) {
			e.preventDefault();
			var v = $('#coupon').value.trim().toUpperCase();
			if (v === 'KHANDAAN10') { coupon = v; store.set('ks_coupon', v); toast('Coupon applied — 10% off'); }
			else { coupon = ''; store.set('ks_coupon', ''); toast(v ? 'That code isn\'t valid' : 'Enter a coupon code'); }
			renderCart();
		});
	}

	/* Card size picker: Add to cart opens the pack sizes inside the card ---------- */
	function closePick(pk) { pk.hidden = true; pk.classList.remove('is-open'); var b = pk.parentNode.querySelector('[data-pick]'); if (b) { b.setAttribute('aria-expanded', 'false'); } }
	doc.addEventListener('click', function (e) {
		var b = e.target.closest('[data-pick]');
		var open_ = $$('.ks-card__pick.is-open');
		if (b) {
			var pk = b.closest('.ks-card').querySelector('.ks-card__pick');
			var was = pk.classList.contains('is-open');
			open_.forEach(closePick);
			if (!was) { pk.hidden = false; requestAnimationFrame(function () { pk.classList.add('is-open'); }); b.setAttribute('aria-expanded', 'true'); var first = pk.querySelector('.ks-card__opt'); if (first) { first.focus({ preventScroll: true }); } }
			return;
		}
		if (e.target.closest('[data-pick-close]') || !e.target.closest('.ks-card__pick')) { open_.forEach(closePick); }
	});
	doc.addEventListener('keydown', function (e) { if (e.key === 'Escape') { $$('.ks-card__pick.is-open').forEach(closePick); } });

	/* Variant pills (cards, PDP, quick view) ---------------------------------- */
	doc.addEventListener('click', function (e) {
		var b = e.target.closest('[data-variant]');
		if (!b) { return; }
		var group = b.parentNode;
		$$('[data-variant]', group).forEach(function (x) { x.setAttribute('aria-checked', x === b ? 'true' : 'false'); });
		var scope = b.closest('[data-product], [data-pdp], [data-qv]');
		if (!scope) { return; }
		var now = scope.querySelector('[data-price-now]'), mrp = scope.querySelector('[data-price-mrp]');
		if (now) { now.textContent = inr(+b.dataset.price); }
		if (mrp) { mrp.textContent = inr(+b.dataset.mrp); }
		var off = scope.querySelector('[data-price-off]');
		if (off) { off.textContent = Math.round(100 - b.dataset.price * 100 / b.dataset.mrp) + '% off'; }
		doc.dispatchEvent(new CustomEvent('ks:variant', { detail: b }));
	});

	/* Wishlist ------------------------------------------------------------------ */
	var wish = store.get('ks_wish', []);
	function syncWish() {
		$$('[data-wish]').forEach(function (b) { b.setAttribute('aria-pressed', wish.indexOf(+b.dataset.wish) > -1 ? 'true' : 'false'); });
		$$('[data-wish-count]').forEach(function (el) { el.textContent = wish.length; el.hidden = !wish.length; });
	}
	function renderWish() {
		var ul = $('[data-wish-items]');
		ul.innerHTML = wish.map(function (id) {
			var p = P[id]; if (!p) { return ''; }
			return '<li class="ks-ci" data-product="' + id + '"><a class="ks-ci__img" style="background:' + p.bg + '" href="' + p.url + '"><img src="' + p.img + '" alt="" width="60" height="80"></a><div><strong>' + p.name + '</strong><small>from ' + inr(p.variants[0].price) + '</small></div><div class="ks-ci__right"><button class="btn btn--maroon btn--sm" type="button" data-add="' + id + '" data-noopen>Add</button><button type="button" class="ks-ci__rm" data-wish="' + id + '">Remove</button></div></li>';
		}).join('');
		$('[data-wish-empty]').hidden = !!wish.length;
	}
	doc.addEventListener('click', function (e) {
		var b = e.target.closest('[data-wish]');
		if (!b) { return; }
		var id = +b.dataset.wish, k = wish.indexOf(id);
		if (k > -1) { wish.splice(k, 1); toast('Removed from wishlist'); } else { wish.push(id); toast('Saved to wishlist'); }
		store.set('ks_wish', wish);
		syncWish();
		if (b.closest('[data-panel="wishlist"]')) { renderWish(); }
	});

	/* Quick view ---------------------------------------------------------------- */
	doc.addEventListener('click', function (e) {
		var b = e.target.closest('[data-quickview]');
		if (!b) { return; }
		var p = P[b.dataset.quickview]; if (!p) { return; }
		var v = p.variants[0];
		$('[data-qv]').innerHTML = '<button class="ks-iconbtn ks-modal__x" type="button" aria-label="Close" data-close>✕</button>' +
			'<div class="ks-qv__img" style="background:radial-gradient(circle at 50% 60%,rgba(255,255,255,.5),transparent 60%),' + p.bg + '"><img src="' + p.img + '" alt="' + p.name + '"></div>' +
			'<div class="ks-qv__body"><span class="eyebrow">Quick view</span><h2>' + p.name + '</h2><p class="ks-fine">' + p.short + '</p>' +
			'<div class="ks-sizes" role="radiogroup" aria-label="Pack size">' + p.variants.map(function (x, i) { return '<button type="button" role="radio" aria-checked="' + (i ? 'false' : 'true') + '" data-variant="' + i + '" data-price="' + x.price + '" data-mrp="' + x.mrp + '">' + x.label + '</button>'; }).join('') + '</div>' +
			'<p class="ks-price ks-price--lg"><b data-price-now>' + inr(v.price) + '</b> <s data-price-mrp>' + inr(v.mrp) + '</s></p>' +
			'<div style="display:flex;gap:10px;align-items:center"><span class="ks-qty"><button type="button" data-step="-1" aria-label="Decrease">−</button><input data-qty-input value="1" inputmode="numeric" aria-label="Quantity"><button type="button" data-step="1" aria-label="Increase">+</button></span>' +
			'<button class="btn btn--maroon" type="button" data-add="' + p.id + '">Add to cart</button></div>' +
			'<a class="ks-link" href="' + p.url + '">View full details →</a></div>';
		open('quickview');
	});
	doc.addEventListener('click', function (e) {
		var s = e.target.closest('[data-step]');
		if (!s) { return; }
		var inp = s.parentNode.querySelector('[data-qty-input]');
		inp.value = Math.max(1, Math.min(20, (+inp.value || 1) + +s.dataset.step));
	});

	/* Account popup: mobile OTP (simulated) ----------------------------------- */
	var acc = $('[data-panel="account"]');
	if (acc) {
		var step = function (n) {
			$$('[data-acc-step]', acc).forEach(function (s) { s.classList.toggle('is-on', s.dataset.accStep === n); });
			var f = $('[data-acc-step="' + n + '"] input', acc); if (f) { setTimeout(function () { f.focus(); }, 50); }
		};
		$$('[data-acc-tab]', acc).forEach(function (t) {
			t.addEventListener('click', function () {
				$$('[data-acc-tab]', acc).forEach(function (x) { x.setAttribute('aria-selected', x === t ? 'true' : 'false'); });
				step(t.dataset.accTab);
			});
		});
		$('[data-acc-step="otp"]', acc).addEventListener('submit', function (e) {
			e.preventDefault();
			var ph = $('[data-phone]', acc), wrapEl = ph.parentNode;
			if (!/^[6-9]\d{9}$/.test(ph.value)) { wrapEl.classList.remove('is-err'); void wrapEl.offsetWidth; wrapEl.classList.add('is-err'); toast('Enter a valid 10-digit Indian mobile number'); return; }
			$('[data-phone-echo]', acc).textContent = '+91 ' + ph.value.replace(/(\d{5})(\d{5})/, '$1 $2');
			step('code');
		});
		$('[data-acc-back]', acc).addEventListener('click', function () { step('otp'); });
		var otp = $$('[data-otp] input', acc);
		otp.forEach(function (inp, i) {
			inp.addEventListener('input', function () { inp.value = inp.value.replace(/\D/g, '').slice(0, 1); if (inp.value && otp[i + 1]) { otp[i + 1].focus(); } });
			inp.addEventListener('keydown', function (e) { if (e.key === 'Backspace' && !inp.value && otp[i - 1]) { otp[i - 1].focus(); } });
		});
		$('[data-acc-step="code"]', acc).addEventListener('submit', function (e) {
			e.preventDefault();
			if (otp.some(function (x) { return !x.value; })) { toast('Enter the 4-digit code'); return; }
			store.set('ks_user', { phone: $('[data-phone]', acc).value });
			step('done');
		});
		$('[data-acc-step="email"]', acc).addEventListener('submit', function (e) { e.preventDefault(); store.set('ks_user', { email: 1 }); step('done'); });
	}

	/* First-visit offer popup: once per session, after 9 s, not on checkout ----- */
	if ($('[data-panel="offer"]') && !doc.body.classList.contains('is-checkout')) {
		var seen = false; try { seen = sessionStorage.getItem('ks_offer'); } catch (e) {}
		if (!seen) {
			setTimeout(function () {
				if (openPanel) { return; }
				try { sessionStorage.setItem('ks_offer', 1); } catch (e) {}
				open('offer');
			}, 9000);
		}
	}

	/* Prototype forms -------------------------------------------------------------- */
	$$('[data-fake-form]').forEach(function (f) {
		f.addEventListener('submit', function (e) { e.preventDefault(); toast(f.dataset.fakeForm); f.reset(); if (f.closest('[data-panel="offer"]')) { setTimeout(close, 1200); } });
	});

	/* Live search ------------------------------------------------------------------ */
	var sIn = $('[data-search-input]'), sOut = $('[data-search-results]');
	function search(q) {
		q = q.trim().toLowerCase();
		if (!q) { sOut.innerHTML = ''; return; }
		var alias = { kesar: 'saffron', haldi: 'turmeric', mirch: 'chilli', jeera: 'cumin', chawal: 'basmati', rice: 'rice' };
		var qq = alias[q] || q;
		var hits = Object.keys(P).map(function (k) { return P[k]; }).filter(function (p) { return (p.name + ' ' + p.short + ' ' + p.slug).toLowerCase().indexOf(qq) > -1; });
		sOut.innerHTML = hits.length ? hits.map(function (p) {
			return '<li><a href="' + p.url + '"><span style="background:' + p.bg + '"><img src="' + p.img + '" alt=""></span><div><strong>' + p.name + '</strong><small class="ks-fine">from ' + inr(p.variants[0].price) + '</small></div></a></li>';
		}).join('') : '<li class="ks-fine">No products match “' + q.replace(/</g, '') + '”. Try saffron, basmati or turmeric.</li>';
	}
	if (sIn) {
		sIn.addEventListener('input', function () { search(sIn.value); });
		$$('[data-chip]').forEach(function (c) { c.addEventListener('click', function () { sIn.value = c.dataset.chip; search(c.dataset.chip); sIn.focus(); }); });
	}

	/* Filter chips (product filters) ------------------------------------------ */
	$$('[data-filter]').forEach(function (b) {
		b.addEventListener('click', function () {
			$$('[data-filter]', b.parentNode).forEach(function (x) { x.setAttribute('aria-selected', x === b ? 'true' : 'false'); });
			$$('[data-filter-grid] [data-cat]').forEach(function (c) { c.classList.toggle('is-out', b.dataset.filter !== 'all' && c.dataset.cat !== b.dataset.filter); });
		});
	});

	/* Scroll reveals ----------------------------------------------------------------- */
	if ('IntersectionObserver' in window && !reduce) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
		}, { rootMargin: '0px 0px -8% 0px' });
		$$('.ks-reveal').forEach(function (el) { io.observe(el); });
	} else { $$('.ks-reveal').forEach(function (el) { el.classList.add('is-in'); }); }

	/* Header search pill: rotate a few example searches --------------------------- */
	(function () {
		var q = document.querySelector('[data-search-hint]'); if (!q || reduce) { return; }
		var words = ['Kesar', 'Saffron capsules', 'Basmati rice', 'Rice kit', 'Haldi', 'Garam masala'], k = 0;
		setInterval(function () {
			q.classList.add('is-out');
			setTimeout(function () { k = (k + 1) % words.length; q.textContent = words[k]; q.classList.remove('is-out'); }, 260);
		}, 2600);
	})();

	/* Hero slider: crossfade, autoplay 6 s, pauses on hover/focus/hidden tab -------- */
	$$('[data-slider]').forEach(function (sl) {
		var slides = $$('.slide', sl), dots = $$('.slider__dots button', sl), i = 0, timer = null, stopped = false;
		// Once the shopper picks a slide (arrow, dot or swipe), autoplay stops for good.
		function stop() { stopped = true; clearTimeout(timer); sl.classList.add('is-paused', 'is-stopped'); }
		function restart() { clearTimeout(timer); if (!reduce && !stopped && !sl.classList.contains('is-paused')) { timer = setTimeout(function () { show(i + 1); }, 6000); } }
		function show(n) {
			i = (n + slides.length) % slides.length;
			slides.forEach(function (s, k) { s.classList.toggle('is-on', k === i); s.setAttribute('aria-hidden', k === i ? 'false' : 'true'); });
			dots.forEach(function (d, k) { d.setAttribute('aria-selected', k === i ? 'true' : 'false'); });
			sl.classList.toggle('on-pack', slides[i].classList.contains('slide--pack'));
			var cnt = sl.querySelector('[data-slide-now]'); if (cnt) { cnt.textContent = ('0' + (i + 1)).slice(-2); }
			var nxt = slides[(i + 1) % slides.length].querySelector('img[loading="lazy"]'); if (nxt) { nxt.loading = 'eager'; }
			restart();
		}
		function pause(on) { if (stopped) { return; } sl.classList.toggle('is-paused', on); if (on) { clearTimeout(timer); } else { restart(); } }
		dots.forEach(function (d, k) { d.addEventListener('click', function () { stop(); show(k); }); });
		var pv = sl.querySelector('[data-prev]'), nx = sl.querySelector('[data-next]');
		if (pv) { pv.addEventListener('click', function () { stop(); show(i - 1); }); }
		if (nx) { nx.addEventListener('click', function () { stop(); show(i + 1); }); }
		sl.addEventListener('mouseenter', function () { pause(true); });
		sl.addEventListener('mouseleave', function () { pause(false); });
		sl.addEventListener('focusin', function () { pause(true); });
		sl.addEventListener('focusout', function () { pause(false); });
		document.addEventListener('visibilitychange', function () { pause(document.hidden); });
		var x0 = null;
		sl.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
		sl.addEventListener('touchend', function (e) { if (x0 === null) { return; } var dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 40) { stop(); show(i + (dx < 0 ? 1 : -1)); } x0 = null; });
		if (reduce) { sl.classList.add('is-paused'); }
		show(0);
	});

	/* Carousels: scroll-snap track, arrows, dots, mouse drag, optional autoplay loop -- */
	$$('[data-carousel]').forEach(function (c) {
		var tr = c.querySelector('[data-track]'), pv = c.querySelector('[data-prev]'), nx = c.querySelector('[data-next]'), dotsEl = c.querySelector('[data-dots]');
		if (!tr) { return; }
		var auto = c.hasAttribute('data-autoplay') && !reduce, timer = null, hover = false;
		function gap() { return parseFloat(getComputedStyle(tr).columnGap) || 20; }
		function itemW() { var it = tr.children[0]; return it ? it.getBoundingClientRect().width + gap() : 300; }
		function perView() { return Math.max(1, Math.floor((tr.clientWidth + gap()) / itemW())); }
		function pages() { return Math.max(1, tr.children.length - perView() + 1); }
		function idx() { return Math.round(tr.scrollLeft / itemW()); }
		function atEnd() { return tr.scrollLeft + tr.clientWidth > tr.scrollWidth - 4; }
		function go(n) { tr.scrollTo({ left: n * itemW(), behavior: reduce ? 'auto' : 'smooth' }); }
		function buildDots() {
			if (!dotsEl) { return; }
			var n = pages(); if (dotsEl.children.length === n) { return; }
			dotsEl.innerHTML = '';
			for (var k = 0; k < n; k++) {
				var b = document.createElement('button'); b.type = 'button'; b.setAttribute('aria-label', 'Go to item ' + (k + 1));
				(function (k) { b.addEventListener('click', function () { go(k); restart(); }); })(k);
				dotsEl.appendChild(b);
			}
		}
		function sync() {
			if (c.classList.contains('is-glide')) { return; }
			buildDots();
			if (pv) { pv.disabled = !auto && tr.scrollLeft < 4; }
			if (nx) { nx.disabled = !auto && atEnd(); }
			if (dotsEl) { var cur = atEnd() ? pages() - 1 : idx(); $$('button', dotsEl).forEach(function (d, k) { d.classList.toggle('is-on', k === cur); }); }
			var now = c.querySelector('[data-count-now]'), bar = c.querySelector('[data-count-bar]'), max = tr.scrollWidth - tr.clientWidth;
			if (now) { now.textContent = ('0' + ((atEnd() ? tr.children.length - perView() : idx()) + 1)).slice(-2); }
			if (bar) { bar.style.transform = 'scaleX(' + (max > 0 ? Math.max(.08, (tr.scrollLeft + tr.clientWidth) / tr.scrollWidth) : 1).toFixed(3) + ')'; }
		}
		function next() { if (c.querySelector('.ks-card__pick.is-open')) { return; } if (atEnd()) { go(0); } else { go(idx() + 1); } }
		function prev() { if (tr.scrollLeft < 4) { go(pages() - 1); } else { go(idx() - 1); } }
		function restart() { clearTimeout(timer); if (auto && !hover && !document.hidden) { timer = setTimeout(function () { next(); restart(); }, 3000); } }
		if (pv) { pv.addEventListener('click', function () { prev(); restart(); }); }
		if (nx) { nx.addEventListener('click', function () { next(); restart(); }); }
				c.addEventListener('focusin', function (e) { if (e.target.closest('[data-track]') && !e.target.matches(':focus-visible')) { return; } hover = true; clearTimeout(timer); });
		c.addEventListener('focusout', function () { hover = false; restart(); });
		document.addEventListener('visibilitychange', restart);
		tr.addEventListener('touchstart', function () { clearTimeout(timer); }, { passive: true });
		tr.addEventListener('touchend', restart, { passive: true });
		// drag with the mouse on desktop
		var down = false, sx = 0, sl = 0, moved = false;
		tr.addEventListener('mousedown', function (e) { down = true; moved = false; sx = e.clientX; sl = tr.scrollLeft; tr.classList.add('is-drag'); e.preventDefault(); });
		window.addEventListener('mousemove', function (e) { if (!down) { return; } var dx = e.clientX - sx; if (Math.abs(dx) > 4) { moved = true; } tr.scrollLeft = sl - dx; });
		window.addEventListener('mouseup', function () { if (!down) { return; } down = false; tr.classList.remove('is-drag'); go(idx()); });
		tr.addEventListener('click', function (e) { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);
		var t0; tr.addEventListener('scroll', function () { clearTimeout(t0); t0 = setTimeout(sync, 60); }, { passive: true });
		window.addEventListener('resize', sync);
		if (auto) { glide(); } else { sync(); restart(); }

		// Continuous glide: the items are repeated once and the strip drifts left forever,
		// jumping back by exactly one set when it passes the copy. Slows while the pointer is
		// over it, stops while a size picker is open, a finger is down or the tab is hidden.
		function glide() {
			auto = false; // turn off the step timer
			var originals = Array.prototype.slice.call(tr.children), count = originals.length;
			originals.forEach(function (li) {
				var cl = li.cloneNode(true);
				cl.setAttribute('aria-hidden', 'true'); cl.setAttribute('data-clone', '');
				cl.querySelectorAll('[id]').forEach(function (x) { x.removeAttribute('id'); });
				cl.querySelectorAll('a, button, input').forEach(function (x) { x.setAttribute('tabindex', '-1'); });
				tr.appendChild(cl);
			});
			c.classList.add('is-glide');
			var SPEED = c.classList.contains('reviews') ? 32 : 42; // px per second
			var speed = SPEED, target = SPEED, last = 0, pos = tr.scrollLeft, touching = false, nudging = false;
			function setW() { return tr.children[count] ? tr.children[count].offsetLeft - tr.children[0].offsetLeft : 0; }
			var loopW = setW();
			window.addEventListener('resize', function () { loopW = setW(); });
			tr.addEventListener('mouseenter', function () { target = 0; });
			tr.addEventListener('mouseleave', function () { target = SPEED; });
			tr.addEventListener('touchstart', function () { touching = true; }, { passive: true });
			tr.addEventListener('touchend', function () { touching = false; pos = tr.scrollLeft; }, { passive: true });
			function frame(t) {
				var dt = last ? Math.min(0.05, (t - last) / 1000) : 0; last = t;
				var stop = touching || nudging || down || document.hidden || c.querySelector('.ks-card__pick.is-open');
				speed += ((stop ? 0 : target) - speed) * Math.min(1, dt * 4);
				if (!stop) {
					if (Math.abs(tr.scrollLeft - pos) > 2) { pos = tr.scrollLeft; } // the visitor scrolled it
					pos += speed * dt;
					if (loopW && pos >= loopW) { pos -= loopW; }
					tr.scrollLeft = pos;
				} else { pos = tr.scrollLeft; }
				requestAnimationFrame(frame);
			}
			requestAnimationFrame(frame);
			function nudge(dir) {
				nudging = true;
				var from = tr.scrollLeft, to = from + dir * itemW();
				if (to < 0) { from += loopW; to += loopW; tr.scrollLeft = from; }
				var t0 = performance.now();
				(function step(now) {
					var k = Math.min(1, (now - t0) / 450), e = 1 - Math.pow(1 - k, 3);
					tr.scrollLeft = from + (to - from) * e;
					if (k < 1) { requestAnimationFrame(step); } else { pos = tr.scrollLeft; if (loopW && pos >= loopW) { pos -= loopW; tr.scrollLeft = pos; } nudging = false; }
				})(t0);
			}
			if (pv) { pv.replaceWith(pv = pv.cloneNode(true)); pv.disabled = false; pv.addEventListener('click', function () { nudge(-1); }); }
			if (nx) { nx.replaceWith(nx = nx.cloneNode(true)); nx.disabled = false; nx.addEventListener('click', function () { nudge(1); }); }
			// counter and bar follow the real item under the left edge
			var now = c.querySelector('[data-count-now]'), bar = c.querySelector('[data-count-bar]');
			setInterval(function () {
				var k = Math.floor(((tr.scrollLeft % (loopW || 1)) / itemW()) + 0.5) % count;
				if (now) { now.textContent = ('0' + (k + 1)).slice(-2); }
				if (bar) { bar.style.transform = 'scaleX(' + Math.max(.08, (k + 1) / count).toFixed(3) + ')'; }
			}, 200);
		}
	});

	/* Saffron formats: accessible tabs (arrow keys move between formats) ------------- */
	$$('[data-formats]').forEach(function (box) {
		var tabs = $$('[role="tab"]', box), panels = $$('[role="tabpanel"]', box);
		function select(n, focus) {
			tabs.forEach(function (t, k) { t.setAttribute('aria-selected', k === n ? 'true' : 'false'); t.tabIndex = k === n ? 0 : -1; });
			panels.forEach(function (p, k) { p.hidden = k !== n; });
			if (focus) { tabs[n].focus(); }
		}
		tabs.forEach(function (t, k) {
			t.addEventListener('click', function () { select(k); });
			t.addEventListener('keydown', function (e) {
				if (e.key === 'ArrowRight') { e.preventDefault(); select((k + 1) % tabs.length, true); }
				if (e.key === 'ArrowLeft') { e.preventDefault(); select((k - 1 + tabs.length) % tabs.length, true); }
			});
		});
	});

	syncCount();
	syncWish();
})();

/* Keyboard focus ring only while the visitor is using the Tab key */
(function () {
	var h = document.documentElement;
	document.addEventListener('keydown', function (e) { if (e.key === 'Tab') { h.classList.add('kb'); } });
	['mousedown', 'touchstart'].forEach(function (t) { document.addEventListener(t, function () { h.classList.remove('kb'); }, { passive: true }); });
})();

/* Accordions: smooth slide open/close, one item open at a time in each group. */
(function () {
	var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
	var all = [].slice.call(document.querySelectorAll('details'));
	// Native <details name> closes siblings instantly; we close them ourselves so they can slide shut.
	all.forEach(function (d) { if (d.hasAttribute('name')) { d.removeAttribute('name'); } });
	// Start with at most one open item per group
	var seen = [];
	all.forEach(function (d) { if (d.open) { if (seen.indexOf(d.parentNode) > -1) { d.open = false; } else { seen.push(d.parentNode); } } });

	function closedH(d) { var o = d.open; d.open = false; var h = d.offsetHeight; d.open = o; return h; }
	function body(d) { return [].filter.call(d.children, function (c) { return c.tagName !== 'SUMMARY'; }); }
	function run(d, open) {
		if (d._ks) { d._ks(); }
		if (reduce || !d.animate) { d.open = open; return; }
		var from = d.offsetHeight;
		if (open) { d.open = true; }
		var to = open ? d.offsetHeight : closedH(d);
		var dur = open ? 420 : 340, anims = [];
		d.classList.toggle('is-closing', !open);
		d.style.overflow = 'hidden'; d.style.boxSizing = 'border-box';
		anims.push(d.animate({ height: [from + 'px', to + 'px'] }, { duration: dur, easing: 'cubic-bezier(.22,.8,.24,1)', fill: 'forwards' }));
		body(d).forEach(function (c) {
			anims.push(c.animate(open ? { opacity: [0, 1], transform: ['translateY(-8px)', 'none'] } : { opacity: [1, 0], transform: ['none', 'translateY(-6px)'] },
				{ duration: open ? 360 : 220, delay: open ? 60 : 0, easing: 'ease-out', fill: 'both' }));
		});
		// Finish on a timer, so the item always ends fully open or closed even if the browser pauses animations
		var t = setTimeout(done, dur + 40);
		function done() {
			clearTimeout(t); d._ks = null;
			anims.forEach(function (x) { x.cancel(); });
			if (!open) { d.open = false; }
			d.classList.remove('is-closing'); d.style.overflow = ''; d.style.boxSizing = '';
		}
		d._ks = done;
	}
	document.addEventListener('click', function (e) {
		var s = e.target.closest && e.target.closest('summary');
		if (!s || !s.parentNode || s.parentNode.tagName !== 'DETAILS') { return; }
		var d = s.parentNode;
		e.preventDefault();
		var opening = !d.open || d.classList.contains('is-closing');
		if (opening) {
			[].forEach.call(d.parentNode.children, function (x) { if (x !== d && x.tagName === 'DETAILS' && x.open && !x.classList.contains('is-closing')) { run(x, false); } });
		}
		run(d, opening);
	});
})();
