<?php get_header(); ?>

<?php if (defined('GW_V2_MAX_URL')) : // Главная v3: светлая тема, один тёмный акцент (пакеты) ?>
	<?php get_template_part('template-parts/front-page/hero'); // блок Hero ?>
	<?php get_template_part('template-parts/front-page/v2-trust'); ?>
	<?php get_template_part('template-parts/front-page/reasons'); ?>
	<div id="fork" class="gw-v2-anchor" aria-hidden="true"></div>
	<div class="gw-v3-accent">
		<?php get_template_part('template-parts/front-page/bundle'); // пакеты + доп ?>
		<?php get_template_part('template-parts/front-page/compare'); // под кнопкой «Сравнить подробно» ?>
	</div>
	<?php get_template_part('template-parts/front-page/v3-after'); // Карты/Алиса + поддержка ?>
	<?php get_template_part('template-parts/front-page/v2-automation'); // Автоматизация процессов ?>
	<?php get_template_part('template-parts/front-page/v3-cases'); // один блок кейсов ?>
	<?php get_template_part('template-parts/front-page/process'); ?>
	<?php get_template_part('template-parts/front-page/faq-section'); ?>
	<?php get_template_part('template-parts/front-page/v2-cards', null, gusli_custom_v2_args()); // Кастом: поля ACF custom_v2, иначе дефолты ?>
	<?php get_template_part('template-parts/front-page/brief'); ?>
	<?php get_template_part('template-parts/front-page/v2-chat-placeholder'); ?>
<?php else : ?>
	<?php get_template_part('template-parts/front-page/hero'); ?>
	<?php get_template_part('template-parts/front-page/reasons'); ?>
	<?php get_template_part('template-parts/front-page/fork'); ?>
	<?php get_template_part('template-parts/front-page/bundle'); ?>
	<?php get_template_part('template-parts/front-page/custom'); ?>
	<?php get_template_part('template-parts/front-page/cases'); ?>
	<?php get_template_part('template-parts/front-page/process'); ?>
	<?php get_template_part('template-parts/front-page/faq-section'); ?>
	<?php get_template_part('template-parts/front-page/tasks'); ?>
	<?php get_template_part('template-parts/front-page/compare'); ?>
	<?php get_template_part('template-parts/front-page/brief'); ?>
<?php endif; ?>

<?php get_footer(); ?>
