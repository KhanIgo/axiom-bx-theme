<?php
/**
 * Axiom Menu Component - Result Modifier (PHP)
 * Prepares menu data for template
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

// Process menu items
if (!empty($arResult['MENU'])) {
    foreach ($arResult['MENU'] as &$arItem) {
        // Add custom parameters
        $arItem['ICON'] = $arItem['PARAMS']['ICON'] ?? '';
        $arItem['TARGET'] = $arItem['PARAMS']['TARGET'] ?? '';
        
        // Process children
        if (!empty($arItem['ITEMS'])) {
            foreach ($arItem['ITEMS'] as &$arChild) {
                $arChild['TARGET'] = $arChild['PARAMS']['TARGET'] ?? '';
            }
        }
    }
    unset($arItem, $arChild);
}

// Store processed menu
$arResult['MENU'] = $arResult['MENU'] ?? [];
