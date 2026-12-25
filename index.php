<?php
require_once __DIR__ . '/inc/data.php';
require_once __DIR__ . '/inc/card.php';
$page = array(
	'title'   => 'Saffron, Basmati Rice & Indian Spices Online | KS Khandaan',
	'desc'    => 'Shop premium saffron (kesar), a saffron rice kit, premium basmati rice and Indian spices online from KS Khandaan. Pan-India delivery and secure payments.',
	'path'    => '',
	'class'   => 'is-home',
	'nav'     => 'home',
	'journey' => true,
	'preload' => ks_img('brand/saffron-bottle.webp'),
);
include __DIR__ . '/inc/header.php';
$all = array('premium-saffron-kesar', 'khandaan-saffron-bottle', 'khandaan-saffron-capsules', 'khandaan-saffron-5g', 'saffron-rice-kit', 'premium-basmati-rice', 'turmeric-powder', 'red-chilli-powder', 'whole-cumin-jeera', 'garam-masala');
?>
<main id="main">

<!-- Hero slider: full-bleed photographs, nothing cut out -->
<section class="slider" data-slider aria-roledescription="carousel" aria-label="Featured">
	<div class="slider__track">
		<article class="slide slide--pack is-on" aria-roledescription="slide" aria-label="1 of 4" style="--slide-bg:#FFD9D2">
			<div class="slide__art slide__art--duo" aria-hidden="true">
				<img src="<?php echo ks_img('brand/saffron-bottle.webp'); ?>" alt="" width="486" height="1100" fetchpriority="high">
				<img src="<?php echo ks_img('brand/saffron-5g.webp'); ?>" alt="" width="700" height="991">
			</div>
			<div class="wrap slide__copy">
				<p class="kicker">KS Khandaan saffron</p>
				<h1 class="slide__h">The Royal Essence<br> of Every Meal.</h1>
				<p>Kesar for biryani, kheer, kesar milk and every festive sweet in between.</p>
				<a class="btn btn--red" href="<?php echo ks_url('shop.php?cat=saffron'); ?>">Shop saffron <?php echo ks_icon('arrow', 18); ?></a>
			</div>
		</article>
		<article class="slide slide--pack" aria-roledescription="slide" aria-label="2 of 4" style="--slide-bg:#FCD44B">
			<div class="slide__art" aria-hidden="true"><img src="<?php echo ks_img('brand/saffron-capsules.webp'); ?>" alt="" width="700" height="933" loading="lazy"></div>
			<div class="wrap slide__copy">
				<p class="kicker">New pack</p>
				<h2 class="slide__h">One capsule,<br> one pot.</h2>
				<p>Khandaan Saffron in ten sealed capsules, so every biryani and kheer gets a fresh pinch.</p>
				<a class="btn btn--red" href="<?php echo ks_url('product.php?p=khandaan-saffron-capsules'); ?>">Shop the capsules</a>
			</div>
		</article>
		<article class="slide slide--pack" aria-roledescription="slide" aria-label="3 of 4" style="--slide-bg:#D6EDFF">
			<div class="slide__art slide__art--bag" aria-hidden="true">
				<img src="<?php echo ks_img('packs/basmati.webp'); ?>" alt="" width="600" height="900" loading="lazy">
			</div>
			<div class="wrap slide__copy">
				<p class="kicker">Basmati rice</p>
				<h2 class="slide__h">Every Grain<br> Counts.</h2>
				<p>Long, fragrant basmati that cooks up separate and fluffy, for pulao, biryani and the Sunday thali.</p>
				<a class="btn btn--red" href="<?php echo ks_url('shop.php?cat=basmati'); ?>">Shop basmati rice</a>
			</div>
		</article>
		<article class="slide slide--pack" aria-roledescription="slide" aria-label="4 of 4" style="--slide-bg:#F4EBDC">
			<div class="slide__art slide__art--trio slide__art--packs" aria-hidden="true">
				<img src="<?php echo ks_img('packs/jeera.webp'); ?>" alt="" width="655" height="900" loading="lazy">
				<img src="<?php echo ks_img('packs/chilli.webp'); ?>" alt="" width="655" height="900" loading="lazy">
				<img src="<?php echo ks_img('packs/turmeric.webp'); ?>" alt="" width="655" height="900" loading="lazy">
			</div>
			<div class="wrap slide__copy">
				<p class="kicker">Indian spices</p>
				<h2 class="slide__h">Spice for<br> Every Kitchen.</h2>
				<p>Turmeric, red chilli, whole jeera and garam masala, for the dal, sabzi and tadka you cook every day.</p>
				<a class="btn btn--red" href="<?php echo ks_url('shop.php?cat=spices'); ?>">Shop spices</a>
			</div>
		</article>
	</div>
	<div class="wrap slider__nav">
		<p class="slider__count" aria-hidden="true"><b data-slide-now>01</b> / 04</p>
		<div class="slider__dots" role="tablist" aria-label="Choose slide">
			<button type="button" role="tab" aria-selected="true" aria-label="Slide 1"></button>
			<button type="button" role="tab" aria-selected="false" aria-label="Slide 2"></button>
			<button type="button" role="tab" aria-selected="false" aria-label="Slide 3"></button>
			<button type="button" role="tab" aria-selected="false" aria-label="Slide 4"></button>
		</div>
		<div class="slider__arrows">
			<button type="button" class="arrowbtn arrowbtn--prev" data-prev aria-label="Previous slide"><?php echo ks_icon('arrow', 20); ?></button>
			<button type="button" class="arrowbtn" data-next aria-label="Next slide"><?php echo ks_icon('arrow', 20); ?></button>
		</div>
	</div>
</section>

<!-- USP bar: only true, checkable statements -->
<section class="usp" aria-label="Shopping with KS Khandaan">
	<div class="usp__track">
		<?php $usp = array('Pan-India delivery', 'Secure payments', 'UPI, cards and COD', 'Carefully packed', 'Saffron, basmati and spices');
		for ($r = 0; $r < 2; $r++) : foreach ($usp as $u) : ?>
		<span<?php echo $r ? ' aria-hidden="true"' : ''; ?>><?php echo ks_e($u); ?></span>
		<?php endforeach; endfor; ?>
	</div>
</section>

<!-- Categories -->
<section class="sec cats" aria-labelledby="cats-h" data-carousel data-autoplay>
	<div class="wrap">
		<div class="sec__head">
			<div>
				<p class="kicker">Shop by category</p>
				<h2 id="cats-h" class="h2">Find your flavour.</h2>
			</div>
			<div class="carousel__arrows">
				<button type="button" class="arrowbtn arrowbtn--prev" data-prev aria-label="Scroll back"><?php echo ks_icon('arrow', 20); ?></button>
				<button type="button" class="arrowbtn" data-next aria-label="Scroll forward"><?php echo ks_icon('arrow', 20); ?></button>
			</div>
		</div>
	</div>
	<ul class="carousel__track cats__track" data-track>
			<?php
			// Tiles marked 'mock' use another brand's photo as a stand-in until KS Khandaan's own shoot.
			$tiles = array(
				array('Saffron', 'shop.php?cat=saffron', 'photos/saffron-crocus-strands.webp', '#FFD9D2', false, '#B3141C'),
				array('Saffron capsules', 'product.php?p=khandaan-saffron-capsules', 'brand/saffron-capsules.webp', '#FFE58A', false, '#8A5A00'),
				array('Spice combos', 'shop.php?cat=combos', 'combos/daily-essentials-combo.webp', '#FFF1B8', false, '#9A6B00'),
				array('Saffron rice kit', 'product.php?p=saffron-rice-kit', 'packs/tile-rice-kit.webp', '#D9EFC4', false, '#3F6B1F'),
				array('Basmati rice', 'shop.php?cat=basmati', 'packs/tile-basmati.webp', '#D6EDFF', false, '#233F8F'),
				array('Whole spices', 'shop.php?cat=spices', 'packs/tile-whole.webp', '#E7DAFF', false, '#5B2BA8'),
				array('Powdered spices', 'shop.php?cat=spices', 'packs/tile-powder.webp', '#FFE0C2', false, '#B8530A'),
			);
			foreach ($tiles as $t) : ?>
			<li class="carousel__item cat" style="--tint:<?php echo $t[3]; ?>;--edge:<?php echo $t[5]; ?>">
				<a href="<?php echo ks_url($t[1]); ?>">
					<span class="cat__img"><img src="<?php echo ks_img($t[2]); ?>" alt="" loading="lazy" width="480" height="480"><?php if ($t[4]) : ?><small class="cat__mock">Placeholder photo</small><?php endif; ?></span>
					<span class="cat__name"><?php echo ks_e($t[0]); ?><?php echo ks_icon('arrow', 18); ?></span>
				</a>
			</li>
			<?php endforeach; ?>
		</ul>
</section>

<!-- Combos: the bestseller as a wide banner with its packs on a shelf, the rest as pack cards. Prices are SAMPLE. -->
<?php
$cmb = array_values(array_filter($KS_PRODUCTS, function ($p) { return $p['cat'] === 'combos'; }));
$top = array_shift($cmb); $tv = $top['variants'][0];
?>
<section class="sec combos" id="combos" aria-labelledby="combo-h">
	<div class="wrap">
		<div class="sec__head">
			<div>
				<p class="kicker">Save with combos</p>
				<h2 id="combo-h" class="h2">Spice Combos.</h2>
			</div>
			<a class="btn btn--ghost combos__all" href="<?php echo ks_url('shop.php?cat=combos'); ?>">All combos <?php echo ks_icon('arrow', 18); ?></a>
		</div>

		<article class="combo-hero" data-combo-hero>
			<span class="combo-hero__band" aria-hidden="true"></span>
			<div class="combo-hero__copy">
				<p class="combo-hero__tag">Bestseller combo</p>
				<h3 class="combo-hero__h"><a href="<?php echo ks_url('product.php?p=' . $top['slug']); ?>"><?php echo ks_e($top['name']); ?></a></h3>
				<p class="combo-hero__p"><?php echo ks_e($top['short']); ?></p>
				<ul class="combo-hero__items"><?php foreach ($top['items'] as $it) : ?><li><?php echo ks_e($it); ?></li><?php endforeach; ?></ul>
				<div class="combo-hero__buy">
					<p class="combo-hero__price"><b><?php echo ks_inr($tv['price']); ?></b> <s><?php echo ks_inr($tv['mrp']); ?></s> <small><?php echo ks_e($tv['label']); ?></small></p>
					<button type="button" class="btn btn--sun" data-add="<?php echo (int) $top['id']; ?>" data-v="0"><?php echo ks_icon('bag', 18); ?> Add combo</button>
				</div>
			</div>
			<div class="combo-hero__shelf">
				<p class="combo-hero__save">Save<br><b><?php echo ks_inr($tv['mrp'] - $tv['price']); ?></b></p>
				<div class="combo-hero__packs">
					<?php foreach ($top['packs'] as $i => $pk) : ?><img class="combo-pack" style="--i:<?php echo $i; ?>" src="<?php echo ks_img($pk); ?>" alt="" decoding="async"><?php endforeach; ?>
				</div>
				<span class="combo-hero__plank" aria-hidden="true"></span>
			</div>
		</article>

		<ul class="combos__row">
			<?php foreach ($cmb as $c) : $v = $c['variants'][0]; $n = count($c['packs']); ?>
			<li class="combo-card" style="--bg:<?php echo $c['bg']; ?>">
				<a class="combo-card__stage" href="<?php echo ks_url('product.php?p=' . $c['slug']); ?>" tabindex="-1" aria-hidden="true">
					<span class="combo-card__save">Save <?php echo ks_inr($v['mrp'] - $v['price']); ?></span>
					<span class="combo-card__packs" data-n="<?php echo $n; ?>">
						<?php foreach ($c['packs'] as $i => $pk) : ?><img class="combo-pack" style="--i:<?php echo $i; ?>" src="<?php echo ks_img($pk); ?>" alt="" decoding="async"><?php endforeach; ?>
					</span>
				</a>
				<div class="combo-card__body">
					<h3 class="combo-card__h"><a href="<?php echo ks_url('product.php?p=' . $c['slug']); ?>"><?php echo ks_e($c['name']); ?></a></h3>
					<p class="combo-card__items"><?php echo ks_e(implode(', ', $c['items'])); ?></p>
					<p class="combo-card__price"><b><?php echo ks_inr($v['price']); ?></b> <s><?php echo ks_inr($v['mrp']); ?></s></p>
					<button type="button" class="btn btn--red combo-card__add" data-add="<?php echo (int) $c['id']; ?>" data-v="0"><?php echo ks_icon('bag', 18); ?> Add combo</button>
				</div>
			</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<!-- Saffron pour (built like the Makhira pack-to-bowl journey): the bottle tilts, real threads
     stream down the page margin past the range, and land in a brass handi of basmati that
     turns gold. Nothing is pinned. Without JS or with reduced motion the handi shows finished. -->
<div class="pour" data-pour>

<section class="pourstart" aria-labelledby="pour-h">
	<div class="wrap pourstart__in">
		<div class="pourstart__copy">
			<p class="kicker">The saffron pour</p>
				<h2 id="pour-h" class="h2">Small Strands. Extraordinary Flavour.</h2>
			<p class="lead">A pinch of KS Khandaan saffron is enough for a whole pot of rice. Scroll down and watch it pour.</p>
			<a class="btn btn--red" href="<?php echo ks_url('shop.php?cat=saffron'); ?>">Shop saffron</a>
		</div>
		<div class="pourstart__art">
			<span class="pourstart__tile" aria-hidden="true"></span>
			<a class="pourstart__bottle" data-pour-bottle href="<?php echo ks_url('product.php?p=khandaan-saffron-bottle'); ?>" aria-label="Khandaan Saffron, glass bottle">
				<span class="pourstart__shake" data-pour-shake>
					<img class="pourstart__body" src="<?php echo ks_img('journey/bottle-body.webp'); ?>" alt="" width="486" height="894" loading="lazy">
					<img class="pourstart__cap" data-pour-cap src="<?php echo ks_img('journey/bottle-cap.webp'); ?>" alt="" width="486" height="222" loading="lazy">
				</span>
			</a>
		</div>
	</div>
</section>

<section class="handisec" aria-labelledby="handi-h">
	<div class="wrap handisec__in">
		<div class="handisec__copy">
			<p class="kicker">From the kitchen</p>
				<h2 id="handi-h" class="h2">Gold in Every Grain.</h2>
			<p class="lead">Bloom a pinch in warm milk, pour it over the rice, cover and rest. The basmati turns gold and the whole kitchen smells of kesar.</p>
			<div class="handisec__ctas">
				<a class="btn btn--red" href="<?php echo ks_url('shop.php?cat=saffron'); ?>">Shop saffron</a>
				<a class="btn btn--ghost" href="<?php echo ks_url('product.php?p=saffron-rice-kit'); ?>">Get the rice kit</a>
			</div>
		</div>
		<div class="handisec__art">
			<figure class="handi" data-handi>
					<img class="handi__img handi__white" src="<?php echo ks_img('photos/saffron-rice.webp'); ?>" alt="Basmati rice cooked with saffron, cashews and raisins, in a steel bowl" width="1400" height="1050" loading="eager" decoding="async">
					<img class="handi__img handi__gold" src="<?php echo ks_img('photos/saffron-rice.webp'); ?>" alt="" aria-hidden="true" width="1400" height="1050" loading="eager" decoding="async">
					<figcaption class="handi__tag">Placeholder photo</figcaption>
				</figure>
			<div class="handi__steam" aria-hidden="true"><span></span><span></span><span></span></div>
		</div>
	</div>
</section>

<div class="pour__layer" aria-hidden="true"><canvas class="pour__canvas" data-pour-canvas data-atlas="<?php echo ks_img('journey/strands.webp'); ?>"></canvas></div>
</div>

<!-- Range carousel -->
<section class="sec range" aria-labelledby="range-h" data-carousel data-autoplay>
	<div class="wrap">
		<div class="sec__head">
			<div>
				<h2 id="range-h" class="h2">Start with these.</h2>
				<p class="lead">Tried once, back in the kitchen every week. Start here.</p>
			</div>
			<div class="carousel__arrows">
				<button type="button" class="arrowbtn arrowbtn--prev" data-prev aria-label="Scroll back"><?php echo ks_icon('arrow', 20); ?></button>
				<button type="button" class="arrowbtn" data-next aria-label="Scroll forward"><?php echo ks_icon('arrow', 20); ?></button>
			</div>
		</div>
	</div>
	<ul class="carousel__track" data-track>
		<?php foreach ($all as $slug) : $p = ks_product($slug); ?>
		<li class="carousel__item"><?php echo ks_card($p); ?></li>
		<?php endforeach; ?>
	</ul>
	<div class="wrap carousel__foot">
		<div class="carousel__count" aria-hidden="true">
			<button type="button" class="arrowbtn arrowbtn--prev arrowbtn--sm" data-prev tabindex="-1"><?php echo ks_icon('arrow', 16); ?></button>
			<span><b data-count-now>01</b> / <?php echo str_pad(count($all), 2, '0', STR_PAD_LEFT); ?></span>
			<button type="button" class="arrowbtn arrowbtn--sm" data-next tabindex="-1"><?php echo ks_icon('arrow', 16); ?></button>
		</div>
		<span class="carousel__bar" aria-hidden="true"><i data-count-bar></i></span>
		<a class="btn btn--red" href="<?php echo ks_url('shop.php'); ?>">Shop all <?php echo ks_icon('arrow', 18); ?></a>
	</div>
</section>



<!-- Saffron rice kit: bordered feature card -->
<section class="kit" aria-labelledby="kit-h">
	<div class="wrap">
		<div class="kit__card">
			<div class="kit__copy">
				<p class="kicker kicker--sun">Saffron rice kit</p>
				<h2 id="kit-h" class="h2">Royal Flavours. Made Effortless.</h2>
				<p class="lead">Basmati, saffron and whole spices in one box, measured for one pot of golden rice.</p>
				<ul class="pills">
					<li>Rinse and soak the rice</li>
					<li>Bloom the saffron in warm milk</li>
					<li>Cook, pour, cover and rest</li>
				</ul>
				<div class="kit__buy">
					<button class="btn btn--sun" type="button" data-add="201">Add the kit <?php echo ks_icon('arrow', 18); ?></button>
					<p class="kit__price"><b><?php echo ks_inr(399); ?></b> <s><?php echo ks_inr(449); ?></s></p>
				</div>
				<p class="kit__note">Steps are a placeholder until the final pack instructions arrive.</p>
			</div>
			<div class="kit__art">
				<span class="kit__sun" aria-hidden="true"></span>
				<img class="kit__photo" src="<?php echo ks_img('packs/kit-photo.webp'); ?>" alt="KS Khandaan Saffron Rice Kit, bag and pouch" width="1000" height="1000" loading="lazy">
			</div>
		</div>
	</div>
</section>

<!-- Basmati: one deep colour, two rounded diagonal bands, the pack card beside a plated dish -->
<section class="basmati basmati--v2" aria-labelledby="bas-h" data-basmati>
	<span class="basmati__band basmati__band--a" aria-hidden="true"></span>
	<span class="basmati__band basmati__band--b" aria-hidden="true"></span>
	<span class="basmati__hi" lang="hi" aria-hidden="true">बासमती</span>
	<div class="wrap basmati__in">
		<div class="basmati__copy">
			<p class="kicker kicker--sun">Basmati rice</p>
			<h2 id="bas-h" class="h2">Every Grain Counts.</h2>
			<p class="lead">Long, slender basmati for the biryani, pulao and jeera rice your family asks for.</p>
			<ul class="basmati__points">
				<li>Long, slender grains</li>
				<li>For biryani, pulao and jeera rice</li>
				<li>Rinse, soak 30 minutes, then cook</li>
				<li>1 kg and 5 kg packs</li>
			</ul>
			<a class="btn btn--sun" href="<?php echo ks_url('product.php?p=premium-basmati-rice'); ?>">Shop basmati rice <?php echo ks_icon('arrow', 18); ?></a>
		</div>
		<div class="basmati__stage">
			<figure class="basmati__plate" data-bas-plate>
				<img src="<?php echo ks_img('photos/saffron-rice.webp'); ?>" alt="Basmati cooked with saffron, cashews and raisins" width="1400" height="1050" loading="lazy">
			</figure>
			<figure class="basmati__pack" data-bas-pack>
				<img src="<?php echo ks_img('packs/basmati.webp'); ?>" alt="KS Khandaan Basmati Rice, 1 kg pack" width="600" height="900" loading="lazy">
			</figure>
		</div>
	</div>
</section>

<!-- Spoon banner: six wooden spoons across the top, the words in the white space below -->
<section class="spoonband" aria-labelledby="spoon-h">
	<img class="spoonband__img" src="<?php echo ks_img('photos/spoons-wood.webp'); ?>" alt="Mustard seeds, black pepper, green cardamom, chilli powder, cloves and turmeric on six wooden spoons" width="900" height="600" loading="lazy">
	<div class="wrap spoonband__copy">
		<p class="kicker">Indian spices</p>
		<h2 id="spoon-h" class="h2">A Spoonful of Everything.</h2>
		<p class="lead">Rai, kali mirch, elaichi, lal mirch, laung and haldi: whole and ground spices for every dish you cook.</p>
		<a class="btn btn--red" href="<?php echo ks_url('shop.php?cat=spices'); ?>">Shop spices <?php echo ks_icon('arrow', 18); ?></a>
	</div>
	<small class="cat__mock spoonband__mock">Reference photo</small>
</section>

<!-- Masala shelf: one card per spice, illustrated katoris. Desktop pins and scrolls sideways; phones swipe.
     The copy says only how each spice is used in Indian cooking. How KS Khandaan makes its masala (method,
     ingredients, purity) is a marked placeholder until the brand confirms it in writing. -->
<section class="masala" id="masala" aria-labelledby="masala-h" data-masala>
	<div class="masala__pin">
		<div class="wrap masala__head">
			<div class="masala__intro">
				<p class="kicker">Indian masala</p>
				<h2 id="masala-h" class="h2">The Masala Dabba.</h2>
				<p class="lead">Every Indian kitchen keeps one: a round tin of small katoris, opened at every meal. Haldi for colour, jeera for the tadka, lal mirch for heat, and a pinch of garam masala to finish.</p>
			</div>
			<aside class="masala__brand" aria-label="How KS Khandaan makes its masala (to be added)">
				<p class="masala__brand-h">How KS Khandaan makes its masala</p>
				<dl>
					<div><dt>Our method</dt><dd>Brand to confirm</dd></div>
					<div><dt>What goes in</dt><dd>Brand to confirm</dd></div>
					<div><dt>What stays out</dt><dd>Brand to confirm</dd></div>
				</dl>
				<p class="masala__brand-n">Placeholder. We'll write this from KS Khandaan's own process details, never from guesses.</p>
			</aside>
		</div>
		<div class="masala__view" data-masala-view>
			<ul class="masala__track" data-masala-track>
				<?php
				$shelf = array(
					array('haldi', 'हल्दी', 'Turmeric', 'The yellow in dal, sabzi and khichdi. A spoonful goes into almost every tadka.', 'product.php?p=turmeric-powder', '#FCE3A0'),
					array('lal-mirch', 'लाल मिर्च', 'Red chilli', 'Colour and heat for curries, chutneys, marinades and the evening pakora.', 'product.php?p=red-chilli-powder', '#F8C8BC'),
					array('jeera', 'जीरा', 'Cumin', 'Crackled in hot ghee, it starts jeera rice, dal tadka and raita.', 'product.php?p=whole-cumin-jeera', '#EBDAC3'),
					array('dhaniya', 'धनिया', 'Coriander', 'Ground coriander seed rounds off gravies and dry sabzis.', 'product.php?p=coriander-powder', '#E4EBC9'),
					array('kasuri-methi', 'कसूरी मेथी', 'Dried fenugreek', 'Crushed between the palms over butter chicken, dal makhani and parathas.', 'product.php?p=kasuri-methi', '#E2E6C6'),
					array('elaichi', 'इलायची', 'Green cardamom', 'Crushed into chai, kheer, biryani and every festive mithai.', 'product.php?p=green-cardamom', '#DDE8C4'),
					array('laung', 'लौंग', 'Cloves', 'Dropped whole into pulao and biryani, and ground into garam masala.', 'product.php?p=cloves-laung', '#EBD5C7'),
					array('kali-mirch', 'काली मिर्च', 'Black pepper', 'For rasam, soups and a fresh crack over the plate.', 'product.php?p=black-pepper', '#DFD8D0'),
					array('garam-masala', 'गरम मसाला', 'Garam masala', 'The warm blend stirred into a curry just before it leaves the stove.', 'product.php?p=garam-masala', '#EDD3BC'),
				);
				foreach ($shelf as $k => $m) : ?>
				<li class="masala__card" style="--bg:<?php echo $m[5]; ?>">
					<a href="<?php echo ks_url($m[4]); ?>">
						<span class="masala__no" aria-hidden="true"><?php echo sprintf('%02d', $k + 1); ?></span>
						<?php $real = is_file(__DIR__ . '/assets/img/spices/real-' . $m[0] . '.webp'); ?>
						<span class="masala__bowl<?php echo $real ? ' is-photo' : ''; ?>"><img src="<?php echo ks_img('spices/' . ($real ? 'real-' : '') . $m[0] . '.webp'); ?>" alt="" width="600" height="600" loading="lazy" decoding="async"></span>
						<span class="masala__hi" lang="hi"><?php echo $m[1]; ?></span>
						<span class="masala__en"><?php echo ks_e($m[2]); ?></span>
						<span class="masala__use"><?php echo ks_e($m[3]); ?></span>
						<span class="masala__go">Shop <?php echo ks_e(strtolower($m[2])); ?> <?php echo ks_icon('arrow', 16); ?></span>
					</a>
				</li>
				<?php endforeach; ?>
				<li class="masala__card masala__card--end">
					<a href="<?php echo ks_url('shop.php?cat=spices'); ?>">
						<span class="masala__end-h">All spices</span>
						<span class="masala__use">Ajwain, rai, dalchini, kasuri methi, Kashmiri chilli, star anise and more.</span>
						<span class="masala__go">Shop all spices <?php echo ks_icon('arrow', 16); ?></span>
					</a>
				</li>
			</ul>
		</div>
		<div class="wrap masala__bar" aria-hidden="true"><b data-masala-fill></b></div>
	</div>
</section>

<!-- Our story -->
<section class="sec story" id="story" aria-labelledby="story-h">
	<div class="wrap story__in">
		<div class="story__left">
			<p class="kicker">Inside KS Khandaan</p>
			<h2 id="story-h" class="h2">Rooted in Tradition.</h2>
			<p class="lead"><span lang="hi">ख़ानदान</span> means family. Recipes are passed down like heirlooms in Indian homes, and so is reaching for kesar, good basmati and the right masala when the occasion matters.</p>
			<ul class="story__pantry">
				<?php foreach (array(array('Saffron', 'shop.php?cat=saffron', 'photos/saffron-bowl-wood.webp', false), array('Basmati rice', 'shop.php?cat=basmati', 'photos/saffron-rice.webp', false), array('Indian spices', 'shop.php?cat=spices', 'photos/masala-dabba-brass.webp', false)) as $pt) : ?>
				<li>
					<a href="<?php echo ks_url($pt[1]); ?>">
						<span class="story__ph<?php echo $pt[3] ? ' story__ph--pack' : ''; ?>"><img src="<?php echo ks_img($pt[2]); ?>" alt="" width="480" height="480" loading="lazy"></span>
						<span class="story__lbl"><?php echo ks_e($pt[0]); ?><?php echo ks_icon('arrow', 16); ?></span>
					</a>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<div class="story__right">
			<h3 class="story__q">How our products reach you</h3>
			<div class="acc">
				<?php foreach (array(array('leaf', 'Where it comes from'), array('star', 'How it is sorted'), array('box', 'How it is packed'), array('lock', 'Quality checks')) as $k => $a) : ?>
				<details name="story-acc"<?php echo $k === 0 ? ' open' : ''; ?>>
					<summary><span class="acc__ic"><?php echo ks_icon($a[0], 18); ?></span><?php echo ks_e($a[1]); ?></summary>
					<p>To be added from verified KS Khandaan information. We will not publish sourcing, grading or testing claims until the brand confirms them.</p>
				</details>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<!-- Farm to plate: a pinned, scrubbed scene on desktop; a vertical timeline on phones and with reduced motion.
     The copy is general saffron knowledge. KS Khandaan's own origin, sorting and testing details are placeholders. -->
<section class="f2p" id="farm-to-plate" aria-labelledby="f2p-h" data-f2p>
	<div class="f2p__pin">
		<span class="f2p__thread f2p__thread--a" aria-hidden="true"></span>
		<span class="f2p__thread f2p__thread--b" aria-hidden="true"></span>
		<span class="f2p__thread f2p__thread--c" aria-hidden="true"></span>
		<span class="f2p__thread f2p__thread--d" aria-hidden="true"></span>
		<div class="wrap f2p__head">
			<p class="kicker kicker--sun">Farm to plate</p>
			<h2 id="f2p-h" class="h2">From Flower to Your Plate.</h2>
		</div>
		<ol class="wrap f2p__steps">
			<?php
			$f2p = array(
				array('Bloom', 'It starts with a flower.', 'Saffron is the dried stigma of a single flower, Crocus sativus. It blooms for only a few weeks each autumn.', 'photos/crocus-row.webp', 586, 879, ''),
				array('Pick', 'Picked by hand.', 'The flowers are delicate, so they are gathered by hand, one at a time, while they are fresh.', 'journey/field.webp', 1920, 1280, ''),
				array('Separate', 'Three threads a flower.', 'Each flower holds just three red threads. They are lifted from the petals by hand.', 'journey/flower.webp', 1536, 1451, ''),
				array('Dry', 'Dried to deepen.', 'The threads are dried, which brings out the colour, aroma and flavour that saffron is known for.', 'photos/saffron-crocus-strands.webp', 1024, 1024, ''),
				array('Pack', 'Sealed in glass.', 'KS Khandaan saffron is packed in a glass jar and delivered across India.', 'journey/bottle-body.webp', 486, 894, 'jar'),
				array('Cook', 'Gold on your plate.', 'Soak a pinch in warm milk, pour it over the rice, and watch every grain turn gold.', 'photos/saffron-rice.webp', 1400, 1050, ''),
			);
			foreach ($f2p as $i => $s) : ?>
			<li class="f2p__step" data-f2p-step>
				<figure class="f2p__fig<?php echo $s[6] ? ' f2p__fig--' . $s[6] : ''; ?>">
					<img src="<?php echo ks_img($s[3]); ?>" alt="" width="<?php echo $s[4]; ?>" height="<?php echo $s[5]; ?>" loading="eager" decoding="async">
				</figure>
				<div class="f2p__copy">
					<p class="f2p__big" aria-hidden="true"><?php echo sprintf('%02d', $i + 1); ?></p>
					<p class="f2p__n">Step <?php echo $i + 1; ?> of 6 &middot; <?php echo ks_e($s[0]); ?></p>
					<h3 class="f2p__h"><?php echo ks_e($s[1]); ?></h3>
					<p class="f2p__p"><?php echo ks_e($s[2]); ?></p>
				</div>
			</li>
			<?php endforeach; ?>
		</ol>
		<div class="wrap f2p__foot">
			<ol class="f2p__rail" aria-hidden="true">
				<?php foreach ($f2p as $s) : ?><li><i></i><span><?php echo ks_e($s[0]); ?></span></li><?php endforeach; ?>
				<b class="f2p__fill"></b>
			</ol>
			<p class="f2p__note">Where KS Khandaan's saffron is grown, and how it is sorted and tested, will be added once the brand confirms it.</p>
		</div>
	</div>
</section>

<!-- Recipes: coloured band of dish cards -->
<section class="sec dishes" id="recipes" aria-labelledby="rec-h" data-carousel>
	<div class="wrap">
		<div class="sec__head">
			<div>
				<p class="kicker kicker--light">From our kitchen</p>
				<h2 id="rec-h" class="h2">What are you cooking today?</h2>
				<p class="lead">Everyday dal and jeera rice, Sunday biryani, festive kesar milk. Pick a dish and we'll show you which rice and masala it needs.</p>
			</div>
			<div class="carousel__arrows">
				<button type="button" class="arrowbtn arrowbtn--prev" data-prev aria-label="Previous recipes"><?php echo ks_icon('arrow', 20); ?></button>
				<button type="button" class="arrowbtn" data-next aria-label="More recipes"><?php echo ks_icon('arrow', 20); ?></button>
			</div>
		</div>
	</div>
	<ul class="carousel__track" data-track>
		<?php $tints = array('#FFE58A', '#D6EDFF', '#FFD9D2', '#E7DAFF', '#D9EFC4', '#FFE0C2');
		foreach ($KS_RECIPES as $i => $r) : ?>
		<li class="carousel__item dish">
			<a href="<?php echo ks_url('page.php?p=recipe&r=' . $r['slug']); ?>">
				<span class="dish__img" style="--tint:<?php echo $tints[$i % 6]; ?>"><img src="<?php echo ks_img($r['img']); ?>" alt="" width="600" height="600" loading="lazy"></span>
				<strong><?php echo ks_e($r['title']); ?></strong>
				<small><?php echo ks_e($r['kicker'] . ' · ' . $r['time']); ?></small>
			</a>
		</li>
		<?php endforeach; ?>
	</ul>
	<p class="wrap dishes__all"><a href="<?php echo ks_url('page.php?p=recipes'); ?>">All recipes and guides <?php echo ks_icon('arrow', 18); ?></a></p>
</section>

<!-- Reviews carousel. Only genuine, verified-buyer reviews go in here; the cards below are an empty layout. -->
<section class="sec reviews" aria-labelledby="rev-h" data-carousel data-autoplay>
	<div class="wrap">
		<div class="sec__head">
			<div>
				<p class="kicker">Reviews</p>
				<h2 id="rev-h" class="h2">Word from the kitchen.</h2>
				<p class="lead">Reviews from verified buyers will appear here. We don't publish reviews or ratings we haven't received.</p>
			</div>
			<div class="carousel__arrows">
				<button type="button" class="arrowbtn arrowbtn--prev" data-prev aria-label="Previous reviews"><?php echo ks_icon('arrow', 20); ?></button>
				<button type="button" class="arrowbtn" data-next aria-label="More reviews"><?php echo ks_icon('arrow', 20); ?></button>
			</div>
		</div>
	</div>
	<ul class="carousel__track" data-track>
		<?php for ($i = 1; $i <= 6; $i++) : ?>
		<li class="carousel__item review is-slot">
			<blockquote>Review text from a verified buyer, exactly as they wrote it.</blockquote>
			<p class="review__by"><span class="review__av" aria-hidden="true"><?php echo $i; ?></span><span><strong>Customer name</strong>Verified buyer, city</span></p>
		</li>
		<?php endfor; ?>
	</ul>
	<div class="carousel__dots" data-dots aria-label="Carousel position"></div>
	<p class="wrap reviews__cta"><a class="textlink" href="<?php echo ks_url('product.php?p=premium-saffron-kesar'); ?>#reviews">Review a product you bought</a></p>
</section>

</main>
<?php include __DIR__ . '/inc/footer.php'; ?>
