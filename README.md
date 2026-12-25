# KS Khandaan — interactive design prototype

Run under XAMPP: http://localhost/theksfoods/

Plain PHP + CSS + vanilla JS (GSAP + ScrollTrigger only on the homepage). It is laid out so each file maps
straight onto a custom WordPress + WooCommerce theme, following the same approach as the Makhira theme.

## Pages
| URL | Page | WordPress equivalent |
| --- | --- | --- |
| `index.php` | Homepage (hero, trust strip, collections, saffron journey, bestsellers, rice kit, basmati, spices, story, recipes, reviews, gallery) | `front-page.php` + `template-parts/home/*` |
| `shop.php`, `shop.php?cat=saffron` … | Shop / category archives, search results | `woocommerce/archive-product.php` |
| `product.php?p=…` | Product page (gallery + zoom, sizes, pincode check, labelling table, FAQ, reviews, FBT, sticky add-to-cart) | `woocommerce/single-product.php` |
| `checkout.php` | Checkout (simulated) | WooCommerce checkout skinned via CSS |
| `account.php` | My Account layout | WooCommerce My Account endpoints |
| `page.php?p=about / contact / faq / shipping-policy / refund-policy / privacy-policy / terms / track-order / recipes / recipe&r=…` | Content pages | `page.php`, `single.php` |
| `404.php` | Custom 404 | `404.php` |

Overlays (in `inc/footer.php`): mobile menu, search, **login popup (mobile OTP + email)**, first-order offer popup
(once per session, after 9 s, never on checkout), cart drawer with free-delivery meter and coupon, wishlist, quick view.

## The saffron journey (`assets/js/journey.js`)
One sticky stage, scrubbed by a single ScrollTrigger — nothing hijacks scrolling:
field → flower → strands lift off the flower → strands drop into warm milk, which turns gold →
the glass tilts and pours over a brass bowl of basmati → rice turns golden, strands garnish it, aroma rises.
Strands, milk, bowl, rice and steam are drawn procedurally on one canvas (no video or 3D model download).
Reduced-motion, data-saver and low-power devices — and anyone without JS — get the same five chapters as a static, indexable sequence.

## Brand assets
`assets/img/brand/` — original logo (black background removed, otherwise untouched) and the four saffron packs
(Kashmiri saffron 1 g jar, glass bottle, 10-capsule card, 5 g card). `assets/img/photos/` — saffron/crocus photography.
`assets/img/packs/*.svg` — **illustrative placeholders** for the rice kit, basmati and spice packs until real pack photos arrive.
The `cowberry-*` and `zoff-*` files in the root are other brands' packaging and are not used.

## Placeholders to replace before launch
- All prices (marked "sample"), the KHANDAAN10 coupon, ₹499 free-delivery threshold and ₹49 shipping fee
- Glass-bottle net weight ("size TBC"), product descriptions, ingredients, nutrition, storage, shelf life
- FSSAI licence, manufacturer/packer, country of origin, contact details, social links, WhatsApp number
- Rice-kit preparation steps (use the instructions printed on the pack), Our Story details, policy pages
- Higher-resolution photography (several photos are ~680 px wide; the Kashmiri jar cut-out is 272 px)
- Licensing for any reference photos before production; remove `noindex` and the `robots.txt` block at launch

## Redesign (Dec 2026): identity and real-photo saffron pour

- **Look:** kesar red (from the bottle cap) and haldi yellow (from the pack lettering), with maroon/burgundy grounds. Type is Rozha One (display, Latin + Devanagari) and Anek Latin (text). Arches for photos, square buttons, no card shadows.
- **Journey** (`assets/js/journey.js`): all real photography composited on one canvas: field → crocus → real threads lift off the stigmas → they gather into the KS Khandaan bottle → the cap lifts off, the bottle tilts and pours threads into a pot of basmati → the rice turns gold from where they land, a pinch settles, steam rises.
- **Cut-outs** in `assets/img/journey/` were made from the photos below (strand sprites are recoloured cut-outs; the white rice is a desaturated twin of the golden-rice photo, so the two line up exactly).

### Mock-up photos to replace or credit before launch

These come from Wikimedia Commons (various Creative Commons licences that require attribution, some share-alike). They are fine for this design prototype. Before going live, replace them with KS Khandaan's own shoot or licensed stock, or add the credits each licence requires.

| Used as | Commons file |
| --- | --- |
| `photos/dal-tadka.webp` | Dal Tadka.jpg (CC BY-SA 4.0) |
| `photos/jeera-rice.webp` | Jeera rice.jpg (CC BY-SA 4.0) |
| `photos/biryani.webp` | Hyderabadi Chicken Biryani.jpg (CC BY 2.0) |
| `photos/chana-masala.webp` | Chana masala.jpg (CC BY-SA 2.0) |
| `photos/rajma-chawal.webp` | Rajma Chawal.JPG (CC BY-SA 4.0) |
| `photos/masala-dabba.webp` | Spices in an Indian kitchen.JPG (CC BY-SA 3.0) |
| `photos/spice-spoons.webp` | Common Indian spices.jpg (CC BY-SA 4.0) |
| `photos/saffron-rice.webp` (rice in the pour) | Saffron Rice Or Basmati Rice Kesari Bath - higher resolution.jpg (CC BY-SA 4.0) |
| `journey/field.webp` | Saffronfarm-860808.jpg |
| `journey/flower.webp` | Crocus_sativus_-_Saffron_crocus_-_Safran_02.JPG |
| `journey/strands.webp` | Saffron-spice_adjusted.jpg, Iran_saffron_threads.jpg |
| `journey/pile.webp` | Iran_saffron_threads.jpg |
| `journey/rice-gold.webp`, `rice-white.webp` | Cooked_basmati_rice_in_a_pot,_cooked_using_the_absorption_method.jpg (seasoned rice standing in for saffron rice) |
| `photos/basmati-pot.webp` | Basmati_rice_in_pot.jpg |
| `photos/crocus-soil.webp` | Crocus_sativus,_saffron_(35).jpg |

### Homepage v3 (minimal): stand-in photos

- `assets/img/packs/*.webp` (cut-outs), `packs/sm/`, `packs/tile-*.webp`, `packs/kit-photo.webp` and `combos/*.webp`: made from KS Khandaan's own pack designs the client supplied (Downloads/New folder (16): turmeric, red chilli, whole cumin, cumin powder, cardamom, cloves, black pepper, mustard, ajwain, fenugreek, fennel, basmati 1 kg, Saffron Rice Kit bag and pouch). The packs print claims ("100% Natural", "No Added Colours", "No Preservatives", "Farm Sourced", "Lab Tested", "Export Quality"): the brand must confirm each before launch, or change the artwork.
- `assets/img/mock/` still holds the Zoff and Cowberry stand-ins. Only `mock/zoff-coriander.webp` is still used (Coriander Powder, no KS pack yet). Replace before launch.
- `journey/thali.webp`: brass plate under the rice pot, cut from Commons "Brass-Plate.jpg".
- Fonts: Lilita One for big headings (extruded, Google Fonts), Space Grotesk for text, IBM Plex Mono for small labels, Switzer (Fontshare) as a fallback, Rozha One for Devanagari only.
- Saffron pour: assets/js/journey.js now follows the Makhira method (one scrubbed ScrollTrigger, sticky canvas, threads run down the right margin past the range into the handi; the rice turns gold from the centre). Reduced motion and low-power devices get the finished handi.

- `assets/img/spices/*.svg`: illustrated katoris drawn by `tools/spice_art.py`. They stand in as product images for spices with no photo yet; cards show "Placeholder image" on them. Re-run the script after changing colours.

- `assets/img/spices/combo-*.svg`, `kesar.svg`, `chawal.svg`: drawn by `tools/spice_art.py` (our own placeholder art, no licence needed). `assets/img/mock/cowberry-basmati-pack.webp` is a crop of the Cowberry mock photo, a stand-in until the real KS basmati pack shot arrives.

- `assets/img/spices/real-{haldi,lal-mirch,dhaniya,kasuri-methi}.webp`: cropped from a spice-bowl photo the client supplied as a reference (source and licence unknown). Replace with our own shoot before launch.

- `assets/img/spices/real-*.webp` (jeera, garam masala, elaichi, dalchini, star anise, kali mirch, laung, Kashmiri chilli, kesar) and the matching `spices/<name>.webp` product squares, plus `photos/masala-dabba-brass.webp`: cut from spice photos the client supplied (source and licence unknown). Replace with our own shoot before launch.

- `photos/spoons-wood.webp`, `photos/spoons-silver.webp`: spoon photos the client supplied (source and licence unknown), used as banners. Replace before launch.
