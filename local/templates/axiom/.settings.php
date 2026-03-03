<?php
/**
 * Axiom Theme - Settings
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

return [
    // Template engine mode: auto|twig|php
    'templateEngine' => 'auto',
    
    // Component modes
    'componentModes' => [
        'bitrix:menu' => 'twig',
        'bitrix:news' => 'auto',
        'bitrix:catalog' => 'auto',
    ],
    
    // Features
    'features' => [
        'darkMode' => true,
        'lazyLoad' => true,
        'mobileMenu' => true,
    ],
];
