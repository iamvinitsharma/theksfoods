<?php
/**
 * KS Khandaan prototype — site settings and SAMPLE product data.
 *
 * Everything here is placeholder content for the design prototype. In the
 * WordPress build these map to: Customizer settings (site), WooCommerce
 * products / variations / attributes (products) and product meta (label).
 * Prices are SAMPLE values only — no real payment is processed anywhere.
 */

$KS_BASE = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

$KS_SITE = array(
	'name'        => 'KS Khandaan',
	'domain'      => 'https://theksfoods.com',
	'tagline'     => 'The Royal Essence of Every Meal',
	// Editable in WP: Customizer → Announcement bar.
	'announce'    => array(
		'Pan-India delivery on every order',
		'Free shipping above ₹499',
		'Secure payments — UPI, cards & COD',
		'Premium saffron, carefully packed',
	),
	// Unverified business details stay empty until the brand supplies them.
	'phone'       => '',
	'whatsapp'    => '',
	'email'       => '',
	'address'     => '',
	'fssai'       => '',
	'social'      => array('instagram' => '#', 'facebook' => '#', 'youtube' => '#'),
);

$KS_CATS = array(
	'saffron'    => array('name' => 'Premium Saffron', 'short' => 'Saffron', 'hindi' => 'केसर', 'img' => 'brand/saffron-bottle.webp', 'photo' => 'photos/saffron-plate.webp', 'line' => 'Long crimson threads for colour, aroma and flavour.'),
	'rice-kit'   => array('name' => 'Saffron Rice Kit', 'short' => 'Rice Kit', 'hindi' => 'केसरिया चावल', 'img' => 'packs/rice-kit.webp', 'photo' => 'photos/saffron-bowl-wood.webp', 'line' => 'Everything for a royal saffron rice, in one box.'),
	'basmati'    => array('name' => 'Premium Basmati Rice', 'short' => 'Basmati', 'hindi' => 'बासमती', 'img' => 'packs/basmati.webp', 'photo' => '', 'line' => 'Long, fragrant grains for biryani and pulao.'),
	'combos'     => array('name' => 'Spice Combos', 'short' => 'Combos', 'hindi' => 'कॉम्बो', 'img' => 'combos/daily-essentials-combo.webp', 'photo' => '', 'line' => 'Everyday masalas and whole spices, packed together.'),
	'spices'     => array('name' => 'Indian Spices', 'short' => 'Spices', 'hindi' => 'मसाले', 'img' => 'packs/turmeric.webp', 'photo' => '', 'line' => 'Turmeric, red chilli and everyday kitchen essentials.'),
);

/* SAMPLE catalogue. 'sample' => true marks every price as illustrative. */
$KS_PRODUCTS = array(
	/* Saffron packs: names and net weights as printed on the original packaging; prices are SAMPLE. */
	array(
		'id' => 101, 'slug' => 'premium-saffron-kesar', 'cat' => 'saffron', 'name' => 'Premium Kashmiri Saffron',
		'hindi' => 'केसर', 'img' => 'brand/kashmiri-saffron-jar.webp', 'bg' => '#500C20', 'tone' => 'dark',
		'short' => 'Premium Kashmiri saffron in a keepsake glass jar — deep-red threads for biryani, kheer, kesar milk and sweets. Net wt. 1 g.',
		'variants' => array(
			array('label' => '1 g jar', 'price' => 549, 'mrp' => 649),
		),
		'badge' => 'Hero product', 'gallery' => array('brand/kashmiri-saffron-jar.webp', 'photos/saffron-crocus-strands.webp', 'photos/saffron-plate-close.webp', 'photos/crocus-dark.webp'),
	),
	array(
		'id' => 102, 'slug' => 'khandaan-saffron-bottle', 'cat' => 'saffron', 'name' => 'Khandaan Saffron — Glass Bottle',
		'hindi' => 'केसर', 'img' => 'brand/saffron-bottle.webp', 'bg' => '#F3E4C4', 'tone' => 'light',
		'short' => 'Long red saffron threads in a clear glass bottle, so you can see exactly what you are buying.',
		'variants' => array(
			array('label' => 'Bottle · size TBC', 'price' => 499, 'mrp' => 599),
		),
		'badge' => '', 'gallery' => array('brand/saffron-bottle.webp', 'photos/saffron-plate.webp', 'photos/crocus-basket.webp'),
	),
	array(
		'id' => 103, 'slug' => 'khandaan-saffron-capsules', 'cat' => 'saffron', 'name' => 'Khandaan Saffron — 10 Capsules',
		'hindi' => 'केसर', 'img' => 'brand/saffron-capsules.webp', 'bg' => '#FBE7B5', 'tone' => 'light',
		'short' => 'Ten single-use capsules of saffron (total weight 1 g) — a fresh portion every time you cook.',
		'variants' => array(
			array('label' => '10 capsules · 1 g', 'price' => 599, 'mrp' => 699),
		),
		'badge' => 'Easy portions', 'gallery' => array('brand/saffron-capsules.webp', 'photos/saffron-bowl-wood.webp'),
	),
	array(
		'id' => 104, 'slug' => 'khandaan-saffron-5g', 'cat' => 'saffron', 'name' => 'Khandaan Saffron — 5 g Pack',
		'hindi' => 'केसर', 'img' => 'brand/saffron-5g.webp', 'bg' => '#500C20', 'tone' => 'dark',
		'short' => 'A generous 5 g pack of saffron threads for festive cooking, sweets and the family kitchen.',
		'variants' => array(
			array('label' => '5 g', 'price' => 2399, 'mrp' => 2799),
		),
		'badge' => 'Value pack', 'gallery' => array('brand/saffron-5g.webp', 'photos/saffron-crocus-strands.webp'),
	),
	array(
		'id' => 201, 'slug' => 'saffron-rice-kit', 'cat' => 'rice-kit', 'name' => 'Saffron Rice Kit',
		'hindi' => 'केसरिया चावल', 'img' => 'packs/rice-kit.webp', 'bg' => '#F3E4C4', 'tone' => 'light',
		'short' => 'Basmati, saffron and whole spices portioned for one pot of fragrant saffron rice.',
		'variants' => array(
			array('label' => 'Serves 4', 'price' => 399, 'mrp' => 449),
			array('label' => 'Serves 8', 'price' => 749, 'mrp' => 849),
		),
		'badge' => 'New', 'gallery' => array('packs/rice-kit.webp', 'packs/rice-kit-pouch.webp', 'photos/saffron-bowl-wood.webp'),
	),
	array(
		'id' => 301, 'slug' => 'premium-basmati-rice', 'cat' => 'basmati', 'name' => 'Premium Basmati Rice',
		'hindi' => 'बासमती चावल', 'img' => 'packs/basmati.webp', 'bg' => '#EFE3C8', 'tone' => 'light',
		'short' => 'Extra-long grains that cook up separate, fluffy and fragrant.',
		'variants' => array(
			array('label' => '1 kg', 'price' => 189, 'mrp' => 220),
			array('label' => '5 kg', 'price' => 899, 'mrp' => 1050),
		),
		'badge' => '', 'gallery' => array('packs/basmati.webp', 'photos/saffron-rice.webp'),
	),
	array(
		'id' => 401, 'slug' => 'turmeric-powder', 'cat' => 'spices', 'name' => 'Turmeric Powder',
		'hindi' => 'हल्दी', 'img' => 'packs/turmeric.webp', 'bg' => '#F6D677', 'tone' => 'light',
		'short' => 'Bright, earthy turmeric for dals, sabzis and everyday tadka.',
		'variants' => array(
			array('label' => '100 g', 'price' => 59, 'mrp' => 70),
			array('label' => '200 g', 'price' => 109, 'mrp' => 130),
			array('label' => '500 g', 'price' => 249, 'mrp' => 290),
		),
		'badge' => '', 'gallery' => array('packs/turmeric.webp', 'spices/haldi.webp'),
	),
	array(
		'id' => 402, 'slug' => 'red-chilli-powder', 'cat' => 'spices', 'name' => 'Red Chilli Powder',
		'hindi' => 'लाल मिर्च', 'img' => 'packs/chilli.webp', 'bg' => '#F2B5A6', 'tone' => 'light',
		'short' => 'Vivid colour and a clean, warm heat for curries and marinades.',
		'variants' => array(
			array('label' => '100 g', 'price' => 69, 'mrp' => 80),
			array('label' => '200 g', 'price' => 129, 'mrp' => 150),
			array('label' => '500 g', 'price' => 299, 'mrp' => 340),
		),
		'badge' => '', 'gallery' => array('packs/chilli.webp', 'spices/lal-mirch.webp'),
	),
	array(
		'id' => 403, 'slug' => 'whole-cumin-jeera', 'cat' => 'spices', 'name' => 'Whole Cumin (Jeera)',
		'hindi' => 'जीरा', 'img' => 'packs/jeera.webp', 'bg' => '#E2D2BC', 'tone' => 'light',
		'short' => 'Aromatic seeds for jeera rice, tadka and roasted spice blends.',
		'variants' => array(
			array('label' => '100 g', 'price' => 79, 'mrp' => 95),
			array('label' => '250 g', 'price' => 189, 'mrp' => 220),
		),
		'badge' => '', 'gallery' => array('packs/jeera.webp', 'spices/jeera.webp'),
	),
	array(
		'id' => 404, 'slug' => 'garam-masala', 'cat' => 'spices', 'name' => 'Garam Masala',
		'hindi' => 'गरम मसाला', 'img' => 'spices/garam-masala.webp', 'art' => true, 'bg' => '#E6C2AE', 'tone' => 'light',
		'short' => 'A warm whole-spice blend to finish curries, biryanis and kebabs.',
		'variants' => array(
			array('label' => '100 g', 'price' => 99, 'mrp' => 120),
		),
		'badge' => '', 'gallery' => array('spices/garam-masala.webp'),
	),
	array(
		'id' => 405, 'slug' => 'coriander-powder', 'cat' => 'spices', 'name' => 'Coriander Powder',
		'hindi' => 'धनिया पाउडर', 'img' => 'mock/zoff-coriander.webp', 'bg' => '#E4EBC9', 'tone' => 'light',
		'short' => 'Mild, citrusy ground coriander that rounds off gravies and dry sabzis.',
		'variants' => array(
			array('label' => '100 g', 'price' => 49, 'mrp' => 60),
			array('label' => '200 g', 'price' => 89, 'mrp' => 110),
		),
		'badge' => '', 'gallery' => array('mock/zoff-coriander.webp'),
	),
	array(
		'id' => 406, 'slug' => 'green-cardamom', 'cat' => 'spices', 'name' => 'Green Cardamom (Elaichi)',
		'hindi' => 'हरी इलायची', 'img' => 'packs/cardamom.webp', 'bg' => '#DDE8C4', 'tone' => 'light',
		'short' => 'Whole green pods for chai, kheer, biryani and mithai.',
		'variants' => array(
			array('label' => '50 g', 'price' => 149, 'mrp' => 180),
			array('label' => '100 g', 'price' => 279, 'mrp' => 330),
		),
		'badge' => '', 'gallery' => array('packs/cardamom.webp', 'spices/elaichi.webp'),
	),
	array(
		'id' => 407, 'slug' => 'cloves-laung', 'cat' => 'spices', 'name' => 'Cloves (Laung)',
		'hindi' => 'लौंग', 'img' => 'packs/laung.webp', 'bg' => '#EBD5C7', 'tone' => 'light',
		'short' => 'Whole cloves for pulao, biryani and your own garam masala.',
		'variants' => array(
			array('label' => '50 g', 'price' => 89, 'mrp' => 110),
			array('label' => '100 g', 'price' => 169, 'mrp' => 200),
		),
		'badge' => '', 'gallery' => array('packs/laung.webp', 'spices/laung.webp'),
	),
	array(
		'id' => 408, 'slug' => 'black-pepper', 'cat' => 'spices', 'name' => 'Black Pepper (Kali Mirch)',
		'hindi' => 'काली मिर्च', 'img' => 'packs/kali-mirch.webp', 'bg' => '#DFD8D0', 'tone' => 'light',
		'short' => 'Whole black peppercorns for rasam, soups and a fresh crack over the plate.',
		'variants' => array(
			array('label' => '100 g', 'price' => 119, 'mrp' => 140),
		),
		'badge' => '', 'gallery' => array('packs/kali-mirch.webp', 'spices/kali-mirch.webp'),
	),
	array(
		'id' => 409, 'slug' => 'cinnamon-dalchini', 'cat' => 'spices', 'name' => 'Cinnamon (Dalchini)',
		'hindi' => 'दालचीनी', 'img' => 'spices/dalchini.webp', 'art' => true, 'bg' => '#F0D7C2', 'tone' => 'light',
		'short' => 'Cinnamon sticks for biryani, pulao, chai and slow-cooked curries.',
		'variants' => array(
			array('label' => '50 g', 'price' => 79, 'mrp' => 95),
		),
		'badge' => '', 'gallery' => array('spices/dalchini.webp'),
	),
	array(
		'id' => 410, 'slug' => 'mustard-seeds-rai', 'cat' => 'spices', 'name' => 'Mustard Seeds (Rai)',
		'hindi' => 'राई', 'img' => 'packs/rai.webp', 'bg' => '#EEDFC6', 'tone' => 'light',
		'short' => 'Small seeds that pop in hot oil for South Indian tadka, pickles and achaar.',
		'variants' => array(
			array('label' => '100 g', 'price' => 39, 'mrp' => 48),
		),
		'badge' => '', 'gallery' => array('packs/rai.webp', 'spices/rai.webp'),
	),
	array(
		'id' => 411, 'slug' => 'ajwain', 'cat' => 'spices', 'name' => 'Ajwain (Carom Seeds)',
		'hindi' => 'अजवाइन', 'img' => 'packs/ajwain.webp', 'bg' => '#EFE7D0', 'tone' => 'light',
		'short' => 'Sharp, thyme-like seeds for parathas, pakoras and puris.',
		'variants' => array(
			array('label' => '100 g', 'price' => 59, 'mrp' => 70),
		),
		'badge' => '', 'gallery' => array('packs/ajwain.webp', 'spices/ajwain.webp'),
	),
	array(
		'id' => 412, 'slug' => 'kasuri-methi', 'cat' => 'spices', 'name' => 'Kasuri Methi',
		'hindi' => 'कसूरी मेथी', 'img' => 'spices/kasuri-methi.webp', 'art' => true, 'bg' => '#DEE8C8', 'tone' => 'light',
		'short' => 'Dried fenugreek leaves, crushed over butter chicken, paneer and dal makhani.',
		'variants' => array(
			array('label' => '50 g', 'price' => 49, 'mrp' => 60),
		),
		'badge' => '', 'gallery' => array('spices/kasuri-methi.webp'),
	),
	array(
		'id' => 413, 'slug' => 'kashmiri-red-chilli', 'cat' => 'spices', 'name' => 'Kashmiri Red Chilli',
		'hindi' => 'कश्मीरी लाल मिर्च', 'img' => 'spices/kashmiri-mirch.webp', 'art' => true, 'bg' => '#F6CFC4', 'tone' => 'light',
		'short' => 'Deep red colour with gentle heat, for rogan josh, tandoori and tadka.',
		'variants' => array(
			array('label' => '100 g', 'price' => 89, 'mrp' => 110),
		),
		'badge' => '', 'gallery' => array('spices/kashmiri-mirch.webp'),
	),
	array(
		'id' => 414, 'slug' => 'star-anise', 'cat' => 'spices', 'name' => 'Star Anise (Chakra Phool)',
		'hindi' => 'चक्र फूल', 'img' => 'spices/chakra-phool.webp', 'art' => true, 'bg' => '#ECD8C9', 'tone' => 'light',
		'short' => 'Star-shaped pods with a sweet, liquorice note for biryani and garam masala.',
		'variants' => array(
			array('label' => '50 g', 'price' => 99, 'mrp' => 120),
		),
		'badge' => '', 'gallery' => array('spices/chakra-phool.webp'),
	),
	array(
		'id' => 415, 'slug' => 'cumin-powder', 'cat' => 'spices', 'name' => 'Cumin Powder (Jeera Powder)',
		'hindi' => 'जीरा पाउडर', 'img' => 'packs/jeera-powder.webp', 'bg' => '#EBD9C2', 'tone' => 'light',
		'short' => 'Ground jeera for raita, chaas, chaat and curries.',
		'variants' => array(
			array('label' => '100 g', 'price' => 55, 'mrp' => 65),
		),
		'badge' => '', 'gallery' => array('packs/jeera-powder.webp'),
	),
	array(
		'id' => 416, 'slug' => 'fenugreek-seeds-methi', 'cat' => 'spices', 'name' => 'Fenugreek Seeds (Methi Dana)',
		'hindi' => 'मेथी दाना', 'img' => 'packs/methi.webp', 'bg' => '#E6EBC8', 'tone' => 'light',
		'short' => 'Bitter-sweet seeds for tadka, pickles and sambar.',
		'variants' => array(
			array('label' => '100 g', 'price' => 35, 'mrp' => 42),
		),
		'badge' => '', 'gallery' => array('packs/methi.webp'),
	),
	array(
		'id' => 417, 'slug' => 'fennel-seeds-saunf', 'cat' => 'spices', 'name' => 'Fennel Seeds (Saunf)',
		'hindi' => 'सौंफ', 'img' => 'packs/saunf.webp', 'bg' => '#E3EDC9', 'tone' => 'light',
		'short' => 'Sweet, aniseed-like seeds for after meals, pickles and masala chai.',
		'variants' => array(
			array('label' => '100 g', 'price' => 49, 'mrp' => 58),
		),
		'badge' => '', 'gallery' => array('packs/saunf.webp'),
	),
	array(
		'id' => 501, 'slug' => 'daily-essentials-combo', 'cat' => 'combos', 'name' => 'Daily Essentials Combo',
		'hindi' => 'रोज़ का मसाला', 'img' => 'combos/daily-essentials-combo.webp', 'bg' => '#FCD44B', 'tone' => 'light',
		'short' => 'The five masalas an Indian kitchen opens every day.',
		'packs' => array('packs/sm/chilli.webp', 'packs/sm/turmeric.webp', 'packs/sm/jeera-powder.webp', 'packs/sm/jeera.webp'),
		'items' => array('Haldi', 'Lal mirch', 'Jeera', 'Dhaniya', 'Garam masala'),
		'variants' => array(
			array('label' => '5 × 100 g', 'price' => 299, 'mrp' => 355),
		),
		'badge' => 'Bestseller pick', 'gallery' => array('combos/daily-essentials-combo.webp'),
	),
	array(
		'id' => 502, 'slug' => 'biryani-combo', 'cat' => 'combos', 'name' => 'Biryani Combo',
		'hindi' => 'बिरयानी', 'img' => 'combos/biryani-combo.webp', 'bg' => '#FFD9D2', 'tone' => 'light',
		'short' => 'Basmati, saffron and the whole spices for one big pot of biryani.',
		'packs' => array('packs/sm/basmati.webp', 'brand/saffron-bottle.webp', 'packs/sm/cardamom.webp', 'packs/sm/laung.webp'),
		'items' => array('Basmati rice', 'Saffron', 'Garam masala', 'Elaichi', 'Laung'),
		'variants' => array(
			array('label' => 'Rice 1 kg + 4 spices', 'price' => 699, 'mrp' => 836),
		),
		'badge' => '', 'gallery' => array('combos/biryani-combo.webp'),
	),
	array(
		'id' => 503, 'slug' => 'tadka-combo', 'cat' => 'combos', 'name' => 'Tadka Combo',
		'hindi' => 'तड़का', 'img' => 'combos/tadka-combo.webp', 'bg' => '#FFE0C2', 'tone' => 'light',
		'short' => 'Everything that crackles in hot ghee before the dal goes in.',
		'packs' => array('packs/sm/jeera.webp', 'packs/sm/rai.webp', 'packs/sm/turmeric.webp', 'packs/sm/chilli.webp'),
		'items' => array('Jeera', 'Rai', 'Haldi', 'Lal mirch'),
		'variants' => array(
			array('label' => '4 × 100 g', 'price' => 209, 'mrp' => 246),
		),
		'badge' => '', 'gallery' => array('combos/tadka-combo.webp'),
	),
	array(
		'id' => 504, 'slug' => 'whole-spices-combo', 'cat' => 'combos', 'name' => 'Whole Spices Combo',
		'hindi' => 'खड़ा मसाला', 'img' => 'combos/whole-spices-combo.webp', 'bg' => '#F4EBDC', 'tone' => 'light',
		'short' => 'Khada masala for pulao, biryani and your own garam masala.',
		'packs' => array('packs/sm/laung.webp', 'packs/sm/cardamom.webp', 'packs/sm/jeera.webp', 'packs/sm/kali-mirch.webp'),
		'items' => array('Laung', 'Elaichi', 'Jeera', 'Kali mirch'),
		'variants' => array(
			array('label' => '5 packs', 'price' => 449, 'mrp' => 535),
		),
		'badge' => '', 'gallery' => array('combos/whole-spices-combo.webp'),
	),
	array(
		'id' => 505, 'slug' => 'festive-sweets-combo', 'cat' => 'combos', 'name' => 'Festive Sweets Combo',
		'hindi' => 'त्योहार', 'img' => 'combos/festive-sweets-combo.webp', 'bg' => '#F8C8BC', 'tone' => 'light',
		'short' => 'Saffron, elaichi and basmati for kheer, zarda and kesar milk.',
		'packs' => array('brand/saffron-5g.webp', 'packs/sm/cardamom.webp', 'packs/sm/basmati.webp'),
		'items' => array('Saffron', 'Elaichi', 'Basmati rice'),
		'variants' => array(
			array('label' => 'Saffron + elaichi + rice', 'price' => 599, 'mrp' => 750),
		),
		'badge' => '', 'gallery' => array('combos/festive-sweets-combo.webp'),
	),
);

$KS_RECIPES = array(
	array('slug' => 'saffron-rice', 'title' => 'Saffron rice', 'kicker' => 'Saffron + basmati', 'time' => '30 min', 'img' => 'photos/saffron-rice.webp'),
	array('slug' => 'dal-tadka', 'title' => 'Dal tadka', 'kicker' => 'Haldi + jeera', 'time' => '35 min', 'img' => 'photos/dal-tadka.webp'),
	array('slug' => 'saffron-biryani', 'title' => 'Biryani', 'kicker' => 'Basmati + whole spices', 'time' => '90 min', 'img' => 'photos/biryani.webp'),
	array('slug' => 'jeera-rice', 'title' => 'Jeera rice', 'kicker' => 'Basmati + jeera', 'time' => '25 min', 'img' => 'photos/jeera-rice.webp'),
	array('slug' => 'chana-masala', 'title' => 'Chana masala', 'kicker' => 'Garam masala + chilli', 'time' => '45 min', 'img' => 'photos/chana-masala.webp'),
	array('slug' => 'rajma-chawal', 'title' => 'Rajma chawal', 'kicker' => 'Basmati + masala', 'time' => '60 min', 'img' => 'photos/rajma-chawal.webp'),
	array('slug' => 'kesar-milk', 'title' => 'Kesar milk', 'kicker' => 'Saffron + elaichi', 'time' => '15 min', 'img' => 'photos/saffron-bowl-wood.webp'),
);

function ks_e($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
function ks_url($path = '') { global $KS_BASE; return $KS_BASE . '/' . ltrim($path, '/'); }
function ks_img($path) { $f = __DIR__ . '/../assets/img/' . $path; return ks_url('assets/img/' . $path) . (is_file($f) ? '?v=' . filemtime($f) : ''); }
/** For tall photos: the colour at the photo's top-left corner, so the area around it can match. */
function ks_img_edge($path) {
	$file = __DIR__ . '/../assets/img/' . $path;
	if (!function_exists('imagecreatefromwebp') || !is_file($file)) { return ''; }
	$size = @getimagesize($file);
	if (!$size || $size[1] <= $size[0] * 1.05) { return ''; } // only portrait images
	$im = @imagecreatefromwebp($file); if (!$im) { return ''; }
	$c = imagecolorat($im, 4, 4); imagedestroy($im);
	return sprintf('#%02X%02X%02X', ($c >> 16) & 255, ($c >> 8) & 255, $c & 255);
}
/** True when an image has a transparent background (a cut-out pack), read from the file header. */
function ks_img_cutout($path) {
	static $seen = array();
	if (isset($seen[$path])) { return $seen[$path]; }
	$file = __DIR__ . '/../assets/img/' . $path; $alpha = false;
	if (is_file($file) && ($h = fopen($file, 'rb'))) {
		$b = fread($h, 32); fclose($h);
		if (substr($b, 0, 4) === 'RIFF' && substr($b, 8, 4) === 'WEBP') {
			$chunk = substr($b, 12, 4);
			if ($chunk === 'VP8X') { $alpha = (ord($b[20]) & 0x10) !== 0; }
			elseif ($chunk === 'VP8L') { $alpha = (ord($b[24]) & 0x10) !== 0; }
		} elseif (substr($b, 1, 3) === 'PNG') { $alpha = in_array(ord($b[25]), array(4, 6), true); }
	}
	return $seen[$path] = $alpha;
}
function ks_inr($n) { return '₹' . number_format((float) $n, 0, '.', ','); }
function ks_product($slug) {
	global $KS_PRODUCTS;
	foreach ($KS_PRODUCTS as $p) { if ($p['slug'] === $slug) { return $p; } }
	return null;
}
function ks_from_price($p) { return $p['variants'][0]['price']; }
function ks_off($v) { return $v['mrp'] > $v['price'] ? round(100 - $v['price'] * 100 / $v['mrp']) : 0; }

/* Small inline icon set (stroke icons, 24px grid). */
function ks_icon($name, $size = 22) {
	$p = array(
		'search'  => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
		'bag'     => '<path d="M5 8h14l-1 13H6z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
		'heart'   => '<path d="M12 20s-7-4.4-9-9a4.8 4.8 0 0 1 9-3 4.8 4.8 0 0 1 9 3c-2 4.6-9 9-9 9z"/>',
		'menu'    => '<path d="M4 7h16M4 12h16M4 17h10"/>',
		'filter'  => '<path d="M4 7h16M7 12h10M10 17h4"/>',
		'close'   => '<path d="M6 6l12 12M18 6 6 18"/>',
		'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'home'    => '<path d="M4 11 12 4l8 7v9h-5v-6H9v6H4z"/>',
		'grid'    => '<rect x="4" y="4" width="7" height="7" rx="1.5"/><rect x="13" y="4" width="7" height="7" rx="1.5"/><rect x="4" y="13" width="7" height="7" rx="1.5"/><rect x="13" y="13" width="7" height="7" rx="1.5"/>',
		'truck'   => '<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/>',
		'shield'  => '<path d="M12 3 5 6v6c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6z"/><path d="m9 12 2 2 4-4"/>',
		'leaf'    => '<path d="M5 19C5 10 11 5 20 4c0 9-5 15-14 15"/><path d="M5 19 13 11"/>',
		'box'     => '<path d="M3 7 12 3l9 4v10l-9 4-9-4z"/><path d="m3 7 9 4 9-4M12 11v10"/>',
		'flame'   => '<path d="M12 3c1 4 5 5 5 10a5 5 0 0 1-10 0c0-3 2-4 2-6 1 1 2 2 3 2 0-2-1-4 0-6z"/>',
		'star'    => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
		'eye'     => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
		'plus'    => '<path d="M12 5v14M5 12h14"/>',
		'minus'   => '<path d="M5 12h14"/>',
		'pin'     => '<path d="M12 21s-7-6.5-7-12a7 7 0 0 1 14 0c0 5.5-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/>',
		'chat'    => '<path d="M4 5h16v11H9l-5 4z"/>',
		'play'    => '<path d="M8 5v14l11-7z"/>',
		'chevron' => '<path d="m9 6 6 6-6 6"/>',
		'lock'    => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
	);
	$d = isset($p[$name]) ? $p[$name] : '';
	return '<svg class="ic ic-' . $name . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}
