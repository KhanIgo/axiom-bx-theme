<?php
/**
 * Axiom Menu Component - PHP Template
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
?>

<nav class="ax-menu ax-menu--<?= htmlspecialchars($arParams['MENU_TYPE'] ?? 'horizontal') ?>" aria-label="<?= htmlspecialchars($arParams['MENU_TITLE'] ?? 'Main navigation') ?>">
    <ul class="ax-menu__list">
        <?php foreach ($arResult['MENU'] as $arItem): ?>
            <?php
            $bSelected = $arItem['SELECTED'] ?? false;
            $bHasChildren = !empty($arItem['PARAMS2']) || !empty($arItem['ITEMS']);
            $sClass = 'ax-menu__item';
            if ($bSelected) $sClass .= ' ax-menu__item--active';
            if ($bHasChildren) $sClass .= ' ax-menu__item--has-children';
            ?>
            
            <li class="<?= $sClass ?>">
                <a href="<?= htmlspecialchars($arItem['LINK']) ?>" class="ax-menu__link" 
                   <?php if ($arItem['TARGET'] ?? ''): ?>target="<?= htmlspecialchars($arItem['TARGET']) ?>"<?php endif; ?>
                   <?php if ($bSelected): ?>aria-current="page"<?php endif; ?>>
                    <?php if (!empty($arItem['ICON'])): ?>
                        <span class="ax-menu__icon"><?= $arItem['ICON'] ?></span>
                    <?php endif; ?>
                    
                    <span class="ax-menu__text"><?= htmlspecialchars($arItem['TEXT']) ?></span>
                    
                    <?php if ($bHasChildren): ?>
                        <span class="ax-menu__arrow" aria-hidden="true"></span>
                    <?php endif; ?>
                </a>
                
                <?php if ($bHasChildren): ?>
                    <ul class="ax-menu__submenu">
                        <?php
                        $arChildren = $arItem['PARAMS2'] ?? $arItem['ITEMS'] ?? [];
                        foreach ($arChildren as $arChild): ?>
                            <?php
                            $bChildSelected = $arChild['SELECTED'] ?? false;
                            $sChildClass = 'ax-menu__submenu-item';
                            if ($bChildSelected) $sChildClass .= ' ax-menu__submenu-item--active';
                            ?>
                            
                            <li class="<?= $sChildClass ?>">
                                <a href="<?= htmlspecialchars($arChild['LINK']) ?>" class="ax-menu__submenu-link"
                                   <?php if ($arChild['TARGET'] ?? ''): ?>target="<?= htmlspecialchars($arChild['TARGET']) ?>"<?php endif; ?>
                                   <?php if ($bChildSelected): ?>aria-current="page"<?php endif; ?>>
                                    <?= htmlspecialchars($arChild['TEXT']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
