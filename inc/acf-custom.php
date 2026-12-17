<?php

/**
 * Блок «Сложнее пакета» главной v3 (v2-cards перед формой заявки; в админке — «Пятая секция (Сложнее пакета)»).
 * Поля ACF: custom_v2 в acf-json/group_gusli_hero.json. Дефолты = текущие тексты сайта.
 */
function gusli_custom_v2_defaults(): array
{
    return [
        'eyebrow'  => 'Сложнее пакета',
        'title'    => 'Каталог, магазин или своя логика',
        'lead'     => '',
        'items'    => [
            [
                'mono'  => 'СЕРВИС',
                'title' => 'Каталог, магазин или запись',
                'text'  => 'Всё из пакета «Сайт» плюс каталог с фильтрами, корзина и онлайн-оплата или запись, CRM, базовый личный кабинет. 5–7 недель.',
                'price' => '290 000 ₽ фикс',
            ],
            [
                'mono'  => 'КАСТОМ',
                'title' => 'Проект под задачу, со сметой по этапам',
                'text'  => 'Личный кабинет, 1С, внешние API, несколько ролей. Сначала бесплатная диагностика, затем аналитика (от 60 000 ₽) и прототип со сметой (от 90 000 ₽).',
                'price' => 'от 450 000 ₽',
            ],
        ],
        'cta_text' => 'Запросить диагностику',
        'cta_link' => '#brief',
        'note'     => 'Бесплатно и ни к чему не обязывает.',
    ];
}

/**
 * Аргументы для get_template_part('template-parts/front-page/v2-cards'):
 * поля ACF custom_v2, а если они пустые — значения по умолчанию.
 */
function gusli_custom_v2_args(): array
{
    $defaults = gusli_custom_v2_defaults();
    $group = function_exists('get_field') ? get_field('custom_v2') : null;
    $group = is_array($group) ? $group : [];

    $text = static function (string $key) use ($group, $defaults): string {
        $value = trim((string) ($group[$key] ?? ''));

        return $value !== '' ? $value : $defaults[$key];
    };

    $items = [];
    foreach ((array) ($group['items'] ?? []) as $row) {
        if (!empty($row['title'])) {
            $items[] = [
                'mono'  => $row['mono'] ?? '',
                'title' => $row['title'],
                'text'  => $row['text'] ?? '',
                'price' => $row['price'] ?? '',
            ];
        }
    }
    $items = $items ?: $defaults['items'];

    return [
        'id'      => 'custom',
        'mod'     => 'custom',
        'eyebrow' => $text('eyebrow'),
        'title'   => $text('title'),
        'lead'    => $text('lead'),
        'items'   => $items,
        'cta'     => $text('cta_text') !== '' ? ['text' => $text('cta_text'), 'link' => $text('cta_link')] : [],
        'note'    => $text('note'),
    ];
}
