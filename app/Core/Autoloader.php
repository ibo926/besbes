<?php
/**
 * Simple PSR-4 style autoloader
 */
class Autoloader
{
    private static $namespaces = [];

    public static function register()
    {
        spl_autoload_register([self::class, 'load']);
    }

    public static function addNamespace($prefix, $baseDir)
    {
        $prefix = trim($prefix, '\\') . '\\';
        $baseDir = rtrim($baseDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        self::$namespaces[$prefix] = $baseDir;
    }

    public static function load($class)
    {
        foreach (self::$namespaces as $prefix => $baseDir) {
            $len = strlen($prefix);
            if (strncmp($prefix, $class, $len) !== 0) {
                continue;
            }
            $relativeClass = substr($class, $len);
            $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';
            if (file_exists($file)) {
                require $file;
                return true;
            }
        }
        return false;
    }
}
