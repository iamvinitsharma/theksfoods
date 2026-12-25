/**
 * KS Khandaan: page-wide GSAP motion (homepage).
 * 1. Masala shelf: on desktop the section pins under the header and the spice cards travel sideways
 *    with the scroll; each katori turns as it passes, and a thin bar shows how far along you are.
 * 2. Section headings rise in word by word the first time they scroll into view.
 * 3. Buttons lean slightly towards the pointer (mouse only).
 * 4. Pantry photos in the story section pop in with a small tilt.
 * Reduced motion or no GSAP: nothing here runs, and every section reads as plain, static content.
 */
(function () {
	'use strict';
	var gsap = window.gsap, ST = window.ScrollTrigger;
	if (!gsap || !ST || window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
	gsap.registerPlugin(ST);
	var header = document.querySelector('[data-header]');
	function headH() { return header ? header.offsetHeight : 0; }

	/* 1. Masala shelf --------------------------------------------------------- */
	var sec = document.querySelector('[data-masala]');
	if (sec) {
		var mm = gsap.matchMedia();
		mm.add('(min-width: 901px) and (min-height: 600px)', function () {
			sec.classList.add('is-scene');
			sec.style.setProperty('--masala-top', headH() + 'px');
			var track = sec.querySelector('[data-masala-track]'), fill = sec.querySelector('[data-masala-fill]');
			function dist() { return Math.max(0, track.scrollWidth - document.documentElement.clientWidth); }
			var move = gsap.to(track, {
				x: function () { return -dist(); }, ease: 'none',
				scrollTrigger: {
					trigger: sec, start: function () { return 'top ' + headH(); }, end: function () { return '+=' + dist(); },
					pin: sec.querySelector('.masala__pin'), scrub: 1, anticipatePin: 1, fastScrollEnd: true, invalidateOnRefresh: true, refreshPriority: 1,
					onUpdate: function (st) { if (fill) { gsap.set(fill, { scaleX: st.progress }); } }
				}
			});
			gsap.utils.toArray('.masala__card', sec).forEach(function (card) {
				var bowl = card.querySelector('.masala__bowl img');
				if (bowl) {
					gsap.fromTo(bowl, { rotate: -40 }, { rotate: 40, ease: 'none', force3D: true, scrollTrigger: { trigger: card, containerAnimation: move, start: 'left right', end: 'right left', scrub: true } });
				}
				gsap.fromTo(card, { y: 36 }, { y: 0, ease: 'power2.out', force3D: true, scrollTrigger: { trigger: card, containerAnimation: move, start: 'left 98%', end: 'left 70%', scrub: true } });
			});
			return function () { sec.classList.remove('is-scene'); gsap.set(track, { clearProps: 'transform' }); };
		});
	}

	/* 2. Headings rise word by word ------------------------------------------- */
	gsap.utils.toArray('main .h2').forEach(function (h) {
		if (h.closest('.f2p') || h.dataset.split) { return; }
		h.dataset.split = '1';
		var words = h.textContent.trim().split(/\s+/);
		h.setAttribute('aria-label', h.textContent.trim());
		h.innerHTML = words.map(function (w) { return '<span class="w" aria-hidden="true">' + w.replace(/&/g, '&amp;').replace(/</g, '&lt;') + '</span>'; }).join(' ');
		gsap.set(h.querySelectorAll('.w'), { display: 'inline-block' });
		gsap.from(h.querySelectorAll('.w'), {
			y: 46, rotate: 6, autoAlpha: 0, duration: 0.7, ease: 'back.out(1.8)', stagger: 0.07,
			scrollTrigger: { trigger: h, start: 'top 88%', once: true }
		});
	});

	/* 3. Buttons lean towards the pointer ------------------------------------- */
	if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
		gsap.utils.toArray('main .btn').forEach(function (b) {
			var xTo = gsap.quickTo(b, 'x', { duration: 0.4, ease: 'power3' }), yTo = gsap.quickTo(b, 'y', { duration: 0.4, ease: 'power3' });
			b.addEventListener('mousemove', function (e) {
				var r = b.getBoundingClientRect();
				xTo((e.clientX - r.left - r.width / 2) * 0.22); yTo((e.clientY - r.top - r.height / 2) * 0.3);
			});
			b.addEventListener('mouseleave', function () { xTo(0); yTo(0); });
		});
	}

	/* 4. Story pantry photos pop in ------------------------------------------- */
	var ph = gsap.utils.toArray('.story__pantry li');
	if (ph.length) {
		gsap.from(ph, { y: 40, rotate: function (i) { return [-6, 4, -3][i % 3]; }, autoAlpha: 0, duration: 0.8, ease: 'back.out(1.6)', stagger: 0.12,
			scrollTrigger: { trigger: '.story__pantry', start: 'top 85%', once: true } });
	}

	/* 5. Basmati: bands slide along their diagonal, the plate turns, the pack drifts up ------- */
	var bas = document.querySelector('[data-basmati]');
	if (bas) {
		var tl = gsap.timeline({ defaults: { ease: 'none' }, scrollTrigger: { trigger: bas, start: 'top bottom', end: 'bottom top', scrub: 0.8 } });
		tl.fromTo('.basmati__band--a', { xPercent: -12, yPercent: 10 }, { xPercent: 6, yPercent: -6 }, 0)
		  .fromTo('.basmati__band--b', { xPercent: 10, yPercent: -8 }, { xPercent: -6, yPercent: 6 }, 0)
		  .fromTo('[data-bas-plate] img', { rotate: -25 }, { rotate: 25 }, 0)
		  .fromTo('[data-bas-pack]', { yPercent: 18, rotate: -4 }, { yPercent: -8, rotate: -11 }, 0)
		  .fromTo('.basmati__hi', { xPercent: 10 }, { xPercent: -10 }, 0);
		gsap.from('[data-bas-plate]', { scale: .6, autoAlpha: 0, duration: 1, ease: 'back.out(1.5)', scrollTrigger: { trigger: bas, start: 'top 70%', once: true } });
	}

	/* 6. Combos: packs drop onto the shelf one after another ------------------------------- */
	var ch = document.querySelector('[data-combo-hero]');
	if (ch) {
		gsap.from(ch.querySelectorAll('.combo-pack'), { yPercent: -40, autoAlpha: 0, duration: .8, ease: 'back.out(1.6)', stagger: .12, clearProps: 'transform,opacity,visibility', scrollTrigger: { trigger: ch, start: 'top 75%', once: true } });
		gsap.from(ch.querySelector('.combo-hero__save'), { scale: 0, rotate: -40, duration: .7, delay: .6, ease: 'back.out(2)', clearProps: 'transform', scrollTrigger: { trigger: ch, start: 'top 75%', once: true } });
	}

	// Pinned scenes are built in three files; sort them into page order so each pin's spacing is counted.
	ST.sort(); ST.refresh();
	window.addEventListener('load', function () { ST.sort(); ST.refresh(); });
})();
