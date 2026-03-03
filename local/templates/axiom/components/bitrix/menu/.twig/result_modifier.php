<?php
/**
 * Axiom Menu Component - Result Modifier (Twig)
 * Prepares menu data for Twig template
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

// Transform menu data for Twig
$arResult['MENU_ITEMS'] = [];

if (!empty($arResult['MENU'])) {
    foreach ($arResult['MENU'] as $arItem) {
        $menuItem = [
            'text' => $arItem['TEXT'],
            'link' => $arItem['LINK'],
            'selected' => $arItem['SELECTED'] ?? false,
            'icon' => $arItem['PARAMS']['ICON'] ?? '',
            'target' => $arItem['PARAMS']['TARGET'] ?? '',
            'children' => [],
        ];
        
        // Process children
        $arChildren = $arItem['PARAMS2'] ?? $arItem['ITEMS'] ?? [];
        if (!empty($arChildren)) {
            foreach ($arChildren as $arChild) {
                $menuItem['children'][] = [
                    'text' => $arChild['TEXT'],
                    'link' => $arChild['LINK'],
                    'selected' => $arChild['SELECTED'] ?? false,
                    'target' => $arChild['PARAMS']['TARGET'] ?? '',
                ];
            }
        }
        
        $arResult['MENU_ITEMS'][] = $menuItem;
    }
}

// Additional data for Twig
$arResult['MENU_TYPE'] = $arParams['MENU_TYPE'] ?? 'horizontal';
$arResult['MENU_TITLE'] = $arParams['MENU_TITLE'] ?? 'Main navigation';
