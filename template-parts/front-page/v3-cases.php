<?php
/**
 * template-parts/front-page/v3-cases.php — единый блок кейсов (вместо «Примеры решений» + «Задача → решение → результат»).
 * Только реальные кейсы из /cases/, без выдуманных цифр.
 */
if (!function_exists('gw_v2_cases')) {
	return;
}
$gw_pick = [
	'/cases/buketraket/'      => ['tag' => 'Интернет-витрина · Оренбург', 'task' => 'Выбрать букет за пару кликов, увидеть цену и заказать доставку.', 'done' => 'Каталог с ценами, заказ по фото, Яндекс Карты, MAX и Telegram, Метрика и Bitrix24.'],
	'/cases/horizon/'         => ['tag' => 'Корпоративный сайт · производство', 'task' => 'Показать фабрику, продукцию, услуги и цены — от заявки до логистики.', 'done' => 'Разделы о производстве, цены, этапы работы и оформление заказа на сайте.'],
	'/cases/gusli-media/'     => ['tag' => 'Сайт на React · Обнинск', 'task' => 'Быстрый сайт, где клиент разберётся в услугах и ценах каждого направления.', 'done' => 'Многостраничный сайт: услуги, портфолио, тарифы и приём заявок с целями в Метрике.'],
	'/cases/ada-instruments/' => ['tag' => 'Интернет-магазин · оборудование', 'task' => 'Понятный каталог профессионального оборудования с удобным поиском.', 'done' => 'Каталог по категориям, поиск по сайту и личный кабинет.'],
];
$gw_cases = [];
foreach (gw_v2_cases() as $case) {
	$path = (string) wp_parse_url($case['link'], PHP_URL_PATH);
	if (isset($gw_pick[$path])) {
		$gw_cases[] = $case + $gw_pick[$path];
	}
}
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
