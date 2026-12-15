<?php

	/**
	 * Шестая секция главной страницы «Кейсы» (template-parts/front-page/cases.php).
	 * Поля лежат в acf-json/group_gusli_hero.json (группа «Главная страница»).
	 * Значения по умолчанию показываются, пока поля пустые.
	 *
	 * Карточки также используют v2-trust.php (полоса доверия) и v3-cases.php
	 * (блок кейсов «Задача / Сделали») — через gusli_cases_cards().
	 */
	function gusli_cases_defaults(): array
	{
		$u = static fn (string $file): string => content_url('/uploads/2026/11/' . $file);

		return [
				'title' => 'Примеры решений',
				'link_text' => 'Смотреть все кейсы →',
				'link_url' => home_url('/cases/'),
				'cases' => [
						[
								'title' => 'Сайт студии звукозаписи «Гусли Медиа»',
								'short' => '«Гусли Медиа», Обнинск',
								'link' => home_url('/cases/gusli-media/'),
								'img' => $u('card_m-4.png'),
								'tags' => [
										['text' => 'Сайт на React', 'accent' => true],
										['text' => 'Заявки и Метрика', 'accent' => false],
								],
								'tag' => 'Сайт на React · Обнинск',
								'task' => 'Быстрый сайт, где клиент разберётся в услугах и ценах каждого направления.',
								'done' => 'Многостраничный сайт: услуги, портфолио, тарифы и приём заявок с целями в Метрике.',
						],
						[
								'title' => 'Сайт благочиния города Обнинска',
								'short' => 'Благочиние Обнинска',
								'link' => home_url('/cases/blagoobninsk/'),
								'img' => $u('card_m.png'),
								'tags' => [
										['text' => 'Сайт на WordPress', 'accent' => true],
										['text' => 'Собственная тема', 'accent' => false],
								],
						],
						[
								'title' => 'Сайт доставки цветов «Букет Ракета»',
								'short' => '«Букет Ракета», Оренбург',
								'link' => home_url('/cases/buketraket/'),
								'img' => $u('card_m-1.png'),
								'tags' => [
										['text' => 'Интернет-витрина', 'accent' => true],
										['text' => 'Каталог · Яндекс Карты', 'accent' => false],
								],
								'tag' => 'Интернет-витрина · Оренбург',
								'task' => 'Выбрать букет за пару кликов, увидеть цену и заказать доставку.',
								'done' => 'Каталог с ценами, заказ по фото, Яндекс Карты, MAX и Telegram, Метрика и Bitrix24.',
						],
						[
								'title' => 'Интернет-магазин «ADA Instruments»',
								'short' => 'ADA Instruments',
								'link' => home_url('/cases/ada-instruments/'),
								'img' => $u('card_m-2.png'),
								'tags' => [
										['text' => 'Каталог оборудования', 'accent' => true],
										['text' => 'Поиск · Личный кабинет', 'accent' => false],
								],
								'tag' => 'Интернет-магазин · оборудование',
								'task' => 'Понятный каталог профессионального оборудования с удобным поиском.',
								'done' => 'Каталог по категориям, поиск по сайту и личный кабинет.',
						],
						[
								'title' => 'Сайт швейной фабрики «ГОРИЗОНТ»',
								'short' => 'Фабрика «ГОРИЗОНТ»',
								'link' => home_url('/cases/horizon/'),
								'img' => $u('card_m-3.png'),
								'tags' => [
										['text' => 'Корпоративный сайт', 'accent' => true],
										['text' => 'Каталог · услуги · заказ', 'accent' => false],
								],
								'tag' => 'Корпоративный сайт · производство',
								'task' => 'Показать фабрику, продукцию, услуги и цены — от заявки до логистики.',
								'done' => 'Разделы о производстве, цены, этапы работы и оформление заказа на сайте.',
						],
				],
		];
	}

	/**
	 * Карточки кейсов — общий источник для cases.php, v2-trust.php и v3-cases.php.
	 *
	 * Основа — дефолтные кейсы: они присутствуют всегда, чтобы секции не пустели.
	 * Строки повторителя ACF «Кейсы» переопределяют дефолты по адресу кейса (ссылка),
	 * недостающие подполя старых строк дополняются из дефолтов, а кейсы, добавленные
	 * в админке сверх дефолтов, идут в конец. Значения админа всегда главнее.
	 *
	 * Картинка: у строк ACF это ID вложения (поле image), у дефолтов — адрес (img).
	 * Кейс без заполненных «Задача» и «Сделали» в блок v3-cases не попадает.
	 */
	function gusli_cases_cards(): array
	{
		$defaults = gusli_cases_defaults()['cases'];
		$group = function_exists('get_field') ? get_field('cases') : null;
		$group = is_array($group) ? $group : [];

		$path_of = static fn ($link): string => (string) wp_parse_url((string) $link, PHP_URL_PATH);

		$rows_by_path = [];
		foreach ((array) ($group['items'] ?? []) as $row) {
			if (!empty($row['title'])) {
				$rows_by_path[$path_of($row['link'] ?? '')] = $row;
			}
		}

		$items = [];
		foreach ($defaults as $def) {
			$path = $path_of($def['link']);
			if (isset($rows_by_path[$path])) {
				$items[] = ['row' => $rows_by_path[$path], 'def' => $def];
				unset($rows_by_path[$path]);
			} else {
				$items[] = ['row' => $def, 'def' => $def];
			}
		}
		foreach ($rows_by_path as $row) {
			$items[] = ['row' => $row, 'def' => []];
		}

		$cards = [];
		foreach ($items as $item) {
			$row = $item['row'];
			$def = $item['def'];

			$tags = [];
			foreach ((array) ($row['tags'] ?? []) as $tag) {
				if (!empty($tag['text'])) {
					$tags[] = ['text' => $tag['text'], 'accent' => !empty($tag['accent'])];
				}
			}

			$image_id = (int) ($row['image'] ?? 0);
			$img = (string) ($row['img'] ?? '');
			if ($image_id) {
				$img = (string) wp_get_attachment_image_url($image_id, 'large');
			} elseif ($img === '') {
				$img = (string) ($def['img'] ?? '');
			}

			$cards[] = [
					'title' => $row['title'],
					'short' => (string) ($row['short'] ?? '') ?: (string) ($def['short'] ?? ''),
					'alt' => (string) ($row['alt'] ?? '') ?: $row['title'],
					'link' => (string) ($row['link'] ?? ''),
					'image_id' => $image_id,
					'img' => $img,
					'tags' => $tags,
					'tag' => (string) ($row['tag'] ?? '') ?: (string) ($def['tag'] ?? ''),
					'task' => (string) ($row['task'] ?? '') ?: (string) ($def['task'] ?? ''),
					'done' => (string) ($row['done'] ?? '') ?: (string) ($def['done'] ?? ''),
			];
		}

		return $cards;
	}
