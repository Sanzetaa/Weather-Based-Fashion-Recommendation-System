<?php

namespace App\Http\Controllers;

use App\Services\WeatherService;
use App\Services\RecommendationService;
use App\Models\Product;
use Illuminate\Http\Request;
use Exception;

class HomeController extends Controller
{
    private WeatherService $weatherService;
    private RecommendationService $recommendationService;

    public function __construct(WeatherService $weatherService, RecommendationService $recommendationService)
    {
        $this->weatherService = $weatherService;
        $this->recommendationService = $recommendationService;
    }

    /**
     * Homepage shows weather-based recommendations
     */
    public function index(Request $request)
    {
        $weatherData = null;
        $lat = $request->query('lat');
        $lon = $request->query('lon');
        $city = $request->query('city');
        
        if ($request->has('city') && trim($city) === '') {
            return redirect()->route('home')->with('error', 'Please enter a city name to find weather recommendations.');
        }

        // Check session if location is not in URL
        if (!$lat || !$lon) {
            $lat = session('lat');
            $lon = session('lon');
        }

        if ($city) {
            $weatherData = $this->weatherService->getWeatherByCity($city);
        } elseif ($lat && $lon) {
            $weatherData = $this->weatherService->getWeather($lat, $lon);
        } else {
            // No location provided: Fallback or redirect to ask city
            $weatherData = ['success' => false, 'error' => 'No location info'];
        }

        // Get detected climate tags
        $detectedTags = $this->recommendationService->getDetectedTags($weatherData ?? []);

        // Get recommended products based on weather
        $recommendedProducts = $this->recommendationService->getRecommendations($weatherData ?? []);

        // Featured products as well (optional, for sections below)
        $featuredProducts = Product::active()->featured()->take(8)->get();

        // Search and Filter implementation
        $search = $request->query('search');
        $gender = $request->query('gender');
        $climate = $request->query('climate');
        
        // Only trigger search logic if the user submitted the form
        $isSearching = $request->has('search') || $request->has('gender') || $request->has('climate');
        $searchResults = collect();
        
        if ($isSearching) {
            $query = Product::with(['category', 'climateTags'])->active();
            
            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('description', 'LIKE', "%{$search}%")
                      ->orWhereHas('category', function($q2) use ($search) {
                          $q2->where('name', 'LIKE', "%{$search}%");
                      });
                });
            }
            
            if (!empty($gender)) {
                $query->where('gender', $gender);
            }
            
            if (!empty($climate)) {
                $query->whereHas('climateTags', function($q) use ($climate) {
                    $q->where('name', $climate);
                });
            }
            
            $searchResults = $query->get();
        }

        $allClimateTags = \App\Models\ClimateTag::all();

        return view('home', [
            'weather' => $weatherData,
            'detectedTags' => $detectedTags,
            'recommended' => $recommendedProducts,
            'featured' => $featuredProducts,
            'isSearching' => $isSearching,
            'searchResults' => $searchResults,
            'allClimateTags' => $allClimateTags,
        ]);
    }
}
