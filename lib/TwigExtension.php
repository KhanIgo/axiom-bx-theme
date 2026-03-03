<?php
/**
 * Axiom Theme - Twig Extension
 * Custom Twig filters, functions, and tests
 */

namespace Axiom\Theme;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;
use Twig\TwigTest;

class TwigExtension extends AbstractExtension
{
    /**
     * Get extension name
     *
     * @return string
     */
    public function getName()
    {
        return 'axiom_theme_extension';
    }

    /**
     * Get custom filters
     *
     * @return array
     */
    public function getFilters()
    {
        return [
            // Date formatting
            new TwigFilter('bx_date', [$this, 'formatDate']),
            new TwigFilter('date_format', [$this, 'dateFormat']),
            new TwigFilter('time_ago', [$this, 'timeAgo']),

            // Currency
            new TwigFilter('bx_currency', [$this, 'formatCurrency']),
            new TwigFilter('price', [$this, 'formatPrice']),

            // Text
            new TwigFilter('truncate', [$this, 'truncate']),
            new TwigFilter('excerpt', [$this, 'excerpt']),
            new TwigFilter('strip_tags', [$this, 'stripTags']),
            new TwigFilter('strip_html', [$this, 'stripHtml']),

            // Images
            new TwigFilter('bx_resize', [$this, 'resizeImage']),
            new TwigFilter('bx_thumbnail', [$this, 'createThumbnail']),

            // URLs
            new TwigFilter('local_url', [$this, 'localUrl']),
            new TwigFilter('slugify', [$this, 'slugify']),

            // Arrays
            new TwigFilter('pluck', [$this, 'pluck']),
            new TwigFilter('implode', [$this, 'implode']),

            // Bitrix specific
            new TwigFilter('bxhtmlspecialchars', 'htmlspecialchars'),
            new TwigFilter('nl2br', 'nl2br'),
        ];
    }

    /**
     * Get custom functions
     *
     * @return array
     */
    public function getFunctions()
    {
        return [
            // Bitrix components
            new TwigFunction('bitrix_component', [$this, 'includeComponent'], ['is_safe' => ['html']]),
            new TwigFunction('include_component', [$this, 'includeComponent'], ['is_safe' => ['html']]),

            // File includes
            new TwigFunction('bx_include', [$this, 'includeFile'], ['is_safe' => ['html']]),
            new TwigFunction('include_file', [$this, 'includeFile'], ['is_safe' => ['html']]),

            // Bitrix API
            new TwigFunction('bx_option', [$this, 'getOption']),
            new TwigFunction('get_option', [$this, 'getOption']),
            new TwigFunction('bx_file', [$this, 'getFile']),
            new TwigFunction('get_file', [$this, 'getFile']),

            // Application
            new TwigFunction('bx_app', [$this, 'getApplication']),
            new TwigFunction('application', [$this, 'getApplication']),

            // URL helpers
            new TwigFunction('site_url', [$this, 'siteUrl']),
            new TwigFunction('template_path', [$this, 'templatePath']),
            new TwigFunction('asset_path', [$this, 'assetPath']),

            // Misc
            new TwigFunction('current_year', [$this, 'currentYear']),
            new TwigFunction('is_main_page', [$this, 'isMainPage']),
        ];
    }

    /**
     * Get custom tests
     *
     * @return array
     */
    public function getTests()
    {
        return [
            new TwigTest('bitrix_component', [$this, 'isComponent']),
            new TwigTest('active_page', [$this, 'isActivePage']),
        ];
    }

    // ================================
    // Filter Methods
    // ================================

    /**
     * Format date
     *
     * @param string|int $date
     * @param string $format
     * @return string
     */
    public function formatDate($date, $format = 'd.m.Y')
    {
        if (empty($date)) {
            return '';
        }

        if (is_numeric($date)) {
            return date($format, $date);
        }

        return date($format, strtotime($date));
    }

    /**
     * Format date with Bitrix format
     *
     * @param string|int $date
     * @param string $format
     * @return string
     */
    public function dateFormat($date, $format = 'SHORT')
    {
        if (empty($date)) {
            return '';
        }

        return FormatDate($format, MakeTimeStamp($date));
    }

    /**
     * Time ago format
     *
     * @param string|int $date
     * @return string
     */
    public function timeAgo($date)
    {
        $timestamp = is_numeric($date) ? $date : strtotime($date);
        $diff = time() - $timestamp;

        if ($diff < 60) {
            return 'just now';
        } elseif ($diff < 3600) {
            $mins = floor($diff / 60);
            return $mins . ' minute' . ($mins > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 604800) {
            $days = floor($diff / 86400);
            return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
        } else {
            return $this->formatDate($date, 'd.m.Y');
        }
    }

    /**
     * Format currency
     *
     * @param float $amount
     * @param string $currency
     * @return string
     */
    public function formatCurrency($amount, $currency = 'RUB')
    {
        return number_format((float) $amount, 2, '.', ' ') . ' ' . $currency;
    }

    /**
     * Format price with currency
     *
     * @param float $price
     * @param string $currency
     * @return string
     */
    public function formatPrice($price, $currency = 'RUB')
    {
        global $APPLICATION;

        return CurrencyFormat($price, $currency);
    }

    /**
     * Truncate text
     *
     * @param string $text
     * @param int $length
     * @param string $suffix
     * @return string
     */
    public function truncate($text, $length = 100, $suffix = '...')
    {
        if (mb_strlen($text) <= $length) {
            return $text;
        }

        return mb_substr($text, 0, $length) . $suffix;
    }

    /**
     * Create excerpt (strip tags and truncate)
     *
     * @param string $text
     * @param int $length
     * @return string
     */
    public function excerpt($text, $length = 150)
    {
        $text = strip_tags($text);
        $text = preg_replace('/\s+/', ' ', $text);

        return $this->truncate(trim($text), $length);
    }

    /**
     * Strip HTML tags
     *
     * @param string $text
     * @param string $allowableTags
     * @return string
     */
    public function stripTags($text, $allowableTags = '')
    {
        return strip_tags($text, $allowableTags);
    }

    /**
     * Strip HTML and decode entities
     *
     * @param string $text
     * @return string
     */
    public function stripHtml($text)
    {
        return html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Resize image
     *
     * @param string|int $imagePath
     * @param int $width
     * @param int $height
     * @return array
     */
    public function resizeImage($imagePath, $width, $height)
    {
        if (empty($imagePath)) {
            return ['src' => ''];
        }

        $file = CFile::GetPath($imagePath);
        if (!$file) {
            return ['src' => (string) $imagePath];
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

    /**
     * Create thumbnail
     *
     * @param string|int $imageId
     * @param int $width
     * @param int $height
     * @return string
     */
    public function createThumbnail($imageId, $width = 300, $height = 200)
    {
        $resized = $this->resizeImage($imageId, $width, $height);
        return $resized['src'] ?? '';
    }

    /**
     * Convert to local URL
     *
     * @param string $url
     * @return string
     */
    public function localUrl($url)
    {
        return str_replace(SITE_URL, '', $url);
    }

    /**
     * Slugify string
     *
     * @param string $text
     * @return string
     */
    public function slugify($text)
    {
        $text = mb_strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9-]/u', '-', $text);
        $text = preg_replace('/-+/', '-', $text);
        return trim($text, '-');
    }

    /**
     * Pluck values from array
     *
     * @param array $array
     * @param string $key
     * @return array
     */
    public function pluck($array, $key)
    {
        return array_column($array, $key);
    }

    /**
     * Implode array
     *
     * @param array $array
     * @param string $glue
     * @return string
     */
    public function implode($array, $glue = ', ')
    {
        return implode($glue, (array) $array);
    }

    // ================================
    // Function Methods
    // ================================

    /**
     * Include Bitrix component
     *
     * @param string $componentName
     * @param string $template
     * @param array $arParams
     * @return string
     */
    public function includeComponent($componentName, $template = '', $arParams = [])
    {
        global $APPLICATION;

        ob_start();
        $APPLICATION->IncludeComponent(
            $componentName,
            $template,
            $arParams
        );
        return ob_get_clean();
    }

    /**
     * Include file
     *
     * @param string $file
     * @param array $data
     * @return string
     */
    public function includeFile($file, $data = [])
    {
        if (!file_exists($file)) {
            return '';
        }

        extract($data);
        ob_start();
        include $file;
        return ob_get_clean();
    }

    /**
     * Get option
     *
     * @param string $module
     * @param string $name
     * @param mixed $default
     * @return mixed
     */
    public function getOption($module, $name, $default = null)
    {
        return COption::GetOptionString($module, $name, $default);
    }

    /**
     * Get file
     *
     * @param int $fileId
     * @return string
     */
    public function getFile($fileId)
    {
        return CFile::GetPath($fileId);
    }

    /**
     * Get application object
     *
     * @return \CMain
     */
    public function getApplication()
    {
        global $APPLICATION;
        return $APPLICATION;
    }

    /**
     * Get site URL
     *
     * @param string $path
     * @return string
     */
    public function siteUrl($path = '')
    {
        return SITE_URL . ltrim($path, '/');
    }

    /**
     * Get template path
     *
     * @param string $path
     * @return string
     */
    public function templatePath($path = '')
    {
        return SITE_TEMPLATE_PATH . '/' . ltrim($path, '/');
    }

    /**
     * Get asset path
     *
     * @param string $path
     * @return string
     */
    public function assetPath($path = '')
    {
        return SITE_TEMPLATE_PATH . '/assets/' . ltrim($path, '/');
    }

    /**
     * Get current year
     *
     * @return int
     */
    public function currentYear()
    {
        return date('Y');
    }

    /**
     * Check if main page
     *
     * @return bool
     */
    public function isMainPage()
    {
        global $APPLICATION;
        return $APPLICATION->GetCurPage() === '/';
    }

    // ================================
    // Test Methods
    // ================================

    /**
     * Check if component
     *
     * @param mixed $value
     * @return bool
     */
    public function isComponent($value)
    {
        return is_array($value) && isset($value['~NAME']);
    }

    /**
     * Check if active page
     *
     * @param string $url
     * @return bool
     */
    public function isActivePage($url)
    {
        global $APPLICATION;
        $current = $APPLICATION->GetCurPage();
        return rtrim($current, '/') === rtrim($url, '/');
    }
}
