@extends('layouts.app')
@section('title', $product->name . ' | Weather Fashion')

@section('content')
<div style="max-width: 1200px; margin: 2rem auto; padding: 0 1rem;">
    <!-- Product Details Area -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 2rem;">
        <div>
            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/600x400?text=' . urlencode($product->name) }}" alt="{{ $product->name }}" style="width: 100%; border-radius: 0.5rem; object-fit: cover;">
        </div>
        <div>
            <p style="color: var(--primary); font-weight: 600; margin-bottom: 0.5rem;">{{ $product->category->name }}</p>
            <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 1rem;">{{ $product->name }}</h1>
            
            @if($product->reviews->count() > 0)
                <div style="color: #F59E0B; font-size: 1.2rem; margin-bottom: 1rem;">
                    ★ {{ number_format($product->reviews->avg('rating'), 1) }} 
                    <span style="color: #6B7280; font-size: 1rem;">({{ $product->reviews->count() }} reviews)</span>
                </div>
            @endif

            <p style="font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem;">NPR {{ number_format($product->price, 2) }}</p>
            
            <div style="margin-bottom: 2rem;">
                <p style="color: #4B5563; line-height: 1.6;">{{ $product->description ?? 'No description available for this product.' }}</p>
            </div>

            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary" style="display: block; text-align: center; padding: 1rem 2rem; font-size: 1.1rem; text-decoration: none; background: #475569;">Manage Product</a>
                @else
                    <form action="{{ route('cart.add') }}" method="POST" id="add-to-cart-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        
                        <div style="margin-bottom: 2rem;">
                            <p style="font-weight: 600; margin-bottom: 1rem; color: #374151;">Select Size</p>
                            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                                @foreach(['S', 'M', 'L', 'XL'] as $size)
                                    <button type="button" class="size-btn" data-size="{{ $size }}" 
                                        style="padding: 0.75rem 1.5rem; border: 2px solid #E5E7EB; background: white; border-radius: 0.5rem; font-weight: 600; transition: all 0.2s ease; cursor: pointer; min-width: 60px; text-align: center;">
                                        {{ $size }}
                                    </button>
                                @endforeach
                            </div>
                            <input type="hidden" name="size" id="selected-size" value="{{ old('size') }}">
                            @error('size')
                                <p style="color: #DC2626; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
                            @enderror
                            <p id="size-error" style="color: #DC2626; font-size: 0.875rem; margin-top: 0.5rem; display: none;">Please select a size first.</p>
                        </div>

                        <button type="submit" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem; width: 100%; border-radius: 0.75rem; font-weight: 700; transition: transform 0.2s ease;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">Add to Cart</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}?info=Please login to add items to cart" class="btn btn-primary" style="display: block; text-align: center; padding: 1rem 2rem; font-size: 1.1rem; text-decoration: none;">Login to Buy</a>
            @endauth
        </div>
    </div>

    <!-- Reviews Section -->
    <div style="background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h2 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 2rem;">Customer Reviews</h2>

        @if(session('success'))
            <div style="margin-bottom: 1.5rem; padding: 1rem; background-color: #D1FAE5; color: #065F46; border-radius: 0.5rem; font-weight: 600;">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="margin-bottom: 1.5rem; padding: 1rem; background-color: #FEE2E2; color: #991B1B; border-radius: 0.5rem; font-weight: 600;">
                {{ session('error') }}
            </div>
        @endif

        @auth
            @php
                $userReviewed = $product->reviews->where('user_id', auth()->id())->first();
            @endphp
            
            @if(!$userReviewed)
                <!-- Write a Review Form -->
                <div style="margin-bottom: 3rem; padding-bottom: 2rem; border-bottom: 1px solid #E5E7EB;">
                    <h3 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 1rem;">Write a Review</h3>
                    <form action="{{ route('reviews.store', $product) }}" method="POST">
                        @csrf
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Rating</label>
                            <div style="display: flex; gap: 0.25rem; font-size: 2rem; color: #D1D5DB; cursor: pointer;">
                                <input type="hidden" name="rating" id="rating-input" value="" required>
                                <span class="star" data-value="1" style="color: #D1D5DB;">★</span>
                                <span class="star" data-value="2" style="color: #D1D5DB;">★</span>
                                <span class="star" data-value="3" style="color: #D1D5DB;">★</span>
                                <span class="star" data-value="4" style="color: #D1D5DB;">★</span>
                                <span class="star" data-value="5" style="color: #D1D5DB;">★</span>
                            </div>
                            @error('rating')<p style="color: #DC2626; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
                        </div>

                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Comment (Optional)</label>
                            <textarea name="comment" rows="3" style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #D1D5DB;">{{ old('comment') }}</textarea>
                            @error('comment')<p style="color: #DC2626; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="padding: 0.8rem 2rem;">Submit Review</button>
                    </form>
                </div>
            @endif
        @else
            <div style="margin-bottom: 2rem; padding: 1.5rem; background: #F3F4F6; border-radius: 0.5rem; text-align: center;">
                <p>Please <a href="{{ route('login') }}" style="color: var(--primary); font-weight: 600;">log in</a> to leave a review.</p>
            </div>
        @endauth

        <!-- Reviews List -->
        <div>
            @forelse($product->reviews as $review)
                <div style="margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid #F3F4F6;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                        <div>
                            <span style="font-weight: 600;">{{ $review->user->name ?? 'Anonymous' }}</span>
                            <span style="color: #9CA3AF; font-size: 0.85rem; margin-left: 0.5rem;">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        <div style="color: #F59E0B;">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $review->rating) ★ @else <span style="color: #E5E7EB;">★</span> @endif
                            @endfor
                        </div>
                    </div>
                    @if($review->comment)
                        <p style="color: #4B5563; line-height: 1.5;">{{ $review->comment }}</p>
                    @endif
                </div>
            @empty
                <p style="color: #6B7280; text-align: center; padding: 2rem 0;">No reviews yet. Be the first to review this product!</p>
            @endforelse
        </div>
    </div>

    <!-- Similar Products Section -->
    @if(isset($similarProducts) && $similarProducts->count() > 0)
    <div style="margin-top: 3rem; background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h2 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 2rem;">You May Also Like</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.5rem;">
            @foreach($similarProducts as $similar)
                <div style="border: 1px solid #E5E7EB; border-radius: 0.5rem; overflow: hidden; transition: transform 0.2s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <a href="{{ route('products.show', $similar) }}" style="text-decoration: none; color: inherit;">
                        <img src="{{ $similar->image ? asset('storage/' . $similar->image) : 'https://via.placeholder.com/400x300?text=' . urlencode($similar->name) }}" alt="{{ $similar->name }}" style="width: 100%; height: 200px; object-fit: cover;">
                        <div style="padding: 1rem;">
                            <p style="color: var(--primary); font-size: 0.8rem; font-weight: 600; margin-bottom: 0.5rem;">{{ $similar->category->name }}</p>
                            <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 0.5rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $similar->name }}</h3>
                            <p style="font-weight: 600;">NPR {{ number_format($similar->price, 2) }}</p>
                            @if(isset($similar->similarity_score))
                                <!-- Debug log in HTML -->
                                <!-- <p style="font-size: 0.7rem; color: #9CA3AF;">Similarity: {{ round($similar->similarity_score, 2) }}</p> -->
                            @endif
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('.star');
        const ratingInput = document.getElementById('rating-input');

        if(stars.length > 0) {
            function updateStars(value) {
                stars.forEach(star => {
                    if (parseInt(star.getAttribute('data-value')) <= value) {
                        star.style.color = '#F59E0B';
                    } else {
                        star.style.color = '#D1D5DB';
                    }
                });
            }

            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const value = this.getAttribute('data-value');
                    ratingInput.value = value;
                    updateStars(value);
                });
            });
        }

        // Size Selection Logic
        const sizeBtns = document.querySelectorAll('.size-btn');
        const sizeInput = document.getElementById('selected-size');
        const addToCartForm = document.getElementById('add-to-cart-form');
        const sizeError = document.getElementById('size-error');

        if (sizeBtns.length > 0) {
            sizeBtns.forEach(btn => {
                // Add hover effect
                btn.addEventListener('mouseenter', function() {
                    if (sizeInput.value !== this.getAttribute('data-size')) {
                        this.style.borderColor = 'var(--primary)';
                        this.style.color = 'var(--primary)';
                    }
                });
                
                btn.addEventListener('mouseleave', function() {
                    if (sizeInput.value !== this.getAttribute('data-size')) {
                        this.style.borderColor = '#E5E7EB';
                        this.style.color = 'black';
                    }
                });

                btn.addEventListener('click', function() {
                    const size = this.getAttribute('data-size');
                    
                    // Reset all buttons
                    sizeBtns.forEach(b => {
                        b.style.borderColor = '#E5E7EB';
                        b.style.backgroundColor = 'white';
                        b.style.color = 'black';
                        b.style.boxShadow = 'none';
                    });

                    // Set active button
                    this.style.borderColor = 'var(--primary)';
                    this.style.backgroundColor = 'var(--primary)';
                    this.style.color = 'white';
                    this.style.boxShadow = '0 4px 6px rgba(0,0,0,0.1)';
                    
                    sizeInput.value = size;
                    sizeError.style.display = 'none';
                });
            });

            // Prevent form submission if no size is selected
            if (addToCartForm) {
                addToCartForm.addEventListener('submit', function(e) {
                    if (!sizeInput.value) {
                        e.preventDefault();
                        sizeError.style.display = 'block';
                        
                        // Scroll to size selection if needed
                        sizeError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                });
            }

            // If there's an old value (validation error), select it
            const oldSize = sizeInput.value;
            if (oldSize) {
                const targetBtn = document.querySelector(`.size-btn[data-size="${oldSize}"]`);
                if (targetBtn) targetBtn.click();
            }
        }
    });
</script>
@endsection
