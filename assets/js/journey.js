/**
 * KS Khandaan: the saffron pour (homepage).
 *
 * Built the same way as the Makhira packet-to-bowl journey. One scrubbed
 * ScrollTrigger drives everything from a single progress value p (0..1), so it
 * is deterministic: scroll down pours, scroll up un-pours. Nothing is pinned.
 *
 *   the cap twists off, then the bottle lifts and tilts (its own short trigger)
 *   p 0.06–0.78  real saffron threads stream from the bottle mouth down the
 *                page margin, past the rice-and-spices range, into the handi
 *                (drawn on a sticky canvas: above section backgrounds, below content)
 *   p 0.74–0.98  the basmati in the brass handi turns gold from the centre,
 *                a pinch of threads settles, steam rises
 *
 * Without JS, with reduced motion or on low-power devices the handi is shown finished.
 * WordPress: enqueue after gsap + ScrollTrigger on the front page only.
 */
(function () {
	'use strict';
	var doc = document, win = window;
	var wrap = doc.querySelector('[data-pour]');
	if (!wrap) { return; }
	var reduce = win.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var lowPower = (navigator.connection && navigator.connection.saveData) || (navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 2);
	var gsap = win.gsap;
	var canvas = wrap.querySelector('[data-pour-canvas]');
	var bottle = wrap.querySelector('[data-pour-bottle]');
	var shaker = wrap.querySelector('[data-pour-shake]');
	var cap = wrap.querySelector('[data-pour-cap]');
	var handi = wrap.querySelector('[data-handi]');
	var gold = handi;
	var garnish = wrap.querySelector('[data-handi-garnish]');
	var handiSec = handi ? handi.closest('section') : null;
	var startSec = bottle ? bottle.closest('section') : null;
	var ctx = canvas && canvas.getContext ? canvas.getContext('2d') : null;
	if (reduce || lowPower || !gsap || !win.ScrollTrigger || !ctx || !bottle || !handi || !gold) { return; }

	gsap.registerPlugin(win.ScrollTrigger);
	wrap.classList.add('is-live');

	var layer = canvas.parentNode;
	var mobile = win.matchMedia('(max-width: 900px)').matches;
	var COUNT = mobile ? 60 : 120;
	var FLOW = mobile ? 1.6 : 2.2;        // path-lengths a thread travels over the whole scroll
	var TILT = 128;                       // degrees
	var HEAD_START = .04, HEAD_END = .58, FILL_START = .6, FILL_END = .96;
	var dpr = Math.min(win.devicePixelRatio || 1, 2);
	var state = { p: 0 };
	var path = [], pathLength = 0, base = 40, sway = 8, sprites = [], lastFill = -1;

	function rnd(i, salt) { var x = Math.sin(i * 127.1 + salt * 311.7) * 43758.5453; return x - Math.floor(x); }
	function clamp01(v) { return v < 0 ? 0 : (v > 1 ? 1 : v); }

	var pieces = [];
	for (var k = 0; k < COUNT; k++) {
		pieces.push({ s: (k + rnd(k, 1) * .8) / COUNT, lat: rnd(k, 2) - .5, size: .7 + rnd(k, 3) * .6, rot: rnd(k, 4) * 6.283, spin: (rnd(k, 5) - .5) * 5, phase: rnd(k, 6) * 6.283, sprite: Math.floor(rnd(k, 7) * 14) });
	}

	// Real saffron threads: 14 cut-outs in a 4x4 atlas of 200px cells.
	var atlas = new Image();
	atlas.onload = function () {
		for (var n = 0; n < 14; n++) {
			var c = doc.createElement('canvas'); c.width = c.height = 220;
			var x = c.getContext('2d');
			x.filter = 'saturate(1.35) brightness(1.18) contrast(1.05)';
			x.shadowColor = 'rgba(60, 12, 0, .3)'; x.shadowBlur = 10; x.shadowOffsetY = 6;
			x.drawImage(atlas, (n % 4) * 200, Math.floor(n / 4) * 200, 200, 200, 10, 6, 200, 200);
			sprites[n] = c;
		}
		draw();
	};
	atlas.src = canvas.getAttribute('data-atlas');

	function rel(el) { var a = el.getBoundingClientRect(), b = layer.getBoundingClientRect(); return { x: a.left - b.left, y: a.top - b.top, w: a.width, h: a.height }; }

	// Catmull-Rom through the waypoints, sampled with cumulative distance.
	function buildPath(points) {
		var out = [], pts = [points[0]].concat(points, [points[points.length - 1]]);
		for (var i = 1; i < pts.length - 2; i++) {
			var p0 = pts[i - 1], p1 = pts[i], p2 = pts[i + 1], p3 = pts[i + 2];
			for (var j = 0; j < 40; j++) {
				var t = j / 40, t2 = t * t, t3 = t2 * t;
				out.push({
					x: .5 * ((2 * p1.x) + (-p0.x + p2.x) * t + (2 * p0.x - 5 * p1.x + 4 * p2.x - p3.x) * t2 + (-p0.x + 3 * p1.x - 3 * p2.x + p3.x) * t3),
					y: .5 * ((2 * p1.y) + (-p0.y + p2.y) * t + (2 * p0.y - 5 * p1.y + 4 * p2.y - p3.y) * t2 + (-p0.y + 3 * p1.y - 3 * p2.y + p3.y) * t3)
				});
			}
		}
		out.push({ x: points[points.length - 1].x, y: points[points.length - 1].y });
		var d = 0; out[0].d = 0;
		for (var n = 1; n < out.length; n++) { d += Math.hypot(out[n].x - out[n - 1].x, out[n].y - out[n - 1].y); out[n].d = d; }
		pathLength = d;
		return out;
	}
	function pointAt(s) {
		var target = s * pathLength, lo = 0, hi = path.length - 1;
		while (hi - lo > 1) { var mid = (lo + hi) >> 1; if (path[mid].d < target) { lo = mid; } else { hi = mid; } }
		var a = path[lo], b = path[hi], f = b.d > a.d ? (target - a.d) / (b.d - a.d) : 0;
		return { x: a.x + (b.x - a.x) * f, y: a.y + (b.y - a.y) * f };
	}

	function geometry() {
		var w = layer.clientWidth, vh = win.innerHeight;
		canvas.width = Math.round(w * dpr); canvas.height = Math.round(vh * dpr);

		// Bottle centre in layer coordinates (offset* ignores the GSAP tilt transform).
		var host = rel(bottle.offsetParent || startSec);
		var cx = host.x + bottle.offsetLeft + bottle.offsetWidth / 2;
		var cy = host.y + bottle.offsetTop + bottle.offsetHeight / 2;
		var half = bottle.offsetHeight / 2, rad = TILT * Math.PI / 180;
		var mouth = { x: cx + half * Math.sin(rad) * .78, y: cy - half * Math.cos(rad) * .78 - 18 };

		var hw = rel(handi);
		var bx = hw.x + hw.w * .5, by = hw.y + hw.h * .5;

		// A straight pour: from the bottle mouth, a gentle arc down into the centre of the handi.
		base = mobile ? 30 : 44;
		sway = mobile ? 10 : 16;
		var dy = by - mouth.y;
		path = buildPath([
			mouth,
			{ x: mouth.x + 18, y: mouth.y + dy * .12 },
			{ x: mouth.x + (bx - mouth.x) * .35 + 10, y: mouth.y + dy * .45 },
			{ x: bx + (mouth.x - bx) * .08, y: mouth.y + dy * .82 },
			{ x: bx, y: by }
		]);
	}

	function fill(p) {
		var f = clamp01((p - FILL_START) / (FILL_END - FILL_START));
		if (Math.abs(f - lastFill) < .002) { return; }
		lastFill = f;
		var e = f * f * (3 - 2 * f);
		handi.style.setProperty('--gold', (e * 135).toFixed(1) + '%');
		if (garnish) { garnish.style.opacity = clamp01((f - .35) / .4).toFixed(2); garnish.style.transform = 'translate(-50%, -50%) translateY(' + ((1 - clamp01((f - .35) / .4)) * -14).toFixed(1) + 'px) scale(' + (.8 + .2 * clamp01((f - .35) / .4)).toFixed(3) + ')'; }
		if (handiSec) { handiSec.classList.toggle('is-done', f > .92); }
	}

	function draw() {
		var p = state.p;
		fill(p);
		if (!path.length) { return; }
		var w = canvas.width / dpr, vh = canvas.height / dpr;
		var top = canvas.getBoundingClientRect().top - layer.getBoundingClientRect().top;
		ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
		ctx.clearRect(0, 0, w, vh);
		var head = clamp01((p - HEAD_START) / (HEAD_END - HEAD_START));
		if (head <= 0) { return; }
		// the bottle runs dry at the end: the stream empties from the top down
		var tail = clamp01((p - .88) / .1);
		for (var i = 0; i < pieces.length; i++) {
			var pc = pieces[i], sp = sprites[pc.sprite];
			if (!sp) { continue; }
			var s = pc.s + p * FLOW; s -= Math.floor(s);
			if (s > head || s < tail) { continue; }
			var pt = pointAt(s);
			if (pt.y - top < -80 || pt.y - top > vh + 80) { continue; }
			var x = pt.x + (Math.sin(s * 26 + pc.phase) * .35 + pc.lat * 2) * sway * (.25 + s * 1.3);
			var yj = pt.y - top + Math.cos(s * 31 + pc.phase) * sway * .25 * s;
			var a = clamp01(s / .02);
			if (head < 1) { a *= clamp01((head - s) / .03); }
			a *= clamp01((1 - s) / .04);
			if (a <= .01) { continue; }
			var size = base * pc.size * (.45 + .55 * clamp01(s / .06));
			ctx.globalAlpha = a;
			ctx.translate(x, yj);
			ctx.rotate(pc.rot + s * pc.spin * 6.283);
			ctx.drawImage(sp, -size / 2, -size / 2, size, size);
			ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
		}
		ctx.globalAlpha = 1;
	}

	// Start from plain white rice; the threads turn it gold.
	handi.style.setProperty('--gold', '0%');
	if (garnish) { garnish.style.opacity = '0'; }

	// The cap twists off, then the bottle lifts and tilts.
	var tl = gsap.timeline({ scrollTrigger: { trigger: startSec, start: 'top 78%', end: function () { return '+=' + Math.round(win.innerHeight * .42); }, scrub: .5 } });
	if (cap) { tl.to(cap, { yPercent: -120, xPercent: 18, rotation: 28, opacity: 0, ease: 'power1.in', duration: .35 }, 0); }
	tl.fromTo(bottle, { rotation: -4, x: 0, y: 0 }, { rotation: TILT, x: 12, y: -30, ease: 'power1.inOut', duration: .65 }, .3);

	// The single source of truth for the stream and the handi.
	gsap.to(state, {
		p: 1, ease: 'none', onUpdate: draw,
		scrollTrigger: { trigger: wrap, start: 'top 35%', end: 'bottom bottom', scrub: .6, invalidateOnRefresh: true, onRefresh: function () { geometry(); draw(); } }
	});

	// While the visitor scrolls and saffron is pouring, the bottle is shaken out like a
	// hand would; shortly after scrolling stops it settles. Runs on the inner element.
	var shakeTween = null, shakeTimer = null;
	function shakeOff() { if (shakeTween) { shakeTween.kill(); shakeTween = null; } gsap.to(shaker, { rotation: 0, x: 0, y: 0, duration: .4, ease: 'power2.out', overwrite: true }); }
	function shakeOn() {
		if (!shakeTween) {
			gsap.killTweensOf(shaker);
			shakeTween = gsap.timeline({ repeat: -1 })
				.to(shaker, { y: 12, rotation: 4, x: 2, duration: .12, ease: 'power1.out' })
				.to(shaker, { y: -16, rotation: -5, x: -3, duration: .16, ease: 'power2.in' })
				.to(shaker, { y: 6, rotation: 2, x: 1, duration: .11, ease: 'power1.out' })
				.to(shaker, { y: -10, rotation: -3, x: -1, duration: .13, ease: 'power2.in' });
		}
		win.clearTimeout(shakeTimer); shakeTimer = win.setTimeout(shakeOff, 320);
	}
	if (shaker) {
		win.addEventListener('scroll', function () {
			var r = startSec.getBoundingClientRect(), vh = win.innerHeight;
			if (r.top < vh * .3 && r.bottom > vh * .1) { shakeOn(); }
		}, { passive: true });
	}

	/* ---- Page motion (GSAP is loaded here anyway) --------------------------------- */
	// Rice kit: the yellow sun turns slowly and the photo straightens as the card scrolls by.
	var kit = doc.querySelector('.kit__card');
	if (kit) {
		gsap.fromTo('.kit__sun', { rotation: -25, scale: .85 }, { rotation: 20, scale: 1.05, ease: 'none', scrollTrigger: { trigger: kit, start: 'top bottom', end: 'bottom top', scrub: true } });
		gsap.fromTo('.kit__photo', { rotation: -7, y: 30 }, { rotation: 2, y: -20, ease: 'none', scrollTrigger: { trigger: kit, start: 'top bottom', end: 'bottom top', scrub: true } });
	}
	// Basmati photo: gentle parallax inside its frame.
	var bas = doc.querySelector('.basmati__photo');
	if (bas) { gsap.fromTo(bas, { yPercent: -8, scale: 1.16 }, { yPercent: 8, scale: 1.16, ease: 'none', scrollTrigger: { trigger: '.basmati', start: 'top bottom', end: 'bottom top', scrub: true } }); }
	// Footer headline: the 3D letters press in once.
	var big = doc.querySelector('.ks-footer__big');
	if (big) { gsap.from(big, { y: 40, autoAlpha: 0, duration: .9, ease: 'power3.out', scrollTrigger: { trigger: big, start: 'top 90%', once: true } }); }

	geometry(); draw();
	win.addEventListener('load', function () { win.ScrollTrigger.refresh(); });
})();
