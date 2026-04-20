<?php
/* Author: Vsevolod Zyabkin */

const SUPPORTED_LANGS = ['es', 'en'];
const DEFAULT_LANG    = 'es';

/**
 * Initialise the active language from GET param or session.
 * Call once, early in connection.php.
 */
function init_lang(): void {
    if (isset($_GET['lang']) && in_array($_GET['lang'], SUPPORTED_LANGS, true)) {
        $_SESSION['lang'] = $_GET['lang'];
    }
    if (empty($_SESSION['lang'])) {
        $cookieLang = $_COOKIE['lang'] ?? '';
        $_SESSION['lang'] = in_array($cookieLang, SUPPORTED_LANGS, true) ? $cookieLang : DEFAULT_LANG;
    }
}

/**
 * Translate a key, optionally replacing :placeholder tokens.
 *
 * Usage:
 *   t('nav.home')
 *   t('footer.rights', ['year' => date('Y')])
 *
 * If the key is missing in the active language the key itself is returned,
 * so missing translations are always visible during development.
 */
function t(string $key, array $replace = []): string {
    static $translations = null;

    if ($translations === null) {
        $lang     = $_SESSION['lang'] ?? DEFAULT_LANG;
        $file     = __DIR__ . "/../lang/{$lang}.php";
        $fallback = __DIR__ . '/../lang/' . DEFAULT_LANG . '.php';

        if (file_exists($file)) {
            $translations = require $file;
        } elseif (file_exists($fallback)) {
            $translations = require $fallback;
        } else {
            $translations = [];
        }
    }

    $text = $translations[$key] ?? $key;

    foreach ($replace as $k => $v) {
        $text = str_replace(':' . $k, (string)$v, $text);
    }

    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Same as t() but returns raw (unescaped) HTML — use only for trusted strings
 * that intentionally contain HTML tags (e.g. chat greeting with <br>).
 */
function t_raw(string $key, array $replace = []): string {
    static $translationsRaw = null;

    if ($translationsRaw === null) {
        $lang     = $_SESSION['lang'] ?? DEFAULT_LANG;
        $file     = __DIR__ . "/../lang/{$lang}.php";
        $fallback = __DIR__ . '/../lang/' . DEFAULT_LANG . '.php';

        $translationsRaw = file_exists($file)
            ? require $file
            : (file_exists($fallback) ? require $fallback : []);
    }

    $text = $translationsRaw[$key] ?? $key;

    foreach ($replace as $k => $v) {
        $text = str_replace(':' . $k, (string)$v, $text);
    }

    return $text;
}

/**
 * Return the current language code (e.g. 'es', 'en').
 */
function current_lang(): string {
    return $_SESSION['lang'] ?? DEFAULT_LANG;
}
