<?php
	/**
	 * template-parts/front-page/hero.php

	 * Поля ACF описаны в inc/acf-hero.php, пустые поля заменяются значениями по умолчанию.
	 */

	$defaults = gusli_hero_defaults();

	// Поле ACF. Если плагин выключен, страница всё равно показывает значения по умолчанию.
	$hero_field = static function (string $name) {
		$group = function_exists('get_field') ? get_field('hero') : null;

		return is_array($group) ? ($group[$name] ?? null) : null;
	};

	// Текстовое поле ACF или значение по умолчанию, если поле пустое.
	$hero_text = static function (string $name, string $default) use ($hero_field): string {
		$value = trim((string) $hero_field($name));

		return $value !== '' ? $value : $default;
	};

	$hero_title        = $hero_text('title', $defaults['title']);
	$hero_title_accent = $hero_text('title_accent', $defaults['title_accent']);
	$hero_button_main  = $hero_text('button_primary', $defaults['button_primary']);
	$hero_button_text  = $hero_text('button_text', $defaults['button_text']);
	$hero_button_link  = $hero_text('button_link', $defaults['button_link']);
	$hero_note         = $hero_text('note', $defaults['note']);

	// Абзацы описания: каждая непустая строка — отдельный абзац.
	$hero_paragraphs = preg_split('/\R+/u', $hero_text('description', $defaults['description']), -1, PREG_SPLIT_NO_EMPTY);

	// Плашки и цифры берём из повторителей, а если они пустые — значения по умолчанию.
	$hero_badges = [];
	foreach ((array) $hero_field('badges') as $row) {
		if (!empty($row['text'])) {
			$hero_badges[] = $row['text'];
		}
	}
	$hero_badges = $hero_badges ?: $defaults['badges'];

	$hero_stats = [];
	foreach ((array) $hero_field('stats') as $row) {
		if (!empty($row['value'])) {
			$hero_stats[] = ['value' => $row['value'], 'label' => $row['label'] ?? ''];
		}
	}
	$hero_stats = $hero_stats ?: $defaults['stats'];

	$hero_image_id = (int) $hero_field('image');
	$hero_link_cls = str_starts_with($hero_button_link, '#') ? ' anchor-link' : '';
?>
<section class="main-content__section top">
	<div class="hero">
		<div class="hero__container container">
			<div class="hero__content">
				<h1 class="hero__title">
					<span><?php echo wp_kses_post($hero_title); ?></span>
					<span class="hero__title-accent"><?php echo wp_kses_post($hero_title_accent); ?></span>
				</h1>
				<div class="hero__text">
					<?php foreach ($hero_paragraphs as $paragraph) : ?>
						<p class="hero__description"><?php echo wp_kses_post($paragraph); ?></p>
					<?php endforeach; ?>
				</div>
				<div class="hero__actions">
					<?php if (defined('GW_V2_MAX_URL')) : // v2: главная кнопка ведёт на бриф, вторая — в мессенджеры ?>
						<a class="button button--primary anchor-link" href="#brief"><?php echo esc_html($hero_button_main); ?></a>
						<span class="gw-v3-msgs">
							<a class="gw-v3-btn gw-v3-btn--ghost gw-v3-btn--sm" href="<?php echo esc_url(GW_V2_MAX_URL); ?>" target="_blank" rel="noopener">
								<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3.5c-4.7 0-8.5 3.4-8.5 7.7 0 1.9.8 3.7 2.1 5L5 20.5l4.1-1.6c.9.3 1.9.4 2.9.4 4.7 0 8.5-3.4 8.5-7.7S16.7 3.5 12 3.5z"/><path d="M8.5 11.5h7"/></svg>
								<span>Max</span></a>
							<a class="gw-v3-btn gw-v3-btn--ghost gw-v3-btn--sm" href="<?php echo esc_url(GW_V2_TG_URL); ?>" target="_blank" rel="noopener">
								<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 4 3 11l6 2.2L11.5 20l3.2-4.3L19 19z"/><path d="m9 13.2 7.5-5.7"/></svg>
								<span>Telegram</span></a>
						</span>
					<?php else : ?>
						<button class="button button--primary" data-modal-open><?php echo esc_html($hero_button_main); ?></button>
						<a class="button button--secondary<?php echo esc_attr($hero_link_cls); ?>" href="<?php echo esc_url($hero_button_link); ?>"><?php echo esc_html($hero_button_text); ?></a>
					<?php endif; ?>
				</div>
				<ul class="hero__badges">
					<?php foreach ($hero_badges as $badge) : ?>
						<li class="hero__badge"><?php echo esc_html($badge); ?></li>
					<?php endforeach; ?>
				</ul>
				<p class="hero__note"><span class="hero__dot"></span><?php echo esc_html($hero_note); ?></p>
			</div>
			<div class="hero__preview">
				<?php if ($hero_image_id) : ?>
					<?php echo wp_get_attachment_image($hero_image_id, 'large', false, ['loading' => 'eager', 'fetchpriority' => 'high']); ?>
				<?php else : ?>
					<?php get_template_part( 'template-parts/front-page/hero-scene' ); ?>
					<span class="gw-hero-scene-alt"><?php echo esc_html( $defaults['image_alt'] ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<div class="section-strip">
		<div class="section-strip__body">
			<div class="section-strip__container">
				<?php foreach ($hero_stats as $stat) : ?>
					<div class="section-strip__stat stat"><b><?php echo esc_html($stat['value']); ?></b><span><?php echo esc_html($stat['label']); ?></span></div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
