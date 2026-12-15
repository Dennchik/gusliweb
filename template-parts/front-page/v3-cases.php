<?php
/**
 * template-parts/front-page/v3-cases.php — единый блок кейсов (вместо «Примеры решений» + «Задача → решение → результат»).
 * Только реальные кейсы из /cases/, без выдуманных цифр.
 */
if (!defined('GW_V2_MAX_URL')) {
	return;
}
// В блок попадают кейсы с заполненными «Задача» и «Сделали»; дефолтные кейсы всегда в основе.
$gw_cases = array_values(array_filter(
	gusli_cases_cards(),
	static fn (array $case): bool => !empty($case['task']) && !empty($case['done'])
));
?>
<section class="main-content__section">
	<section class="cases gw-v3-cases" id="cases">
		<div class="cases__body">
			<div class="cases__container container">
				<div class="cases__header">
					<div>
						<div class="cases__eye-brow">Кейсы</div>
						<h2>Что мы сделали для клиентов</h2>
					</div>
					<a class="cases__link link-underline-center" href="<?php echo esc_url(home_url('/cases/')); ?>"><span>Все кейсы →</span></a>
				</div>
				<div class="gw-v3-cases__grid">
					<?php foreach ($gw_cases as $case) : ?>
						<article class="gw-v3-case">
							<a class="gw-v3-case__link" href="<?php echo esc_url($case['link']); ?>">
								<div class="gw-v3-case__img"><img src="<?php echo esc_url($case['img']); ?>" alt="<?php echo esc_attr($case['title']); ?>" loading="lazy" width="450" height="240"></div>
								<div class="gw-v3-case__body">
									<span class="gw-v3-case__tag"><?php echo esc_html($case['tag']); ?></span>
									<h3><?php echo esc_html($case['title']); ?></h3>
									<dl>
										<dt>Задача</dt><dd><?php echo esc_html($case['task']); ?></dd>
										<dt>Сделали</dt><dd><?php echo esc_html($case['done']); ?></dd>
									</dl>
									<span class="gw-v3-case__more">Смотреть кейс →</span>
								</div>
							</a>
						</article>
					<?php endforeach; ?>
				</div>
				<p class="gw-v3-cases__note">Нужны фото, видео и рилсы для сайта? Их снимает <a href="https://gusli-studio.ru/" target="_blank" rel="noopener">Gusli Media</a> — вторая студия нашей группы.</p>
			</div>
		</div>
	</section>
</section>
