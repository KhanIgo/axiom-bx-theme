<?php
/**
 * Axiom Theme - Twig Configuration
 */

return [
    // Global template mode: auto|twig|php
    'default_mode' => 'auto',
    
    // Twig settings
    'twig' => [
        'cache' => true,
        'cache_path' => '/local/cache/twig/',
        'debug' => false,
        'auto_reload' => true,
        'strict_variables' => false,
        'charset' => 'UTF-8',
        
        // Template paths
        'paths' => [
            __DIR__ . '/twig/',
            __DIR__ . '/local/templates/axiom/twig/',
            __DIR__ . '/local/templates/axiom/components/',
        ],
    ],
    
    // Component-specific modes
    'component_modes' => [
        'bitrix:menu' => 'twig',
        'bitrix:news' => 'auto',
        'bitrix:catalog' => 'auto',
        'bitrix:form.result.new' => 'auto',
        'bitrix:search.form' => 'twig',
    ],
    
    // Global Twig variables
    'globals' => [
        'siteName' => '',
        'siteDescription' => '',
        'logo' => '',
        'primaryColor' => '#3b82f6',
        'isAdmin' => false,
    ],
];
