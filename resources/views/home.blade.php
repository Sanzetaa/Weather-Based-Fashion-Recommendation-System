@extends('layouts.app')
@section('title', 'Home | Weather Fashion')

@section('content')

    @if(isset($weather['success']) && $weather['success'])
        <div class="weather-banner">
            <div class="weather-info">
                <h2>Recommendation for your location: <span style="color: var(--primary);">{{ $weather['city'] }}</span></h2>
                <div class="weather-stats">
                    <div class="stat-item">
                        <span class="stat-label">Temperature</span>
                        <span class="stat-value">{{ $weather['temp'] }}°C</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Condition</span>
                        <span class="stat-value">{{ $weather['condition'] }}</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Humidity</span>
                        <span class="stat-value">{{ $weather['humidity'] }}%</span>
                    </div>
                </div>
                <div style="margin-top: 1rem;">
                    <span style="font-size: 0.8rem; font-weight: 600; color: #666; margin-right: 0.5rem;">Detected Climate:</span>
                    @foreach($detectedTags as $tag)
                        <span style="background: var(--primary); color: white; padding: 0.2rem 0.8rem; border-radius: 1rem; font-size: 0.8rem; font-weight: 700; text-transform: uppercase;">{{ $tag }}</span>
                    @endforeach
                    @if(empty($detectedTags))
                        <span style="font-style: italic; color: #999; font-size: 0.8rem;">Moderate (Normal)</span>
                    @endif
                </div>
            </div>
            <div class="weather-icon" style="font-size: 3rem;">
                @if(str_contains(strtolower($weather['condition']), 'rain')) 🌧️ @elseif(isset($weather['temp']) && $weather['temp'] > 30) ☀️ @elseif(isset($weather['temp']) && $weather['temp'] < 10) ❄️ @else ⛅ @endif
            </div>
        </div>
    @else
        <div class="weather-banner" style="display: block; text-align: center; border: 2px dashed #CBD5E1;">
            <p style="font-weight: 600; color: var(--text-muted); margin-bottom: 1rem;">Let us recommend the perfect outfit for your context.</p>
            <form action="/" method="GET" style="display: inline-flex; gap: 0.5rem;">
                <input type="text" name="city" placeholder="Enter your city..." required title="Please enter a city name" style="padding: 0.6rem 1rem; border-radius: 0.5rem; border: 1px solid #CCC; width: 250px;">
                <button type="submit" class="btn btn-primary">Find Weather</button>
            </form>
            <p style="margin-top: 0.8rem; font-size: 0.85rem;"><a href="#" id="detect-location" style="color: var(--primary);">Or detect my location automatically</a></p>
        </div>
    @endif

    <!-- Search and Filter Section -->
    <div style="background: white; padding: 2rem; border-radius: 1rem; margin-top: 2rem; margin-bottom: 2rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <form action="{{ route('home') }}" method="GET" style="display: flex; gap: 1rem; align-items: center; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 250px;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Find Your Outfit..." style="width: 100%; padding: 0.8rem 1rem; border: 1px solid #E2E8F0; border-radius: 0.5rem; outline: none;">
            </div>
            
            <div style="min-width: 150px;">
                <select name="gender" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid #E2E8F0; border-radius: 0.5rem; outline: none; background: #fff;">
                    <option value="">All Genders</option>
                    <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Female</option>
                    <option value="unisex" {{ request('gender') == 'unisex' ? 'selected' : '' }}>Unisex</option>
                </select>
            </div>
            
            <div style="min-width: 150px;">
                <select name="climate" style="width: 100%; padding: 0.8rem 1rem; border: 1px solid #E2E8F0; border-radius: 0.5rem; outline: none; background: #fff;">
                    <option value="">All Climates</option>
                    @foreach($allClimateTags as $tag)
                        <option value="{{ $tag->name }}" {{ request('climate') == $tag->name ? 'selected' : '' }}>{{ ucfirst($tag->name) }}</option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary" style="padding: 0.8rem 2rem;">Search</button>
            @if($isSearching)
                <a href="{{ route('home') }}" style="color: #64748B; text-decoration: none; padding: 0.8rem 1rem;">Clear</a>
            @endif
        </form>
    </div>

    @if($isSearching)
        <h2 class="section-title">Search Results</h2>
        @if($searchResults->isEmpty())
            <p style="text-align: center; padding: 3rem; background: #FFF; border-radius: 1rem; color: #666; font-size: 1.1rem; border: 1px solid #EEE;">No products found matching your search criteria.</p>
        @else
            <div class="products-grid">
                @foreach($searchResults as $product)
                    <div class="product-card">
                        <a href="{{ route('products.show', $product) }}" style="text-decoration: none; color: inherit;">
                            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300x200?text=' . urlencode($product->name) }}" alt="{{ $product->name }}" class="product-image">
                            <div class="product-content">
                                <p class="product-category">{{ $product->category->name }}</p>
                                <h3 class="product-name">{{ $product->name }}</h3>
                                @if($product->reviews()->count() > 0)
                                    <div style="color: #F59E0B; margin-bottom: 0.5rem; font-size: 0.9rem;">
                                        ★ {{ number_format($product->reviews()->avg('rating'), 1) }} ({{ $product->reviews()->count() }})
                                    </div>
                                @endif
                            <p class="product-price">NPR {{ number_format($product->price, 2) }}</p>
                            
                            <div style="margin-bottom: 0.8rem;">
                                @foreach($product->climateTags as $tag)
                                    <span class="tag-badge" style="background-color: {{ $tag->color }}">{{ $tag->name }}</span>
                                @endforeach
                            </div>
                            
                            @auth
                                @if(auth()->user()->is_admin)
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary add-to-cart" style="text-decoration: none; text-align: center; display: block; width: 100%; background: #475569;">Manage Product</a>
                                @else
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <input type="hidden" name="size" value="M">
                                        <button type="submit" class="btn btn-primary add-to-cart">Add to Cart</button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}?info=Please login to add items to cart" class="btn btn-primary add-to-cart" style="text-decoration: none; text-align: center; display: block; width: 100%;">Add to Cart</a>
                            @endauth
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
        <hr style="border: 0; border-top: 1px solid #E2E8F0; margin: 3rem 0;">
    @endif

    <!-- Recommended Products -->
    <h2 class="section-title">Recommended for your weather</h2>
    
    @if($recommended->isEmpty())
        <p style="text-align: center; padding: 3rem; background: #FFF; border-radius: 1rem; color: #666;">No products specifically matched for this weather yet. Check out our featured collection below!</p>
    @else
        <div class="products-grid">
            @foreach($recommended as $product)
                <div class="product-card">
                    <a href="{{ route('products.show', $product) }}" style="text-decoration: none; color: inherit;">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300x200?text=' . urlencode($product->name) }}" alt="{{ $product->name }}" class="product-image">
                        <div class="product-content">
                            <p class="product-category">{{ $product->category->name }}</p>
                            <h3 class="product-name">{{ $product->name }}</h3>
                            @if($product->reviews()->count() > 0)
                                <div style="color: #F59E0B; margin-bottom: 0.5rem; font-size: 0.9rem;">
                                    ★ {{ number_format($product->reviews()->avg('rating'), 1) }} ({{ $product->reviews()->count() }})
                                </div>
                            @endif
                        <p class="product-price">NPR {{ number_format($product->price, 2) }}</p>
                        
                        <div style="margin-bottom: 0.8rem;">
                            @foreach($product->climateTags as $tag)
                                <span class="tag-badge" style="background-color: {{ $tag->color }}">{{ $tag->name }}</span>
                            @endforeach
                        </div>
                        
                        @auth
                            @if(auth()->user()->is_admin)
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary add-to-cart" style="text-decoration: none; text-align: center; display: block; width: 100%; background: #475569;">Manage Product</a>
                            @else
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <input type="hidden" name="size" value="M">
                                    <button type="submit" class="btn btn-primary add-to-cart">Add to Cart</button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}?info=Please login to add items to cart" class="btn btn-primary add-to-cart" style="text-decoration: none; text-align: center; display: block; width: 100%;">Add to Cart</a>
                        @endauth
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Featured Products -->
    <h2 class="section-title" style="margin-top: 4rem;">Popular Right Now</h2>
    <div class="products-grid">
        @foreach($featured as $product)
            <div class="product-card">
                <a href="{{ route('products.show', $product) }}" style="text-decoration: none; color: inherit;">
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300x200?text=' . urlencode($product->name) }}" alt="{{ $product->name }}" class="product-image">
                    <div class="product-content">
                        <p class="product-category">{{ $product->category->name }}</p>
                        <h3 class="product-name">{{ $product->name }}</h3>
                        @if($product->reviews()->count() > 0)
                            <div style="color: #F59E0B; margin-bottom: 0.5rem; font-size: 0.9rem;">
                                ★ {{ number_format($product->reviews()->avg('rating'), 1) }} ({{ $product->reviews()->count() }})
                            </div>
                        @endif
                    <p class="product-price">NPR {{ number_format($product->price, 2) }}</p>
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary add-to-cart" style="text-decoration: none; text-align: center; display: block; width: 100%; background: #475569;">Manage Product</a>
                        @else
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <input type="hidden" name="size" value="M">
                                <button type="submit" class="btn btn-primary add-to-cart">Add to Cart</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}?info=Please login to add items to cart" class="btn btn-primary add-to-cart" style="text-decoration: none; text-align: center; display: block; width: 100%;">Add to Cart</a>
                    @endauth
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <!-- Small Script for Geolocation -->
    <script>
        document.getElementById('detect-location')?.addEventListener('click', function(e) {
            e.preventDefault();
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    window.location.href = `/?lat=${position.coords.latitude}&lon=${position.coords.longitude}`;
                }, function(error) {
                    alert('Geolocation failed. Please enter city manually.');
                });
            } else {
                alert('Geolocation is not supported by your browser.');
            }
        });
    </script>
@endsection
