<?php

/**
 * Env
 *
 * Lightweight zero-dependency .env loader compatible with PHP 7.3 - 8.5+.
 * Searches for .env in the project root first, then falls back to the parent
 * directory (allowing production servers to keep .env outside webroot).
 */
class Env {

    private static $loaded = false;
    private static $vars = [];

    /**
     * Load key=value pairs from .env once.
     *
     * @return void
     */
    public static function load() {
        if (self::$loaded) {
            return;
        }
        self::$loaded = true;

        $candidates = [
            dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env',
            dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env',
        ];

        $envPath = null;
        foreach ($candidates as $path) {
            if (is_file($path) && is_readable($path)) {
                $envPath = $path;
                break;
            }
        }

        if ($envPath === null) {
            return;
        }

        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || $trimmed[0] === '#') {
                continue;
            }

            $eqPos = strpos($trimmed, '=');
            if ($eqPos === false) {
                continue;
            }

            $key = trim(substr($trimmed, 0, $eqPos));
            if ($key === '') {
                continue;
            }

            $rawValue = trim(substr($trimmed, $eqPos + 1));
            $valLen = strlen($rawValue);

            if ($valLen >= 2 && $rawValue[0] === "'" && $rawValue[$valLen - 1] === "'") {
                // Single-quoted: preserve literal content including #, $, &, ^
                $value = substr($rawValue, 1, -1);
            } elseif ($valLen >= 2 && $rawValue[0] === '"' && $rawValue[$valLen - 1] === '"') {
                // Double-quoted: preserve literal content and unescape \" and \\
                $value = str_replace(['\\"', '\\\\'], ['"', '\\'], substr($rawValue, 1, -1));
            } else {
                $value = $rawValue;
            }

            self::$vars[$key] = $value;
        }
    }

    /**
     * Retrieve an environment variable by key.
     * Checks real environment variables first, then .env file, then $default.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get($key, $default = '') {
        self::load();

        $val = getenv($key);
        if ($val !== false) {
            return $val;
        }
        if (array_key_exists($key, $_ENV)) {
            return $_ENV[$key];
        }
        if (array_key_exists($key, self::$vars)) {
            return self::$vars[$key];
        }

        return $default;
    }

    /**
     * Retrieve a boolean environment variable by key.
     * Treats "1", "true", "yes", "on" (case-insensitive) as true.
     *
     * @param string $key
     * @param bool $default
     * @return bool
     */
    public static function getBool($key, $default = false) {
        $raw = self::get($key, null);
        if ($raw === null || $raw === '') {
            return (bool)$default;
        }
        $normalized = strtolower(trim((string)$raw));
        if (in_array($normalized, ['1', 'true', 'yes', 'on'], true)) {
            return true;
        }
        if (in_array($normalized, ['0', 'false', 'no', 'off'], true)) {
            return false;
        }
        return (bool)$default;
    }
}
