<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\RecommendationService;
use ReflectionClass;

class RecommendationServiceTest extends TestCase
{
    /**
     * Test the Private mapping method of RecommendationService
     */
    public function test_mapping_weather_to_climate_tags()
    {
        $service = new RecommendationService();
        $reflection = new ReflectionClass(RecommendationService::class);
        $method = $reflection->getMethod('mapWeatherToTags');
        $method->setAccessible(true);

        // 1. Hot Case
        $hotWeather = ['temp' => 35, 'condition' => 'Clear', 'humidity' => 50];
        $tags = $method->invoke($service, $hotWeather);
        $this->assertContains('hot', $tags);

        // 2. Cold Case
        $coldWeather = ['temp' => 5, 'condition' => 'Clouds', 'humidity' => 40];
        $tags = $method->invoke($service, $coldWeather);
        $this->assertContains('cold', $tags);

        // 3. Rainy Case
        $rainyWeather = ['temp' => 18, 'condition' => 'Rain', 'humidity' => 85];
        $tags = $method->invoke($service, $rainyWeather);
        $this->assertContains('rainy', $tags);
        $this->assertContains('humid', $tags); // > 70 humidity

        // 4. Humid Case (without rain)
        $humidWeather = ['temp' => 25, 'condition' => 'Clear', 'humidity' => 80];
        $tags = $method->invoke($service, $humidWeather);
        $this->assertContains('humid', $tags);
        $this->assertNotContains('hot', $tags);
    }
}
