<?php
namespace App\Core;

/**
 * Simple file-based cache
 */
class Cache
{
    private static $cacheDir;
    private static $defaultTTL = 3600;

    public static function init()
    {
        self::$cacheDir = __DIR__ . '/../../storage/cache/';
        if (!is_dir(self::$cacheDir)) {
            mkdir(self::$cacheDir, 0755, true);
        }
    }

    public static function get($key, $default = null)
    {
        self::init();
        $file = self::$cacheDir . md5($key) . '.cache';

        if (!file_exists($file)) {
            return $default;
        }

        $data = unserialize(file_get_contents($file));

        if ($data['expires'] < time()) {
            unlink($file);
            return $default;
        }

        return $data['value'];
    }

    public static function put($key, $value, $ttl = null)
    {
        self::init();
        $ttl = $ttl ?? self::$defaultTTL;
        $file = self::$cacheDir . md5($key) . '.cache';

        $data = [
            'expires' => time() + $ttl,
            'value' => $value
        ];

        file_put_contents($file, serialize($data));
    }

    public static function remember($key, $ttl, $callback)
    {
        $value = self::get($key);

        if ($value !== null) {
            return $value;
        }

        $value = $callback();
        self::put($key, $value, $ttl);

        return $value;
    }

    public static function forget($key)
    {
        self::init();
        $file = self::$cacheDir . md5($key) . '.cache';

        if (file_exists($file)) {
            unlink($file);
        }
    }

    public static function flush()
    {
        self::init();
        $files = glob(self::$cacheDir . '*.cache');
        foreach ($files as $file) {
            unlink($file);
        }
    }
}
