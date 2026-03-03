<?php
/**
 * Axiom Theme - Header
 * Supports both PHP and Twig rendering
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

// Include template engine
require_once __DIR__ . '/../../../lib/TemplateEngine.php';

use Axiom\Theme\TemplateEngine;

// Get template mode
$templateMode = TemplateEngine::getTemplateMode('axiom:header', __DIR__);

// Check if Twig template should be used
if ($templateMode === TemplateEngine::MODE_TWIG || 
    ($templateMode === TemplateEngine::MODE_AUTO && file_exists(__DIR__ . '/header.twig'))) {
    
    // Prepare data for Twig
    $twigData = [
        'siteName' => COption::GetOptionString('main', 'site_name', ''),
        'siteDescription' => COption::GetOptionString('main', 'site_description', ''),
        'themeSettings' => [
            'logo' => COption::GetOptionString('axiom.theme', 'logo', ''),
            'phone' => COption::GetOptionString('axiom.theme', 'phone', ''),
            'email' => COption::GetOptionString('axiom.theme', 'email', ''),
            'vk' => COption::GetOptionString('axiom.theme', 'vk', ''),
            'telegram' => COption::GetOptionString('axiom.theme', 'telegram', ''),
            'youtube' => COption::GetOptionString('axiom.theme', 'youtube', ''),
        ],
        'headerTransparent' => COption::GetOptionString('axiom.theme', 'header_type', '') === 'transparent',
        'headerSticky' => COption::GetOptionString('axiom.theme', 'header_type', '') === 'sticky',
        'showSearch' => COption::GetOptionString('axiom.theme', 'show_search', 'Y') === 'Y',
        'isAdmin' => $USER->IsAdmin(),
    ];
    
    // Render with Twig
    try {
        $twig = TemplateEngine::getTwig();
        echo $twig->render('includes/_header.twig', $twigData);
        return;
    } catch (Exception $e) {
        if ($templateMode === TemplateEngine::MODE_TWIG) {
            throw $e;
        }
        // Fallback to PHP
    }
}

// PHP template (fallback)
?>

<header class="ax-header" data-header>
    <div class="ax-container">
        <div class="ax-header__inner">
            <a href="/" class="ax-header__logo">
                <?php
                $logo = COption::GetOptionString('axiom.theme', 'logo', '');
                if ($logo): ?>
                    <img src="<?= htmlspecialchars($logo) ?>" alt="<?= htmlspecialchars(COption::GetOptionString('main', 'site_name', '')) ?>">
                <?php else: ?>
                    <span class="ax-header__logo-text"><?= htmlspecialchars(COption::GetOptionString('main', 'site_name', '')) ?></span>
                <?php endif; ?>
            </a>
            
            <nav class="ax-header__nav">
                <?php
                $APPLICATION->IncludeComponent(
                    'bitrix:menu',
                    'axiom',
                    [
                        'ROOT_MENU_TYPE' => 'top',
                        'MENU_CACHE_TYPE' => 'A',
                        'MENU_CACHE_TIME' => '3600000',
                        'MENU_CACHE_USE_GROUPS' => 'Y',
                        'MENU_CACHE_GET_VARS' => [],
                        'MAX_LEVEL' => '2',
                        'USE_EXT' => 'Y',
                        'DELAY' => 'N',
                        'ALLOW_MULTI_SELECT' => 'N',
                    ],
                    false
                );
                ?>
            </nav>
            
            <div class="ax-header__actions">
                <?php if (COption::GetOptionString('axiom.theme', 'show_search', 'Y') === 'Y'): ?>
                    <div class="ax-header__search">
                        <?php
                        $APPLICATION->IncludeComponent(
                            'bitrix:search.form',
                            'axiom',
                            ['PAGE' => '/search/'],
                            false
                        );
                        ?>
                    </div>
                <?php endif; ?>
                
                <button class="ax-header__theme-toggle" data-theme-toggle aria-label="Toggle theme">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                    </svg>
                </button>
                
                <?php
                $phone = COption::GetOptionString('axiom.theme', 'phone', '');
                if ($phone): ?>
                    <a href="tel:<?= preg_replace('/[^0-9+]/', '', $phone) ?>" class="ax-header__phone">
                        <?= htmlspecialchars($phone) ?>
                    </a>
                <?php endif; ?>
                
                <button class="ax-header__mobile-toggle" data-mobile-menu-toggle aria-label="Menu">
                    <span class="ax-mobile-menu-toggle__icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>
            </div>
        </div>
    </div>
</header>

<div class="ax-mobile-menu" id="mobile-menu">
    <div class="ax-mobile-menu__inner">
        <nav class="ax-mobile-menu__nav">
            <?php
            $APPLICATION->IncludeComponent(
                'bitrix:menu',
                'axiom',
                [
                    'ROOT_MENU_TYPE' => 'top',
                    'MENU_CACHE_TYPE' => 'A',
                    'MENU_CACHE_TIME' => '3600000',
                    'MAX_LEVEL' => '2',
                    'USE_EXT' => 'Y',
                ],
                false
            );
            ?>
        </nav>
    </div>
</div>
