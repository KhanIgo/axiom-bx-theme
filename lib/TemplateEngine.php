<?php
/**
 * Axiom Theme - Template Engine
 * Handles switching between Twig and PHP templates
 */

namespace Axiom\Theme;

class TemplateEngine
{
    /**
     * Template modes
     */
    const MODE_TWIG = 'twig';
    const MODE_PHP = 'php';
    const MODE_AUTO = 'auto';

    /**
     * Default mode
     */
    private static $defaultMode = self::MODE_AUTO;

    /**
     * Component-specific modes
     */
    private static $componentModes = [];

    /**
     * Twig instance
     */
    private static $twig = null;

    /**
     * Twig configuration
     */
    private static $twigConfig = [];

    /**
     * Set default template mode
     *
     * @param string $mode
     */
    public static function setDefaultMode($mode)
    {
        self::$defaultMode = $mode;
    }

    /**
     * Get default template mode
     *
     * @return string
     */
    public static function getDefaultMode()
    {
        return self::$defaultMode;
    }

    /**
     * Set component-specific mode
     *
     * @param string $component
     * @param string $mode
     */
    public static function setComponentMode($component, $mode)
    {
        self::$componentModes[$component] = $mode;
    }

    /**
     * Get template mode for component
     *
     * @param string $component
     * @param string $componentTemplatePath
     * @return string
     */
    public static function getTemplateMode($component, $componentTemplatePath = '')
    {
        // Check component-specific mode
        if (isset(self::$componentModes[$component])) {
            return self::$componentModes[$component];
        }

        // Check .settings.php for component
        $settingsPath = rtrim($componentTemplatePath, '/') . '/.settings.php';
        if (file_exists($settingsPath)) {
            $settings = include $settingsPath;
            if (isset($settings['templateEngine'])) {
                return $settings['templateEngine'];
            }
        }

        // Use default mode
        return self::$defaultMode;
    }

    /**
     * Get template path based on mode
     *
     * @param string $componentTemplatePath
     * @param string $templateName
     * @param string $mode
     * @return string|false
     */
    public static function getTemplatePath($componentTemplatePath, $templateName, $mode)
    {
        $componentTemplatePath = rtrim($componentTemplatePath, '/');

        if ($mode === self::MODE_TWIG) {
            // Check for .twig directory
            $twigPath = $componentTemplatePath . '/.twig/' . $templateName . '.twig';
            if (file_exists($twigPath)) {
                return $twigPath;
            }

            // Fallback to .php if .twig not found in auto mode
            if (self::$defaultMode === self::MODE_AUTO) {
                $phpPath = $componentTemplatePath . '/.php/' . $templateName . '.php';
                if (file_exists($phpPath)) {
                    return $phpPath;
                }
            }
        }

        // PHP mode or fallback
        $phpPath = $componentTemplatePath . '/.php/' . $templateName . '.php';
        if (file_exists($phpPath)) {
            return $phpPath;
        }

        // Standard Bitrix path
        $standardPath = $componentTemplatePath . '/' . $templateName . '.php';
        if (file_exists($standardPath)) {
            return $standardPath;
        }

        return false;
    }

    /**
     * Initialize Twig
     *
     * @return \Twig\Environment
     */
    public static function getTwig()
    {
        if (self::$twig === null) {
            self::initTwig();
        }

        return self::$twig;
    }

    /**
     * Initialize Twig environment
     */
    private static function initTwig()
    {
        // Load configuration
        $configPath = __DIR__ . '/../../twig.config.php';
        if (file_exists($configPath)) {
            self::$twigConfig = include $configPath;
        }

        $twigConfig = self::$twigConfig['twig'] ?? [];

        // Template paths
        $templatePaths = $twigConfig['paths'] ?? [
            __DIR__ . '/../../twig/',
            __DIR__ . '/../../components/',
        ];

        // Loader
        $loader = new \Twig\Loader\FilesystemLoader($templatePaths);

        // Environment settings
        $env = [
            'cache' => $twigConfig['cache'] ?? false,
            'debug' => $twigConfig['debug'] ?? false,
            'auto_reload' => $twigConfig['auto_reload'] ?? true,
            'strict_variables' => $twigConfig['strict_variables'] ?? false,
            'charset' => $twigConfig['charset'] ?? 'UTF-8',
        ];

        // Create Twig instance
        self::$twig = new \Twig\Environment($loader, $env);

        // Add extensions
        self::$twig->addExtension(new TwigExtension());

        // Add globals
        self::addGlobals();
    }

    /**
     * Add global Twig variables
     */
    private static function addGlobals()
    {
        $globals = self::$twigConfig['globals'] ?? [];

        // Site information
        $globals['siteName'] = COption::GetOptionString('main', 'site_name', '');
        $globals['siteDescription'] = COption::GetOptionString('main', 'site_description', '');
        $globals['siteUrl'] = COption::GetOptionString('main', 'site_url', '/');
        $globals['lang'] = LANGUAGE_ID;
        $globals['currentPage'] = $GLOBALS['APPLICATION']->GetCurPage();

        // Theme settings
        $globals['themeSettings'] = self::getThemeSettings();

        // Add to Twig
        foreach ($globals as $key => $value) {
            self::$twig->addGlobal($key, $value);
        }
    }

    /**
     * Get theme settings from parameters
     *
     * @return array
     */
    private static function getThemeSettings()
    {
        $settings = [];

        // Get from site options or database
        $settings['logo'] = COption::GetOptionString('axiom.theme', 'logo', '');
        $settings['primaryColor'] = COption::GetOptionString('axiom.theme', 'primary_color', '#3b82f6');
        $settings['phone'] = COption::GetOptionString('axiom.theme', 'phone', '');
        $settings['email'] = COption::GetOptionString('axiom.theme', 'email', '');

        return $settings;
    }

    /**
     * Render Twig template
     *
     * @param string $template
     * @param array $data
     * @return string
     */
    public static function render($template, $data = [])
    {
        $twig = self::getTwig();

        try {
            return $twig->render($template, $data);
        } catch (\Exception $e) {
            if ($twig->isDebug()) {
                throw $e;
            }
            error_log('Twig rendering error: ' . $e->getMessage());
            return '';
        }
    }

    /**
     * Include Bitrix component from Twig
     *
     * @param string $componentName
     * @param string $template
     * @param array $arParams
     * @return string
     */
    public static function includeComponent($componentName, $template = '', $arParams = [])
    {
        ob_start();
        $GLOBALS['APPLICATION']->IncludeComponent(
            $componentName,
            $template,
            $arParams
        );
        return ob_get_clean();
    }

    /**
     * Include file from Twig
     *
     * @param string $file
     * @param array $data
     * @return string
     */
    public static function includeFile($file, $data = [])
    {
        extract($data);
        ob_start();
        include $file;
        return ob_get_clean();
    }

    /**
     * Format date
     *
     * @param string|int $date
     * @param string $format
     * @return string
     */
    public static function formatDate($date, $format = 'd.m.Y')
    {
        if (is_numeric($date)) {
            return date($format, $date);
        }
        return date($format, strtotime($date));
    }

    /**
     * Format currency
     *
     * @param float $amount
     * @param string $currency
     * @return string
     */
    public static function formatCurrency($amount, $currency = 'RUB')
    {
        return number_format($amount, 2, '.', ' ') . ' ' . $currency;
    }

    /**
     * Resize image
     *
     * @param string $imagePath
     * @param int $width
     * @param int $height
     * @return array
     */
    public static function resizeImage($imagePath, $width, $height)
    {
        $file = CFile::GetPath($imagePath);
        if (!$file) {
            return ['src' => $imagePath];
        }

        $arFile = CFile::GetFile($imagePath);
        if (!$arFile) {
            return ['src' => $file];
        }

        $resized = CFile::ResizeImageGet(
            $arFile,
            ['width' => $width, 'height' => $height],
            BX_RESIZE_IMAGE_EXACT
        );

        return $resized ?: ['src' => $file];
    }
}
