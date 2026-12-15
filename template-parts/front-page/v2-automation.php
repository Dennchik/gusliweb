<?php
	/**
	 * template-parts/front-page/v2-automation.php
	 * — блок «Автоматизация процессов» (10.12.2026).
	 * Стили: assets/v3-automation.css (подключается ниже, только под body.gw-v3). Иконки — inline SVG, картинок нет.
	 * Кнопка «Обсудить задачу» открывает чат (плагин gusliweb-chat) с темой «automation»; без чата ведёт на бриф
	 * (#brief). Названия систем — примеры, партнёрство не заявляется.
	 */
	$gw_auto_css = get_template_directory() . '/assets/v3-automation.css';
	$gw_ico = static function (string $d): string {
		return '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
	};
	$gw_cards = [
			[
					'ico' => $gw_ico('<path d="M4 5h16v11H8l-4 4z"/><path d="M8 9h8M8 12h5"/>'),
					'pain' => 'Заявки теряются в мессенджерах и почте',
					'sol' => 'Все обращения с сайта, из MAX и Telegram попадают в CRM (например, Битрикс24 или amoCRM), а менеджеру сразу приходит уведомление.',
			],
			[
					'ico' => $gw_ico('<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8M8 11h2m4 0h2M8 15h2m4 0h2"/>'),
					'pain' => 'Учёт и бухгалтерия — ручной перенос данных',
					'sol' => 'Настроим обмен между сайтом и учётной системой (например, 1С, Контур, МойСклад): заказы, остатки и цены без перепечатывания.',
			],
			[
					'ico' => $gw_ico('<rect x="4" y="8" width="16" height="11" rx="3"/><path d="M12 4v4M9 13h.01M15 13h.01M9 16h6"/>'),
					'pain' => 'Одни и те же вопросы клиентов с утра до вечера',
					'sol' => 'Чат-бот в MAX и Telegram или ИИ-консультант, как на этом сайте: отвечает по вашему прайсу и FAQ, а сложное передаёт менеджеру.',
			],
			[
					'ico' => $gw_ico('<circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="6" r="2.5"/><circle cx="18" cy="18" r="2.5"/><path d="M8.3 11l7.4-3.7M8.3 13l7.4 3.7"/>'),
					'pain' => 'Сервисы работают сами по себе и не «дружат»',
					'sol' => 'API-интеграции: сайт, CRM, таблицы, почта и мессенджеры обмениваются данными автоматически, без копирования руками.',
			],
			[
					'ico' => $gw_ico('<path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/>'),
					'pain' => 'Отчёты собираются вручную',
					'sol' => 'Автоотчёты и уведомления: сводка по заявкам, оплатам и задачам приходит в мессенджер или на почту по расписанию.',
			],
			[
					'ico' => $gw_ico('<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4M8 15h3"/>'),
					'pain' => 'Запись и оплата — через долгую переписку',
					'sol' => 'Онлайн-запись и приём оплаты на сайте, подтверждения и напоминания клиентам уходят автоматически.',
			],
	];
	$gw_steps = [
			['n' => '01', 't' => 'Бесплатный разбор', 'p' => 'Разберём ваш процесс: какими системами пользуетесь, где теряется время и заявки, сколько людей задействовано.'],
			['n' => '02', 't' => 'План и смета', 'p' => 'Предложим, что и в каком порядке автоматизировать. Стоимость и сроки фиксируем в договоре до старта.'],
			['n' => '03', 't' => 'Настройка и поддержка', 'p' => 'Подключаем, проверяем на ваших данных, объясняем, как пользоваться, и остаёмся на связи после запуска.'],
	];
?>
<link rel="stylesheet"
		href="<?php echo esc_url(get_template_directory_uri() . '/assets/v3-automation.css?v=' . (is_readable($gw_auto_css) ? filemtime($gw_auto_css) : '1')); ?>">
<section class="main-content__section" id="automation">
	<div class="gw-auto">
		<div class="gw-auto__container container">
			<div class="sec-head gw-auto__head">
				<div class="gw-auto__eye-brow">Автоматизация процессов</div>
				<h2>Автоматизируем рутину: бухгалтерия, CRM, боты, API</h2>
				<p>Если заявки теряются, данные приходится переносить руками, а отчёты собирать вечерами, — это решается
					настройкой систем. Подключим то, чем вы уже пользуетесь, и свяжем между собой.</p>
			</div>

			<div class="gw-auto__grid">
				<?php foreach ($gw_cards as $c) : ?>
					<article class="gw-auto__card">
						<span class="gw-auto__ico"><?php echo $c['ico']; // phpcs:ignore WordPress.Security.EscapeOutput — статический inline SVG ?></span>
						<p class="gw-auto__pain"><?php echo esc_html($c['pain']); ?></p>
						<p class="gw-auto__sol"><?php echo esc_html($c['sol']); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
			<p class="gw-auto__note">Названия систем — примеры. Подключаем то, чем вы уже пользуетесь, если у неё есть
				обмен данными или API.</p>

			<div class="gw-auto__how">
				<h3>Как работаем</h3>
				<ol class="gw-auto__steps">
					<?php foreach ($gw_steps as $s) : ?>
						<li class="gw-glass gw-glass--dark gw-auto__step">
							<span class="gw-auto__n"><?php echo esc_html($s['n']); ?></span>
							<b><?php echo esc_html($s['t']); ?></b>
							<span><?php echo esc_html($s['p']); ?></span>
						</li>
					<?php endforeach; ?>
				</ol>
				<div class="gw-auto__cta">
					<a class="button button--primary" href="#brief" data-gw-chat-open data-gw-chat-topic="automation">Обсудить
						задачу</a>
					<a class="gw-v3-btn gw-v3-btn--ghost gw-v3-btn--on-dark anchor-link" href="#brief">Оставить заявку в
						брифе</a>
					<span class="gw-auto__price">Стоимость — после бесплатного разбора задачи.</span>
				</div>
			</div>
		</div>
	</div>
</section>
