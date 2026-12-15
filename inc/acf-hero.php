<?php

/**
 * Первая секция главной страницы (template-parts/front-page/hero.php).
 *
 * Группа полей «Главная: первая секция» лежит в acf-json/group_gusli_hero.json.
 * ACF сам читает эту папку, а в админке (ACF → Группы полей) группа видна и редактируется.
 * Если группы там нет или рядом написано «Доступна синхронизация», нажмите «Синхронизировать».
 *
 * Значения по умолчанию лежат в gusli_hero_defaults() и показываются, пока поля пустые.
 */

// Папка с JSON полей ACF: сохранение из админки и загрузка идут в одно и то же место.
add_filter('acf/settings/save_json', function (): string {
    return get_template_directory() . '/acf-json';
});

add_filter('acf/settings/load_json', function (array $paths): array {
    $paths[] = get_template_directory() . '/acf-json';

    return array_unique($paths);
});

/**
 * Тексты первой секции по умолчанию (v2). Показываются, пока поля ACF пустые.
 */
function gusli_hero_defaults(): array
{
    return [
        'title'          => 'Заявки с сайта в Telegram и Max',
        'title_accent'   => 'за 7–10 дней',
        'description'    => 'Лендинги и сайты для малого бизнеса: заявки сразу приходят вам в Telegram и Max, а бот или ИИ-консультант отвечает клиентам, пока вы заняты.',
        'button_primary' => 'Проверим ваш сайт за 40 минут — бесплатно',
        'button_text'    => 'Написать в Max / Telegram',
        'button_link'    => defined('GW_V2_MAX_URL') ? GW_V2_MAX_URL : '#cases',
        'badges'         => [
            'Лендинг под рекламу',
            'Боты для заявок и ИИ-консультант',
            'Яндекс Карты, Метрика, SEO-база',
        ],
        'note'           => 'Отвечаем в течение рабочего дня',
        'image_alt'      => 'Превью работ GUSLI MEDIA',
        'stats'          => [
            ['value' => '7 дней', 'label' => 'минимальный срок запуска лендинга'],
            ['value' => '90+', 'label' => 'PageSpeed на мобильных после переноса'],
            ['value' => '0 ₽', 'label' => 'стоимость первичной диагностики'],
            ['value' => '100%', 'label' => 'проектов передаём с исходным кодом'],
        ],
    ];
}
