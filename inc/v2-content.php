<?php
/**
 * inc/v2-content.php — контент главной v2 (staging, 2026-12-10).
 *
 * Тексты главной лежат в ACF (страница id=2). Чтобы не трогать базу, v2 подменяет
 * значения нужных групп фильтром acf/format_value. На прод это можно либо оставить
 * в теме, либо перенести те же значения в поля ACF и удалить этот файл.
 */

const GW_V2_MAX_URL = 'https://max.ru/id402572203563_4_bot';
const GW_V2_TG_URL  = 'https://t.me/gusli_studio';

/** Реальные кейсы из раздела /cases/ (без выдуманных цифр). */
function gw_v2_cases(): array
{
	$u = static fn (string $file): string => content_url('/uploads/2026/11/' . $file);

	return [
		['title' => 'Сайт студии звукозаписи «Гусли Медиа»', 'short' => '«Гусли Медиа», Обнинск', 'link' => home_url('/cases/gusli-media/'), 'img' => $u('card_m-4.png'), 'tags' => [['text' => 'Сайт на React', 'accent' => true], ['text' => 'Заявки и Метрика', 'accent' => false]]],
		['title' => 'Сайт благочиния города Обнинска', 'short' => 'Благочиние Обнинска', 'link' => home_url('/cases/blagoobninsk/'), 'img' => $u('card_m.png'), 'tags' => [['text' => 'Сайт на WordPress', 'accent' => true], ['text' => 'Собственная тема', 'accent' => false]]],
		['title' => 'Сайт доставки цветов «Букет Ракета»', 'short' => '«Букет Ракета», Оренбург', 'link' => home_url('/cases/buketraket/'), 'img' => $u('card_m-1.png'), 'tags' => [['text' => 'Интернет-витрина', 'accent' => true], ['text' => 'Каталог · Яндекс Карты', 'accent' => false]]],
		['title' => 'Интернет-магазин «ADA Instruments»', 'short' => 'ADA Instruments', 'link' => home_url('/cases/ada-instruments/'), 'img' => $u('card_m-2.png'), 'tags' => [['text' => 'Каталог оборудования', 'accent' => true], ['text' => 'Поиск · Личный кабинет', 'accent' => false]]],
		['title' => 'Сайт швейной фабрики «ГОРИЗОНТ»', 'short' => 'Фабрика «ГОРИЗОНТ»', 'link' => home_url('/cases/horizon/'), 'img' => $u('card_m-3.png'), 'tags' => [['text' => 'Корпоративный сайт', 'accent' => true], ['text' => 'Каталог · услуги · заказ', 'accent' => false]]],
	];
}

/** Группа ACF → v2-значения (поверх того, что в базе). */
function gw_v2_override(string $group, $value)
{
	$value = is_array($value) ? $value : [];

	switch ($group) {
		case 'hero':
			return array_merge($value, [
				'title'          => 'Заявки с сайта в Telegram и Max',
				'title_accent'   => 'за 7–10 дней',
				'description'    => 'Лендинги и сайты для малого бизнеса: заявки сразу приходят вам в Telegram и Max, а бот или ИИ-консультант отвечает клиентам, пока вы заняты.',
				'button_primary' => 'Проверим ваш сайт за 40 минут — бесплатно',
				'button_text'    => 'Написать в Max / Telegram',
				'button_link'    => GW_V2_MAX_URL,
				'badges'         => [['text' => 'Лендинг под рекламу'], ['text' => 'Боты для заявок и ИИ-консультант'], ['text' => 'Яндекс Карты, Метрика, SEO-база']],
				'note'           => 'Отвечаем в течение рабочего дня',
			]);

		case 'bundle':
			return array_merge($value, [
				'eyebrow'         => 'Пакеты ·',
				'eyebrow_bold'    => 'фиксированная цена',
				'title'           => 'Три пакета для малого бизнеса',
				'hide_disclaimer' => true,
				'disclaimer'      => '',
				'tiers'           => [], // берём gw_v2_tiers() (у v2 есть уровни внутри пакета)
				'addons'          => [],
			]);

		case 'cases':
			return array_merge($value, ['items' => []]); // карточки из gw_v2_cases()

		case 'tasks':
			return array_merge($value, [
				'eyebrow' => 'Кейсы',
				'title'   => 'Задача → решение → результат',
				'lead'    => 'Что именно сделали для клиентов. Подробности — на страницах кейсов.',
				'items'   => [
					['tag' => 'Интернет-витрина · Оренбург', 'title' => '«Букет Ракета»', 'task' => 'Покупатель должен за пару кликов выбрать букет, увидеть цену и заказать доставку, а нестандартные пожелания — не теряться в переписке.', 'solution' => 'Каталог с ценой на каждой карточке, заказ букета по фото, Яндекс Карты, MAX и Telegram, Метрика и Bitrix24.', 'results' => [['value' => 'buketraket.ru', 'label' => 'сайт на своём домене'], ['value' => 'Bitrix24', 'label' => 'заказы видны в CRM']]],
					['tag' => 'Корпоративный сайт · производство', 'title' => 'Швейная фабрика «ГОРИЗОНТ»', 'task' => 'Показать фабрику, продукцию, услуги и цены и весь цикл работы с заказчиком — от заявки до логистики.', 'solution' => 'Разделы «О нас», «Услуги», «Наши цены», «Как мы работаем», «Продукция», оформление заказа на сайте.', 'results' => [['value' => 'Заказ', 'label' => 'оформляется на сайте'], ['value' => 'Цены', 'label' => 'опубликованы открыто']]],
					['tag' => 'Сайт на React · Обнинск', 'title' => 'Студия «Гусли Медиа»', 'task' => 'Не было быстрого сайта, где клиент разберётся в услугах, оборудовании и ценах каждого направления.', 'solution' => 'Многостраничный сайт на React: услуги, портфолио, тарифы и приём заявок в одном месте.', 'results' => [['value' => 'Заявки', 'label' => 'и цели в Метрике'], ['value' => 'React', 'label' => 'Vite · SCSS']]],
				],
			]);

		case 'compare':
			return []; // берём gw_v2_compare()

		case 'process':
			return array_merge($value, [
				'lead' => 'Пишем код, а не собираем на конструкторе: домен, хостинг и исходники оформляем на вас. Порядок работы один и тот же, поэтому сроки не едут.',
			]);
	}

	return $value;
}

foreach (['hero', 'bundle', 'cases', 'tasks', 'compare', 'process'] as $gw_v2_group) {
	add_filter('acf/format_value/name=' . $gw_v2_group, static function ($value) use ($gw_v2_group) {
		return is_front_page() ? gw_v2_override($gw_v2_group, $value) : $value;
	}, 99);
}

/** Пакеты v2. Имена «Лендинг…» и «Сайт» начинаются так же, как в квизе (app.js). */
function gw_v2_tiers(): array
{
	$f = static fn (string $text, bool $excluded = false): array => ['text' => $text, 'excluded' => $excluded];

	return [
		[
			'name' => 'Лендинг под рекламу', 'pick' => 'Лендинг', 'hot' => false,
			'who' => 'Одна услуга или продукт: запустить рекламу и считать каждую заявку.',
			'price' => '59 000 ₽', 'note' => 'фикс, предоплата 50%', 'meta' => 'срок 7–10 дней правок 2 круга',
			'features' => [
				$f('Одна страница, до 7 секций, адаптив'),
				$f('Прототип и структура под оффер'),
				$f('Вёрстка кодом, PageSpeed 90+'),
				$f('Яндекс Метрика, цели, UTM-метки'),
				$f('Уведомления о заявках в Telegram и Max'),
				$f('CMS — правки через нас', true),
				$f('Интеграция с CRM — допом', true),
			],
		],
		[
			'name' => 'Сайт', 'pick' => 'Сайт', 'hot' => true,
			'who' => 'Несколько услуг и направлений, нужна админка и рост в поиске.',
			'price' => '149 000 ₽', 'note' => 'фикс, предоплата 50%', 'meta' => 'срок 3–4 недели правок 3 круга',
			'features' => [
				$f('До 10 страниц + шаблон посадочной'),
				$f('CMS: сами меняете тексты, фото, услуги'),
				$f('Дизайн под ваш бренд, не шаблон'),
				$f('SEO-база: мета-теги, скорость, структура'),
				$f('Квиз или калькулятор заявки'),
				$f('Метрика, цели, сквозные UTM'),
				$f('Уведомления о заявках в Telegram'),
				$f('CRM и 1С — допами', true),
			],
		],
		[
			'name' => 'Заявки в мессенджер', 'pick' => 'Заявки в мессенджер', 'hot' => false,
			'who' => 'Бот в Max и Telegram принимает обращения, сортирует их и передаёт вам или в CRM.',
			'price' => 'по запросу', 'note' => 'цена — под ваш сценарий', 'meta' => 'два уровня — на выбор',
			'features' => [
				$f('Бот в Max и Telegram'),
				$f('Маршрутизация заявок по менеджерам'),
				$f('Выгрузка заявок в CRM'),
			],
			'levels' => [
				['name' => 'Бот для заявок', 'text' => 'Кнопки и сценарий: имя, телефон, услуга — и заявка у вас. Так у нас работает бот «Гусли заявки».'],
				['name' => 'ИИ-консультант на YandexGPT', 'text' => 'Отвечает своими словами по вашему прайсу и FAQ, а когда нужен человек — передаёт диалог менеджеру. Так у нас работает «Гусли веб».'],
			],
			'try' => 'Попробуйте на нашем сайте',
		],
	];
}

/** Дополнения. price=0 → «по запросу», в сумму не входит. */
function gw_v2_addons(): array
{
	return [
		['name' => 'Интеграция с CRM:', 'hint' => 'Битрикс24, amoCRM', 'price' => 22000],
		['name' => 'Обмен с 1С:', 'hint' => 'товары, остатки, цены', 'price' => 45000],
		['name' => 'Квиз-калькулятор:', 'hint' => 'подбор и расчёт на сайте', 'price' => 15000],
		['name' => 'Перенос со старого сайта:', 'hint' => 'контент, товары, редиректы', 'price' => 25000],
		['name' => 'Вторая языковая версия:', 'hint' => 'структура и перевод интерфейса', 'price' => 18000],
		['name' => 'ИИ-ответчик по вашему прайсу:', 'hint' => 'чат на сайте или в мессенджере, YandexGPT', 'price' => 0],
		['name' => 'Карточка в Яндекс Бизнесе и онлайн-запись:', 'hint' => 'оформление, кнопка записи, связка с сайтом', 'price' => 0],
	];
}

/** Таблица сравнения — синхронна с пакетами v2. */
function gw_v2_compare(): array
{
	$c = static fn (string $text, string $mark = ''): array => ['text' => $text, 'mark' => $mark];

	return [
		'eyebrow'     => 'Сравнение',
		'title'       => 'Что входит в каждый пакет',
		'param_label' => 'Параметр',
		'columns'     => ['Лендинг под рекламу', 'Сайт', 'Заявки в мессенджер'],
		'rows'        => [
			['label' => 'Стоимость', 'cells' => [$c('59 000 ₽'), $c('149 000 ₽'), $c('по запросу')]],
			['label' => 'Срок', 'cells' => [$c('7–10 дней'), $c('3–4 недели'), $c('по сценарию')]],
			['label' => 'Оплата', 'cells' => [$c('50 / 50'), $c('50 / 50'), $c('по договору')]],
			['label' => 'Страниц', 'cells' => [$c('1'), $c('до 10'), $c('сайт не обязателен')]],
			['label' => 'Админка (CMS)', 'cells' => [$c('нет', 'n'), $c('да', 'y'), $c('—')]],
			['label' => 'Метрика и UTM', 'cells' => [$c('да', 'y'), $c('да', 'y'), $c('—')]],
			['label' => 'Заявки в мессенджер', 'cells' => [$c('Telegram и Max', 'y'), $c('Telegram', 'y'), $c('Max и Telegram', 'y')]],
			['label' => 'CRM', 'cells' => [$c('за доплату'), $c('за доплату'), $c('выгрузка в CRM', 'y')]],
			['label' => 'ИИ-консультант', 'cells' => [$c('допом'), $c('допом'), $c('уровень 2', 'y')]],
			['label' => 'Исходный код', 'cells' => [$c('передаём', 'y'), $c('передаём', 'y'), $c('передаём', 'y')]],
			['label' => 'Гарантия', 'cells' => [$c('14 дней'), $c('30 дней'), $c('по договору')]],
		],
	];
}

/** Старые адреса из 404: /cases.html → /cases/, /template-N.html → главная. */
add_action('template_redirect', static function (): void {
	$path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
	if ($path === '/cases.html') {
		wp_safe_redirect(home_url('/cases/'), 301);
		exit;
	}
	if (preg_match('~^/template-\d+\.html$~', $path)) {
		wp_safe_redirect(home_url('/'), 301);
		exit;
	}
});

/** Стили и скрипт v2 (новые блоки, уровни пакета, заглушка чата). */
add_action('wp_enqueue_scripts', static function (): void {
	if (!is_front_page()) {
		return;
	}
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	wp_enqueue_style('gw-v2', $uri . '/assets/v2.css', [], (string) filemtime($dir . '/assets/v2.css'));
	wp_enqueue_script('gw-v2', $uri . '/assets/v2.js', [], (string) filemtime($dir . '/assets/v2.js'), true);
});
