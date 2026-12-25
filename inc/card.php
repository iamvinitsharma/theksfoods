<?php
/** Product card. WordPress equivalent: woocommerce/content-product.php */
function ks_card($p, $lazy = true) {
	$v = $p['variants'][0];
	$many = count($p['variants']) > 1;
	static $n = 0; $uid = ++$n;
	$url = ks_url('product.php?p=' . $p['slug']);
	ob_start(); ?>
	<article class="ks-card ks-card--<?php echo ks_e($p['tone']); ?>" style="--card:<?php echo ks_e($p['bg']); ?>" data-product="<?php echo (int) $p['id']; ?>">
		<?php $cut = ks_img_cutout($p['img']); $edge = $cut ? '' : ks_img_edge($p['img']); ?>
		<div class="ks-card__media<?php echo $cut ? '' : ($edge ? ' ks-card__media--tall' : ' ks-card__media--photo'); ?>"<?php echo $edge ? ' style="background:' . $edge . '"' : ''; ?>>
			<a href="<?php echo $url; ?>" class="ks-card__imglink" tabindex="-1" aria-hidden="true">
				<img src="<?php echo ks_img($p['img']); ?>" alt="<?php echo ks_e($p['name']); ?> pack" width="300" height="400"<?php echo $lazy ? ' loading="lazy"' : ''; ?>>
			</a>
			<?php if (!empty($p['art']) || !empty($p['mockpack'])) : ?><small class="cat__mock ks-card__art">Placeholder image</small><?php endif; ?>
			<?php if ($p['badge']) : ?><span class="ks-card__badge"><?php echo ks_e($p['badge']); ?></span><?php endif; ?>
			<button class="ks-card__wish" type="button" aria-label="Add <?php echo ks_e($p['name']); ?> to wishlist" aria-pressed="false" data-wish="<?php echo (int) $p['id']; ?>"><?php echo ks_icon('heart', 18); ?></button>
		</div>
		<div class="ks-card__body">
			<p class="ks-card__hindi" lang="hi"><?php echo ks_e($p['hindi']); ?></p>
			<h3 class="ks-card__title"><a href="<?php echo $url; ?>"><?php echo ks_e($p['name']); ?></a></h3>
			<div class="ks-card__buy">
				<p class="ks-price"><?php if ($many) : ?><small>from</small> <?php endif; ?><b><?php echo ks_inr($v['price']); ?></b> <s><?php echo ks_inr($v['mrp']); ?></s></p>
				<?php if ($many) : ?>
				<button class="btn btn--maroon btn--sm" type="button" data-pick aria-expanded="false" aria-controls="pick-<?php echo (int) $p['id']; ?>-<?php echo $uid; ?>"><?php echo ks_icon('bag', 16); ?> Add to cart</button>
				<?php else : ?>
				<button class="btn btn--maroon btn--sm" type="button" data-add="<?php echo (int) $p['id']; ?>" data-v="0"><?php echo ks_icon('bag', 16); ?> Add to cart</button>
				<?php endif; ?>
			</div>
			<p class="ks-card__sizes-note"><?php echo $many ? ks_e(implode(' · ', array_map(function ($x) { return $x['label']; }, $p['variants']))) : ks_e($v['label']); ?></p>
		</div>
		<?php if ($many) : ?>
		<div class="ks-card__pick" id="pick-<?php echo (int) $p['id']; ?>-<?php echo $uid; ?>" role="group" aria-label="Choose a pack size for <?php echo ks_e($p['name']); ?>" hidden>
			<div class="ks-card__pickhead"><strong>Choose a pack size</strong><button type="button" class="ks-card__pickx" data-pick-close aria-label="Close">&times;</button></div>
			<?php foreach ($p['variants'] as $i => $vv) : ?>
			<button type="button" class="ks-card__opt" data-add="<?php echo (int) $p['id']; ?>" data-v="<?php echo $i; ?>"><span><?php echo ks_e($vv['label']); ?></span><span><b><?php echo ks_inr($vv['price']); ?></b> <s><?php echo ks_inr($vv['mrp']); ?></s></span><i aria-hidden="true">+</i></button>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
	</article>
	<?php return ob_get_clean();
}
