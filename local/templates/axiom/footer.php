<?php
/**
 * Axiom Theme - Footer
 * Supports both PHP and Twig rendering
 */

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

// Include template engine
require_once __DIR__ . '/../../../lib/TemplateEngine.php';

use Axiom\Theme\TemplateEngine;

// Get template mode
$templateMode = TemplateEngine::getTemplateMode('axiom:footer', __DIR__);

// Check if Twig template should be used
if ($templateMode === TemplateEngine::MODE_TWIG || 
    ($templateMode === TemplateEngine::MODE_AUTO && file_exists(__DIR__ . '/footer.twig'))) {
    
    // Prepare data for Twig
    $twigData = [
        'siteName' => COption::GetOptionString('main', 'site_name', ''),
        'siteDescription' => COption::GetOptionString('main', 'site_description', ''),
        'themeSettings' => [
            'logo' => COption::GetOptionString('axiom.theme', 'logo', ''),
            'phone' => COption::GetOptionString('axiom.theme', 'phone', ''),
            'email' => COption::GetOptionString('axiom.theme', 'email', ''),
            'address' => COption::GetOptionString('axiom.theme', 'address', ''),
            'vk' => COption::GetOptionString('axiom.theme', 'vk', ''),
            'telegram' => COption::GetOptionString('axiom.theme', 'telegram', ''),
            'youtube' => COption::GetOptionString('axiom.theme', 'youtube', ''),
            'facebook' => COption::GetOptionString('axiom.theme', 'facebook', ''),
            'instagram' => COption::GetOptionString('axiom.theme', 'instagram', ''),
            'whatsapp' => COption::GetOptionString('axiom.theme', 'whatsapp', ''),
        ],
        'showNewsletter' => COption::GetOptionString('axiom.theme', 'show_newsletter', 'N') === 'Y',
        'showSocial' => COption::GetOptionString('axiom.theme', 'show_social', 'Y') === 'Y',
        'copyrightText' => COption::GetOptionString('axiom.theme', 'copyright_text', ''),
    ];
    
    // Render with Twig
    try {
        $twig = TemplateEngine::getTwig();
        echo $twig->render('includes/_footer.twig', $twigData);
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

<footer class="ax-footer">
    <div class="ax-container">
        <div class="ax-footer__main">
            <div class="ax-grid ax-grid--cols-4">
                <div class="ax-footer__column">
                    <div class="ax-footer__logo">
                        <?php
                        $logo = COption::GetOptionString('axiom.theme', 'logo', '');
                        if ($logo): ?>
                            <img src="<?= htmlspecialchars($logo) ?>" alt="<?= htmlspecialchars(COption::GetOptionString('main', 'site_name', '')) ?>">
                        <?php else: ?>
                            <span class="ax-footer__logo-text"><?= htmlspecialchars(COption::GetOptionString('main', 'site_name', '')) ?></span>
                        <?php endif; ?>
                    </div>
                    <p class="ax-footer__description">
                        <?= htmlspecialchars(COption::GetOptionString('main', 'site_description', '')) ?>
                    </p>
                    
                    <?php if (COption::GetOptionString('axiom.theme', 'show_social', 'Y') === 'Y'): ?>
                        <div class="ax-social">
                            <?php
                            $socials = [
                                'vk' => 'VKontakte',
                                'telegram' => 'Telegram',
                                'youtube' => 'YouTube',
                                'facebook' => 'Facebook',
                                'instagram' => 'Instagram',
                                'whatsapp' => 'WhatsApp',
                            ];
                            foreach ($socials as $key => $label):
                                $url = COption::GetOptionString('axiom.theme', $key, '');
                                if ($url): ?>
                                    <a href="<?= htmlspecialchars($url) ?>" class="ax-social__link" target="_blank" rel="noopener" aria-label="<?= $label ?>">
                                        <span class="ax-visually-hidden"><?= $label ?></span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                            <circle cx="12" cy="12" r="10"/>
                                        </svg>
                                    </a>
                                <?php endif;
                            endforeach;
                            ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="ax-footer__column">
                    <h4 class="ax-footer__title">Navigation</h4>
                    <ul class="ax-footer__list">
                        <li><a href="/" class="ax-footer__link">Home</a></li>
                        <li><a href="/about/" class="ax-footer__link">About</a></li>
                        <li><a href="/services/" class="ax-footer__link">Services</a></li>
                        <li><a href="/contacts/" class="ax-footer__link">Contacts</a></li>
                    </ul>
                </div>
                
                <div class="ax-footer__column">
                    <h4 class="ax-footer__title">Services</h4>
                    <ul class="ax-footer__list">
                        <li><a href="/catalog/" class="ax-footer__link">Catalog</a></li>
                        <li><a href="/news/" class="ax-footer__link">News</a></li>
                        <li><a href="/faq/" class="ax-footer__link">FAQ</a></li>
                        <li><a href="/support/" class="ax-footer__link">Support</a></li>
                    </ul>
                </div>
                
                <div class="ax-footer__column">
                    <h4 class="ax-footer__title">Contacts</h4>
                    <ul class="ax-footer__list">
                        <?php
                        $phone = COption::GetOptionString('axiom.theme', 'phone', '');
                        $email = COption::GetOptionString('axiom.theme', 'email', '');
                        $address = COption::GetOptionString('axiom.theme', 'address', '');
                        
                        if ($phone): ?>
                            <li>
                                <a href="tel:<?= preg_replace('/[^0-9+]/', '', $phone) ?>" class="ax-footer__link">
                                    <?= htmlspecialchars($phone) ?>
                                </a>
                            </li>
                        <?php endif;
                        
                        if ($email): ?>
                            <li>
                                <a href="mailto:<?= htmlspecialchars($email) ?>" class="ax-footer__link">
                                    <?= htmlspecialchars($email) ?>
                                </a>
                            </li>
                        <?php endif;
                        
                        if ($address): ?>
                            <li><?= htmlspecialchars($address) ?></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="ax-footer__bottom">
            <div class="ax-footer__bottom-inner">
                <p class="ax-footer__copyright">
                    &copy; <?= date('Y') ?> <?= htmlspecialchars(COption::GetOptionString('axiom.theme', 'copyright_text', '') ?: COption::GetOptionString('main', 'site_name', '')) ?>. All rights reserved.
                </p>
                
                <div class="ax-footer__legal">
                    <a href="/privacy/" class="ax-footer__link">Privacy Policy</a>
                    <a href="/terms/" class="ax-footer__link">Terms of Service</a>
                </div>
            </div>
        </div>
    </div>
</footer>
