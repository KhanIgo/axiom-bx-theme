<?php
/**
 * Axiom Theme - Template Description
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

return [
    'name' => 'Axiom',
    'description' => 'Universal customizable theme with Twig and PHP support',
    'group' => 'axiom',
    'preview' => 'preview.jpg',
    'screenshot' => 'screenshot.jpg',
    
    // Available areas
    'areas' => [
        'logo' => 'Logo',
        'footer' => 'Footer',
    ],
    
    // Template parameters
    'params' => [
        // Main settings
        'logo' => [
            'name' => 'Логотип',
            'type' => 'file',
            'default' => '',
        ],
        'favicon' => [
            'name' => 'Фавикон',
            'type' => 'file',
            'default' => '',
        ],
        'siteName' => [
            'name' => 'Название сайта',
            'type' => 'text',
            'default' => '',
        ],
        'siteDescription' => [
            'name' => 'Описание сайта',
            'type' => 'textarea',
            'default' => '',
        ],
        
        // Design settings
        'primary_color' => [
            'name' => 'Основной цвет',
            'type' => 'color',
            'default' => '#3b82f6',
        ],
        'accent_color' => [
            'name' => 'Акцентный цвет',
            'type' => 'color',
            'default' => '#f59e0b',
        ],
        'font_heading' => [
            'name' => 'Шрифт заголовков',
            'type' => 'select',
            'values' => [
                'Inter' => 'Inter',
                'Roboto' => 'Roboto',
                'Open Sans' => 'Open Sans',
                'Montserrat' => 'Montserrat',
            ],
            'default' => 'Inter',
        ],
        'font_body' => [
            'name' => 'Шрифт текста',
            'type' => 'select',
            'values' => [
                'Inter' => 'Inter',
                'Roboto' => 'Roboto',
                'Open Sans' => 'Open Sans',
                'Lato' => 'Lato',
            ],
            'default' => 'Inter',
        ],
        'container_width' => [
            'name' => 'Ширина контейнера',
            'type' => 'select',
            'values' => [
                'sm' => '640px',
                'md' => '768px',
                'lg' => '1024px',
                'xl' => '1280px',
                '2xl' => '1536px',
            ],
            'default' => 'xl',
        ],
        'border_radius' => [
            'name' => 'Скругление углов',
            'type' => 'select',
            'values' => [
                'none' => '0px',
                'sm' => '4px',
                'base' => '8px',
                'lg' => '12px',
                'xl' => '16px',
                'full' => 'Full',
            ],
            'default' => 'base',
        ],
        
        // Header settings
        'header_type' => [
            'name' => 'Тип шапки',
            'type' => 'select',
            'values' => [
                'default' => 'Обычная',
                'sticky' => 'Липкая',
                'transparent' => 'Прозрачная',
            ],
            'default' => 'default',
        ],
        'show_search' => [
            'name' => 'Показывать поиск',
            'type' => 'checkbox',
            'default' => 'Y',
        ],
        'show_phone' => [
            'name' => 'Показывать телефон',
            'type' => 'checkbox',
            'default' => 'Y',
        ],
        
        // Footer settings
        'footer_columns' => [
            'name' => 'Количество колонок',
            'type' => 'select',
            'values' => [
                '2' => '2',
                '3' => '3',
                '4' => '4',
            ],
            'default' => '4',
        ],
        'show_social' => [
            'name' => 'Социальные сети',
            'type' => 'checkbox',
            'default' => 'Y',
        ],
        'show_newsletter' => [
            'name' => 'Форма подписки',
            'type' => 'checkbox',
            'default' => 'N',
        ],
        'copyright_text' => [
            'name' => 'Текст копирайта',
            'type' => 'text',
            'default' => '',
        ],
        
        // Template engine settings
        'template_engine' => [
            'name' => 'Шаблонизатор',
            'type' => 'select',
            'values' => [
                'auto' => 'Авто (Twig приоритет)',
                'twig' => 'Только Twig',
                'php' => 'Только PHP',
            ],
            'default' => 'auto',
        ],
        'twig_cache' => [
            'name' => 'Кэширование Twig',
            'type' => 'checkbox',
            'default' => 'Y',
        ],
        'twig_debug' => [
            'name' => 'Режим отладки Twig',
            'type' => 'checkbox',
            'default' => 'N',
        ],
        
        // Contact settings
        'phone' => [
            'name' => 'Телефон',
            'type' => 'text',
            'default' => '',
        ],
        'email' => [
            'name' => 'Email',
            'type' => 'text',
            'default' => '',
        ],
        'address' => [
            'name' => 'Адрес',
            'type' => 'textarea',
            'default' => '',
        ],
        
        // Social networks
        'vk' => [
            'name' => 'ВКонтакте',
            'type' => 'text',
            'default' => '',
        ],
        'telegram' => [
            'name' => 'Telegram',
            'type' => 'text',
            'default' => '',
        ],
        'youtube' => [
            'name' => 'YouTube',
            'type' => 'text',
            'default' => '',
        ],
        'facebook' => [
            'name' => 'Facebook',
            'type' => 'text',
            'default' => '',
        ],
        'instagram' => [
            'name' => 'Instagram',
            'type' => 'text',
            'default' => '',
        ],
        'whatsapp' => [
            'name' => 'WhatsApp',
            'type' => 'text',
            'default' => '',
        ],
    ],
];
