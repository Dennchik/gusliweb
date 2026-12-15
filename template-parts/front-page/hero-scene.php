<?php
/**
 * Декоративная сцена Hero, используемая при отсутствии заданного пользовательского изображения.
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="gw-hero-scene" data-gw-hero-scene aria-hidden="true">
	<div class="gwh-floor"></div>
	<svg class="gwh-routes" viewBox="0 0 640 428" preserveAspectRatio="none" fill="none" focusable="false">
		<defs><path id="gwh-hero-network" d="M225 214H396Q423 214 423 187V89Q423 65 447 65H475 M423 151H470 M423 205V257Q423 273 444 273H476 M423 271V325Q423 345 444 345H470 M422 242H367Q350 242 350 261V282"/></defs>
		<use class="gwh-route" href="#gwh-hero-network"/>
		<use class="gwh-route gwh-route--phase" href="#gwh-hero-network"/>
		<circle class="gwh-node gwh-node--one" cx="423" cy="152" r="3.5"/>
		<circle class="gwh-node gwh-node--two" cx="423" cy="242" r="3.5"/>
		<circle class="gwh-node gwh-node--three" cx="423" cy="274" r="3"/>
	</svg>
	<div class="gwh-monitor">
		<div class="gwh-monitor__foot"></div>
		<div class="gwh-browser">
			<div class="gwh-browser__bar">
				<div class="gwh-window-controls"><i></i><i></i><i></i></div>
				<span class="gwh-address">
					<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" focusable="false"><rect x="6" y="10" width="12" height="10" rx="2"/><path d="M9 10V7a3 3 0 0 1 6 0v3"/></svg>
					gusliweb.ru
				</span>
			</div>
			<div class="gwh-mini">
				<div class="gwh-mini__nav">
					<span class="header__logo gwh-mini__logo"><span class="header__logo-image"></span>
						<span class="header__logo-text">
							<span>Gusli</span>
							<span>Web</span>
						</span>
					</span>
					<span class="gwh-mini__nav-lines"><i></i><i></i><i></i></span>
				</div>
				<div class="gwh-mini__copy">
					<span class="gwh-mini__kicker">Заявка с сайта</span>
					<b>Сайт для<br>вашего бизнеса</b>
					<div class="gwh-mini__rule"><i></i><i></i></div>
					<span class="gwh-mini__cta">Оставить заявку
						<svg class="gwh-cta-arrow" width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M4 12 12 4M6 4h6v6"/></svg>
						<svg class="gwh-cursor" width="23" height="26" viewBox="0 0 23 26" focusable="false">
							<path d="M2 2l18 13-8 1.5-3.1 7.3z" fill="#fff" stroke="#3b2b81" stroke-width="1.8" stroke-linejoin="round"/>
						</svg>
					</span>
				</div>
				<div class="gwh-mini__visual">
					<svg viewBox="0 0 140 125" fill="none" focusable="false">
						<path d="M70 10l58 31v43L70 115 12 84V41z" fill="#eae4ff" stroke="#ad9cf4" stroke-width="1.4"/>
						<path d="M12 41 70 72l58-31M70 72v43" stroke="#ad9cf4" stroke-width="1.4"/>
						<path d="m43 52 27-15 27 15-27 15z" fill="#b09af8" stroke="#9378eb"/>
						<path d="m43 52 .2 22L70 90l27-16V52L70 67z" fill="#c6b5fb" stroke="#9378eb"/>
						<path d="M70 67v23" stroke="#9378eb"/>
						<path d="M103 24h18m-9-9v18M20 92h12m-6-6v12" stroke="#735ae9" stroke-width="1.8" stroke-linecap="round"/>
					</svg>
				</div>
			</div>
		</div>
	</div>
	<div class="gwh-packet">
		<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" focusable="false"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
	</div>
	<div class="gwh-card gwh-card--notify gw-glass">
		<div class="gwh-card__header">
			<span class="gwh-icon gwh-icon--max">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M12 3.5c-4.7 0-8.5 3.4-8.5 7.7 0 1.9.8 3.7 2.1 5L5 20.5l4.1-1.6c.9.3 1.9.4 2.9.4 4.7 0 8.5-3.4 8.5-7.7S16.7 3.5 12 3.5z"/><path d="M8.5 11.5h7"/></svg>
			</span>
			<div><b>Уведомление в MAX</b><span>MAX / Telegram</span></div>
			<svg class="gwh-telegram" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M21 4 3 11l6 2.2L11.5 20l3.2-4.3L19 19z"/><path d="m9 13.2 7.5-5.7"/></svg>
		</div>
		<span class="gwh-message">Новая заявка GW‑0152</span>
	</div>
	<div class="gwh-card gwh-card--crm gw-glass">
		<div class="gwh-card__header">
			<span class="gwh-icon gwh-icon--crm">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" focusable="false"><rect x="4" y="4" width="16" height="16" rx="3"/><path d="M12 4v16M7 9h2m6 0h2m-10 4h2"/></svg>
			</span>
			<div><b>Сделка в CRM.</b><span> Воронка заявок</span></div>
		</div>
		<div class="gwh-crm-board">
			<div><b>Новые</b></div><div><b>В работе</b></div>
			<span class="gwh-deal">GW‑0152</span>
		</div>
	</div>
	<div class="gwh-card gwh-card--invoice gw-glass">
		<div class="gwh-card__header">
			<span class="gwh-icon gwh-icon--invoice">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M6 3.5h9l3 3v14H6zM14 3.5v4h4M9 11h6m-6 4h4"/></svg>
			</span>
			<div><b>Счёт в бухгалтерии</b><span class="gwh-invoice-status">Счёт выставлен ✓</span></div>
		</div>
	</div>
	<div class="gwh-phone">
		<div class="gwh-phone__screen">
			<div class="gwh-phone__head"><i></i><b>ИИ-консультант ответил</b></div>
			<div class="gwh-chat"><span>Здравствуйте! Чем помочь?</span></div>
			<div class="gwh-phone__input"><i></i><span>↑</span></div>
		</div>
	</div>
	<div class="gwh-card gwh-card--stats gw-glass">
		<div class="gwh-stats-head"><b>Рост заявок</b><span>Аналитика · демо</span></div>
		<div class="gwh-stats">
			<div class="gwh-stats-values">
				<span>Новые заявки</span>
				<div class="gwh-number"><i>148</i><i>149</i><i>150</i><i>151</i><i>152</i></div>
			</div>
			<div class="gwh-growth">
				<span>+34%</span>
				<svg class="gwh-spark" viewBox="0 0 100 35" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" focusable="false">
					<path d="M3 32 22 27l13 3"/><path d="M35 30 55 15l12 4"/><path d="M67 19 96 4"/><path d="M88 4h8v8"/>
				</svg>
			</div>
		</div>
	</div>
</div>
