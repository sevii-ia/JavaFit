<?php
/* Author: Vsevolod Zyabkin */

const SUPPORTED_LANGS = ['es', 'en'];
const DEFAULT_LANG = 'es';

/**
 * Inicializa el idioma activo desde el parametro GET o la sesion.
 * Llamala una vez, al principio de connection.php.
 */
function init_lang(): void
{
    if (isset($_GET['lang']) && in_array($_GET['lang'], SUPPORTED_LANGS, true)) {
        $_SESSION['lang'] = $_GET['lang'];
    }
    if (empty($_SESSION['lang'])) {
        $cookieLang = $_COOKIE['lang'] ?? '';
        $_SESSION['lang'] = in_array($cookieLang, SUPPORTED_LANGS, true) ? $cookieLang : DEFAULT_LANG;
    }
}

/**
 * Traduce una clave y, opcionalmente, reemplaza tokens :placeholder.
 *
 * Uso:
 *   t('nav.home')
 *   t('footer.rights', ['year' => date('Y')])
 *
 * Si la clave falta en el idioma activo, se devuelve la propia clave,
 * para que las traducciones ausentes sean visibles durante el desarrollo.
 */
function t(string $key, array $replace = []): string
{
    static $translations = null;

    if ($translations === null) {
        $lang = $_SESSION['lang'] ?? DEFAULT_LANG;
        $file = __DIR__ . "/../lang/{$lang}.php";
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
        $text = str_replace(':' . $k, (string) $v, $text);
    }

    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Igual que t(), pero devuelve HTML sin escapar.
 * Usala solo con cadenas de confianza que incluyan etiquetas HTML
 * de forma intencionada (por ejemplo, el saludo del chat con <br>).
 */
function t_raw(string $key, array $replace = []): string
{
    static $translationsRaw = null;

    if ($translationsRaw === null) {
        $lang = $_SESSION['lang'] ?? DEFAULT_LANG;
        $file = __DIR__ . "/../lang/{$lang}.php";
        $fallback = __DIR__ . '/../lang/' . DEFAULT_LANG . '.php';

        $translationsRaw = file_exists($file)
            ? require $file
            : (file_exists($fallback) ? require $fallback : []);
    }

    $text = $translationsRaw[$key] ?? $key;

    foreach ($replace as $k => $v) {
        $text = str_replace(':' . $k, (string) $v, $text);
    }

    return $text;
}

/**
 * Devuelve el codigo del idioma actual (por ejemplo, 'es', 'en').
 */
function current_lang(): string
{
    return $_SESSION['lang'] ?? DEFAULT_LANG;
}
