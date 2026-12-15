<?php
/** template-parts/front-page/v2-trust.php — полоса доверия сразу после hero: реальные кейсы из /cases/. */
if (!defined('GW_V2_MAX_URL')) {
	return;
}
?>
<section class="main-content__section">
	<div class="gw-v2-trust">
		<div class="gw-v2-trust__container container">
			<span class="gw-v2-trust__label">Сайты, которые мы запустили в 2026:</span>
			<ul class="gw-v2-trust__list">
				<?php foreach (gusli_cases_cards() as $case) : ?>
					<li><a href="<?php echo esc_url($case['link']); ?>"><?php echo esc_html($case['short'] ?: $case['title']); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<a class="gw-v2-trust__all link-underline-center anchor-link" href="#cases"><span>Смотреть кейсы</span></a>
		</div>
	</div>
</section>
