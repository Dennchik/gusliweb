<?php
/**
 * template-parts/front-page/v2-cards.php — универсальный блок карточек на разметке section-reasons.
 * Аргументы get_template_part(..., null, $args): id, eyebrow, title, lead, mono, items[title,text], cta[text,link], note.
 */
$a = wp_parse_args($args ?? [], ['id' => '', 'eyebrow' => '', 'title' => '', 'lead' => '', 'mono' => '', 'items' => [], 'cta' => [], 'note' => '', 'mod' => '']);
?>
<section class="main-content__section">
	<div class="section-reasons gw-v2-cards<?php echo $a['mod'] ? ' gw-v2-cards--' . esc_attr($a['mod']) : ''; ?>"<?php echo $a['id'] ? ' id="' . esc_attr($a['id']) . '"' : ''; ?>>
		<div class="section-reasons__body">
			<div class="section-reasons__container">
				<div class="section-reasons__header sec-head in">
					<div class="section-reasons__eye-brow"><?php echo esc_html($a['eyebrow']); ?></div>
					<h2><?php echo wp_kses_post($a['title']); ?></h2>
					<?php if ($a['lead']) : ?><p><?php echo wp_kses_post($a['lead']); ?></p><?php endif; ?>
				</div>
				<div class="section-reasons__pains pains in">
					<?php foreach ($a['items'] as $i => $item) : ?>
						<div class="section-reasons__pain">
							<span class="section-reasons__mono"><?php echo esc_html(!empty($item['mono']) ? $item['mono'] : $a['mono'] . ' ' . sprintf('%02d', $i + 1)); ?></span>
							<h3><?php echo wp_kses_post($item['title']); ?></h3>
							<p><?php echo wp_kses_post($item['text']); ?></p>
							<?php if (!empty($item['price'])) : ?><p class="gw-v2-cards__price"><b><?php echo esc_html($item['price']); ?></b></p><?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
				<?php if ($a['cta'] || $a['note']) : ?>
					<div class="gw-v2-cards__foot">
						<?php if ($a['cta']) : ?>
							<a class="gw-v3-btn gw-v3-btn--ghost<?php echo str_starts_with($a['cta']['link'], '#') ? ' anchor-link' : ''; ?>" href="<?php echo esc_url($a['cta']['link']); ?>"><?php echo esc_html($a['cta']['text']); ?></a>
						<?php endif; ?>
						<?php if ($a['note']) : ?><span><?php echo wp_kses_post($a['note']); ?></span><?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
