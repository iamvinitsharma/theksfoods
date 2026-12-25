/**
 * KS Khandaan: "From flower to your plate" (homepage).
 * Desktop with motion: the section pins for six screens of scroll. Each step's photo wipes up
 * inside the arch while the previous copy lifts away and the next arrives; a gold thread fills
 * the rail underneath, and a few real saffron threads drift at different speeds.
 * Phones, reduced motion, no GSAP: the plain vertical timeline in the markup is the experience.
 */
(function () {
	'use strict';
	var sec = document.querySelector('[data-f2p]');
	var gsap = window.gsap, ST = window.ScrollTrigger;
	if (!sec || !gsap || !ST) { return; }
	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
	gsap.registerPlugin(ST);

	var mm = gsap.matchMedia();
	mm.add('(min-width: 901px)', function () {
		sec.classList.add('is-scene');
		var steps = gsap.utils.toArray('[data-f2p-step]', sec);
		var dots = gsap.utils.toArray('.f2p__rail li', sec);
		var fill = sec.querySelector('.f2p__fill');
		var n = steps.length;
		function headH() { var h = document.querySelector('[data-header]'); return h ? h.offsetHeight : 0; }
		sec.style.setProperty('--f2p-top', headH() + 'px');
		var ARCH = 'round 26px';

		steps.forEach(function (st, i) {
			var fig = st.querySelector('.f2p__fig'), img = fig.querySelector('img'), copy = st.querySelector('.f2p__copy');
			gsap.set(st, { zIndex: i + 1 });
			gsap.set(fig, { clipPath: i ? 'inset(100% 0% 0% 0% ' + ARCH + ')' : 'inset(0% 0% 0% 0% ' + ARCH + ')', boxShadow: i ? '0 0 0 #1A0509' : '8px 8px 0 #1A0509' });
			gsap.set(img, { scale: i ? 1.25 : 1 });
			gsap.set(copy.children, { autoAlpha: i ? 0 : 1, y: i ? 40 : 0 });
		});

		var tl = gsap.timeline({
			defaults: { ease: 'none' },
			scrollTrigger: {
				trigger: sec, start: function () { return 'top ' + headH(); }, end: function () { return '+=' + window.innerHeight * (n - 1) * 0.9; },
				pin: sec.querySelector('.f2p__pin'), scrub: 0.7, anticipatePin: 1,
				snap: { snapTo: 1 / (n - 1), duration: { min: 0.25, max: 0.7 }, delay: 0.08, ease: 'power2.inOut' }
			}
		});
		tl.eventCallback('onUpdate', function () {
			var at = Math.round(tl.progress() * (n - 1));
			dots.forEach(function (d, k) { d.classList.toggle('is-on', k <= at); });
		});
		if (dots[0]) { dots[0].classList.add('is-on'); }

		var NO = { immediateRender: false };
		function fx(o) { return Object.assign({}, o, NO); }
		for (var i = 1; i < n; i++) {
			var prev = steps[i - 1], cur = steps[i], at = i - 1;
			var pFig = prev.querySelector('.f2p__fig'), cFig = cur.querySelector('.f2p__fig');
			var pCopy = prev.querySelector('.f2p__copy').children, cCopy = cur.querySelector('.f2p__copy').children;
			tl.fromTo(pCopy, { autoAlpha: 1, y: 0 }, fx({ autoAlpha: 0, y: -36, stagger: 0.05, duration: 0.3, ease: 'power1.in' }), at)
			  .fromTo(pFig.querySelector('img'), { scale: 1 }, fx({ scale: 1.08, duration: 1 }), at)
			  .fromTo(pFig, { boxShadow: '8px 8px 0 #1A0509' }, fx({ boxShadow: '0 0 0 #1A0509', duration: 0.4 }), at + 0.3)
			  .fromTo(cFig, { clipPath: 'inset(100% 0% 0% 0% ' + ARCH + ')' }, fx({ clipPath: 'inset(0% 0% 0% 0% ' + ARCH + ')', duration: 0.7, ease: 'power2.inOut' }), at + 0.15)
			  .fromTo(cFig, { boxShadow: '0 0 0 #1A0509' }, fx({ boxShadow: '8px 8px 0 #1A0509', duration: 0.3 }), at + 0.6)
			  .fromTo(cFig.querySelector('img'), { scale: 1.25 }, fx({ scale: 1, duration: 0.85, ease: 'power2.out' }), at + 0.15)
			  .fromTo(cCopy, { autoAlpha: 0, y: 40 }, fx({ autoAlpha: 1, y: 0, stagger: 0.07, duration: 0.4, ease: 'power2.out' }), at + 0.45);
		}
		if (fill) { tl.fromTo(fill, { scaleX: 0 }, { scaleX: 1, duration: n - 1 }, 0); }

		// real saffron threads drifting at different depths
		[['.f2p__thread--a', -260, 140], ['.f2p__thread--b', 320, -160], ['.f2p__thread--c', -420, 260], ['.f2p__thread--d', 200, 300]].forEach(function (t) {
			var el = sec.querySelector(t[0]); if (!el) { return; }
			tl.to(el, { y: t[1], rotation: '+=' + t[2], duration: n - 1 }, 0);
		});

		return function () { sec.classList.remove('is-scene'); };
	});

	// Phones: each step eases in once as it arrives.
	mm.add('(max-width: 900px)', function () {
		gsap.utils.toArray('[data-f2p-step]', sec).forEach(function (st) {
			gsap.from(st.children, { y: 40, autoAlpha: 0, duration: 0.7, stagger: 0.12, ease: 'power3.out', scrollTrigger: { trigger: st, start: 'top 85%', once: true } });
		});
	});
})();
