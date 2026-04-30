<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Exception;

class WeatherService
{
    protected string $apiKey;
    protected string $baseUrl = 'https://api.openweathermap.org/data/2.5/weather';

    public function __construct()
    {
        $this->apiKey = config('services.openweather.key', env('OPENWEATHER_API_KEY'));
    }

    /**
     * Get weather by coordinates
     */
    public function getWeather(float $lat, float $lon): array
    {
        $cacheKey = "weather_{$lat}_{$lon}";

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($lat, $lon) {
            try {
                $response = Http::timeout(3)
                    ->retry(2, 100)
                    ->get($this->baseUrl, [
                        'lat' => $lat,
                        'lon' => $lon,
                        'appid' => $this->apiKey,
                        'units' => 'metric'
                    ]);

                if ($response->failed()) {
                    Log::error("Weather API Error (Coords): " . $response->body(), [
                        'lat' => $lat, 'lon' => $lon
                    ]);
                    throw new Exception("Weather service temporarily unavailable.");
                }

                $data = $response->json();
                $city = $data['name'] ?? 'Unknown';

                // Specific override requested by user
                if (strtolower($city) === 'nougām' || strtolower($city) === 'nougam') {
                    $city = 'Kathmandu';
                }

                return [
                    'temp' => $data['main']['temp'] ?? null,
                    'condition' => $data['weather'][0]['main'] ?? 'Clear',
                    'humidity' => $data['main']['humidity'] ?? null,
                    'city' => $city,
                    'success' => true
                ];
            } catch (Exception $e) {
                Log::warning("Weather API Fallback triggered (Coords): " . $e->getMessage());
                return [
                    'success' => false,
                    'error' => $e->getMessage(),
                    'temp' => 20, // Reasonable fallback
                    'condition' => 'Clear',
                    'city' => 'Kathmandu'
                ];
            }
        });
    }

    /**
     * Get weather by city name (fallback)
     */
    public function getWeatherByCity(string $city): array
    {
        $cacheKey = "weather_city_" . strtolower($city);

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($city) {
            try {
                $response = Http::timeout(3)
                    ->retry(2, 100)
                    ->get($this->baseUrl, [
                        'q' => $city,
                        'appid' => $this->apiKey,
                        'units' => 'metric'
                    ]);

                if ($response->failed()) {
                    Log::error("Weather API Error (City): " . $response->body(), ['city' => $city]);
                    throw new Exception("Weather API failed for city: $city");
                }

                $data = $response->json();
                $city = $data['name'] ?? $city;

                // Specific override requested by user
                if (strtolower($city) === 'nougām' || strtolower($city) === 'nougam') {
                    $city = 'Kathmandu';
                }

                return [
                    'temp' => $data['main']['temp'] ?? null,
                    'condition' => $data['weather'][0]['main'] ?? 'Clear',
                    'humidity' => $data['main']['humidity'] ?? null,
                    'city' => $city,
                    'success' => true
                ];
            } catch (Exception $e) {
                Log::warning("Weather API Fallback triggered (City): " . $e->getMessage());
                return [
                    'success' => false,
                    'error' => $e->getMessage(),
                    'temp' => 20,
                    'condition' => 'Clear',
                    'city' => $city
                ];
            }
        });
    }
}
