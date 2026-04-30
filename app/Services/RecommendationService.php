<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ClimateTag;
use Illuminate\Support\Collection;

class RecommendationService
{
    /**
     * Get products based on weather data
     */
    public function getRecommendations(array $weatherData): Collection
    {
        if (empty($weatherData) || (isset($weatherData['success']) && !$weatherData['success'])) {
            // Fallback: Return trending or featured products if weather data is unavailable
            return Product::active()->trending()->take(8)->get();
        }

        $tagSlugs = $this->getDetectedTags($weatherData);

        if (empty($tagSlugs)) {
            return Product::active()->featured()->take(8)->get();
        }

        // Fetch products matching the climate tags
        return Product::active()
            ->whereHas('climateTags', function ($query) use ($tagSlugs) {
                $query->whereIn('slug', $tagSlugs);
            })
            ->with(['category', 'climateTags'])
            ->take(8)
            ->get();
    }

    /**
     * Map OpenWeatherMap data to climate tags
     * 
     * Requirement:
     * - temp > 30 → hot
     * - temp < 10 → cold
     * - condition contains "rain" or "drizzle" → rainy
     * - humidity > 70 → humid
     */
    public function getDetectedTags(array $weatherData): array
    {
        $tags = [];

        if (isset($weatherData['temp'])) {
            if ($weatherData['temp'] > 30) {
                $tags[] = 'hot';
            } elseif ($weatherData['temp'] < 10) {
                $tags[] = 'cold';
            } else {
                // Moderate weather (10 - 30)
                $tags[] = 'moderate';
            }
        }

        if (isset($weatherData['condition'])) {
            $condition = strtolower($weatherData['condition']);
            if (str_contains($condition, 'rain') || str_contains($condition, 'drizzle') || str_contains($condition, 'thunderstorm')) {
                $tags[] = 'rainy';
            }
        }

        if (isset($weatherData['humidity']) && $weatherData['humidity'] > 70) {
            $tags[] = 'humid';
        }

        return $tags;
    }

    /**
     * Get similar products using cosine similarity based on keywords/tags
     */
    public function getSimilarProducts(Product $product, int $limit = 4): Collection
    {
        $productFeatures = $this->getProductFeatures($product);
        $totalTagsA = count($productFeatures);

        $otherProducts = Product::active()
            ->where('id', '!=', $product->id)
            ->with(['category', 'climateTags'])
            ->get();

        if ($totalTagsA === 0) {
            // Fallback: Return products from the same category
            return Product::active()
                ->where('id', '!=', $product->id)
                ->where('category_id', $product->category_id)
                ->take($limit)
                ->get();
        }

        $similarities = [];

        foreach ($otherProducts as $other) {
            $otherFeatures = $this->getProductFeatures($other);
            $totalTagsB = count($otherFeatures);

            if ($totalTagsB === 0) {
                $score = 0;
            } else {
                $intersectionCount = count(array_intersect($productFeatures, $otherFeatures));
                $score = $intersectionCount / sqrt($totalTagsA * $totalTagsB);
            }

            // Optional: debug log
            // \Log::debug("Similarity between {$product->name} and {$other->name}: {$score}");

            $other->similarity_score = $score;
            $similarities[] = $other;
        }

        // Sort products by highest score
        usort($similarities, function ($a, $b) {
            return $b->similarity_score <=> $a->similarity_score;
        });

        // Filter products with a positive score
        $topProducts = array_filter($similarities, function ($p) {
            return $p->similarity_score > 0;
        });

        // Fallback to category match if no similarities found
        if (empty($topProducts)) {
            return Product::active()
                ->where('id', '!=', $product->id)
                ->where('category_id', $product->category_id)
                ->take($limit)
                ->get();
        }

        return collect(array_slice($topProducts, 0, $limit));
    }

    /**
     * Helper to extract features (tags/keywords) from a product
     */
    private function getProductFeatures(Product $product): array
    {
        // Extract keywords from name and category
        $keywords = $product->name;
        if ($product->category) {
            $keywords .= ',' . $product->category->name;
        }
        
        if ($product->relationLoaded('climateTags') && $product->climateTags->isNotEmpty()) {
            $keywords .= ',' . $product->climateTags->pluck('name')->implode(',');
        }

        // Replace spaces with commas to split by words as well
        $keywords = str_replace(' ', ',', $keywords);
        
        // Convert to array
        $tagsArray = explode(',', strtolower($keywords));
        
        // Clean up empty values and get unique features
        return array_values(array_unique(array_filter($tagsArray)));
    }
}
