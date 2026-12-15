<?php
/**
 * inc/v2-content.php — главная v2/v3: константы мессенджеров, редиректы, ассеты.
 *
 * Контент главной лежит в ACF (страница id=2, группа «Главная страница»);
 * пока поля пустые, шаблоны показывают значения по умолчанию из inc/acf-*.php.
 * Подмена значений фильтром acf/format_value удалена: правки в админке работают.
 * Наличие константы GW_V2_MAX_URL шаблоны используют как признак вёрстки v2/v3.
 */

const GW_V2_MAX_URL = 'https://max.ru/id402572203563_4_bot';
const GW_V2_TG_URL  = 'https://t.me/gusli_studio';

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
