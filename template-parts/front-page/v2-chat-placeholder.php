<?php
/**
 * template-parts/front-page/v2-chat-placeholder.php — ВИЗУАЛЬНАЯ ЗАГЛУШКА виджета ИИ-консультанта «Гусли веб».
 * Никаких запросов к API и токенов. Когда включён плагин gusliweb-chat (html.gwchat-on), заглушка скрывается им самим.
 * Стили окна — assets/v3-glass.css (.gw-glass, .gw-sheet).
 */
?>
<div class="gw-v2-chat" data-gw-chat>
	<div class="gw-v2-chat__panel gw-glass gw-glass--dark gw-sheet gw-anim" id="gw-v2-chat-panel" role="dialog" aria-modal="false" aria-label="ИИ-консультант «Гусли веб»" data-state="closed" hidden>
		<div class="gw-v2-chat__head"><b>«Гусли веб»</b><span>ИИ-консультант · YandexGPT</span>
			<button type="button" class="gw-glass__close" data-gw-chat-close aria-label="Закрыть">×</button></div>
		<div class="gw-v2-chat__msgs">
			<p class="gw-v2-chat__msg">Здравствуйте! Я отвечу на вопросы о пакетах, сроках и ценах Gusli Web, а если нужно — передам диалог менеджеру.</p>
			<p class="gw-v2-chat__msg gw-v2-chat__msg--demo">Демо-версия: здесь появится чат с консультантом.</p>
		</div>
		<div class="gw-v2-chat__foot">
			<a href="<?php echo esc_url(GW_V2_MAX_URL); ?>" target="_blank" rel="noopener">Написать в Max</a>
			<a href="<?php echo esc_url(GW_V2_TG_URL); ?>" target="_blank" rel="noopener">Telegram</a>
		</div>
	</div>
	<button type="button" class="gw-v2-chat__bubble" data-gw-chat-open aria-controls="gw-v2-chat-panel" aria-expanded="false">
		<span class="gw-v2-chat__dot"></span>Спросить ИИ-консультанта
	</button>
</div>
