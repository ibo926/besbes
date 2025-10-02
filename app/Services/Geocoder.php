<?php
namespace App\Services;

use App\Core\Cache;

/**
 * Geocoding service using Nominatim (OpenStreetMap)
 */
class Geocoder
{
    private $baseUrl = 'https://nominatim.openstreetmap.org';
    private $userAgent = 'LoteIron/1.0';
    private $throttle = 1; // seconds between requests

    private static $lastRequest = 0;

    public function geocode($address)
    {
        // Check cache first
        $cacheKey = 'geocode_' . md5($address);
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return $cached;
        }

        // Throttle requests
        $this->throttle();

        $url = $this->baseUrl . '/search?' . http_build_query([
            'q' => $address,
            'format' => 'json',
            'limit' => 1,
            'addressdetails' => 1
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, $this->userAgent);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            error_log("Geocoding failed: HTTP $httpCode");
            return null;
        }

        $data = json_decode($response, true);
        if (empty($data)) {
            return null;
        }

        $result = [
            'lat' => $data[0]['lat'] ?? null,
            'lng' => $data[0]['lon'] ?? null,
            'display_name' => $data[0]['display_name'] ?? null
        ];

        // Cache for 30 days
        Cache::put($cacheKey, $result, 2592000);

        return $result;
    }

    public function reverseGeocode($lat, $lng)
    {
        // Check cache first
        $cacheKey = 'reverse_geocode_' . md5($lat . ',' . $lng);
        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return $cached;
        }

        // Throttle requests
        $this->throttle();

        $url = $this->baseUrl . '/reverse?' . http_build_query([
            'lat' => $lat,
            'lon' => $lng,
            'format' => 'json',
            'addressdetails' => 1
        ]);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, $this->userAgent);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            return null;
        }

        $data = json_decode($response, true);
        $result = [
            'address' => $data['display_name'] ?? null,
            'city' => $data['address']['city'] ?? $data['address']['town'] ?? null,
            'country' => $data['address']['country'] ?? null
        ];

        // Cache for 30 days
        Cache::put($cacheKey, $result, 2592000);

        return $result;
    }

    private function throttle()
    {
        $now = microtime(true);
        $elapsed = $now - self::$lastRequest;

        if ($elapsed < $this->throttle) {
            usleep((int)(($this->throttle - $elapsed) * 1000000));
        }

        self::$lastRequest = microtime(true);
    }
}
