<?php
/**
 * Axiom Search Form Component - PHP Template
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}
?>

<form class="ax-search" action="<?= htmlspecialchars($arParams['PAGE'] ?? '/search/') ?>" method="get" role="search">
    <div class="ax-search__inner">
        <label for="ax-search-input" class="ax-visually-hidden">Search</label>
        <input 
            type="search" 
            id="ax-search-input" 
            class="ax-search__input ax-form__input" 
            name="q" 
            value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
            placeholder="Search..."
            autocomplete="off"
        >
        
        <button type="submit" class="ax-search__submit ax-btn ax-btn--icon" aria-label="Search">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
        </button>
    </div>
    
    <div class="ax-search__results" aria-live="polite" aria-hidden="true"></div>
</form>
