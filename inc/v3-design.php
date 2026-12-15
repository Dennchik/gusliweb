<?php
/**
 * inc/v3-design.php — дизайн v3 (staging, 10.12.2026).
 * assets/v3.css        — светлая тема главной, кнопки, карточки, отступы (только body.gw-v3, кроме шапки).
 * assets/v3-glass.css  — стекло для окон: чат, модалки, мобильное меню. Отдельный файл, чтобы его мог
 *                        переиспользовать виджет «Гусли веб» (плагин gusliweb-chat).
 * assets/v3.js         — reveal-on-scroll, «Сравнить подробно», «Ещё вопросы». Без библиотек.
 */

add_filter('body_class', static function (array $classes): array {
	if (is_front_page()) {
		$classes[] = 'gw-v3';
	}
	return $classes;
});

add_action('wp_enqueue_scripts', static function (): void {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	// Стекло и короткая кнопка «Заявка» в шапке нужны на всех страницах.
	wp_enqueue_style('gw-v3-glass', $uri . '/assets/v3-glass.css', [], (string) filemtime($dir . '/assets/v3-glass.css'));
	wp_enqueue_style('gw-v3', $uri . '/assets/v3.css', ['gw-v3-glass'], (string) filemtime($dir . '/assets/v3.css'));
	if (is_front_page()) {
		wp_enqueue_script('gw-v3', $uri . '/assets/v3.js', [], (string) filemtime($dir . '/assets/v3.js'), true);
	}
}, 20);
