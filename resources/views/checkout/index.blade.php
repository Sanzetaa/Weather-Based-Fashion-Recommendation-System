@extends('layouts.app')
@section('title', 'Checkout | Weather Fashion')

@section('content')
<div style="max-width: 1000px; margin: 3rem auto;">
    <h1 style="font-size: 2rem; font-weight: 800; margin-bottom: 2rem;">Secure Checkout</h1>

    <form action="{{ route('checkout.place') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: 3fr 2fr; gap: 3rem; align-items: start;">
            <!-- Shipping Form -->
            <div style="background: white; padding: 2.5rem; border-radius: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <h3 style="margin-bottom: 1.5rem; font-weight: 800; border-bottom: 2px solid #EEE; padding-bottom: 0.5rem;">Shipping Details</h3>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Full Shipping Address</label>
                    <textarea name="shipping_address" required rows="3" style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #DDD;">{{ old('shipping_address') }}</textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">City</label>
                        <input type="text" name="city" required style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #DDD;">
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Zip Code</label>
                        <input type="text" name="zip_code" required style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #DDD;">
                    </div>
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Location Type</label>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <label style="display: flex; align-items: center; border: 1px solid #DDD; padding: 0.8rem; border-radius: 0.5rem; cursor: pointer; {{ $locationType == 'inside_valley' ? 'background: #F3F4FB; border-color: var(--primary);' : '' }}">
                            <input type="radio" name="location_type" value="inside_valley" {{ $locationType == 'inside_valley' ? 'checked' : '' }} style="margin-right: 0.5rem;"> Inside Valley
                        </label>
                        <label style="display: flex; align-items: center; border: 1px solid #DDD; padding: 0.8rem; border-radius: 0.5rem; cursor: pointer; {{ $locationType == 'outside_valley' ? 'background: #F3F4FB; border-color: var(--primary);' : '' }}">
                            <input type="radio" name="location_type" value="outside_valley" {{ $locationType == 'outside_valley' ? 'checked' : '' }} style="margin-right: 0.5rem;"> Outside Valley
                        </label>
                    </div>
                    <p style="font-size: 0.8rem; color: #64748B; margin-top: 0.5rem;">Note: Shipping costs are calculated based on your location selection.</p>
                </div>

                <div style="margin-bottom: 2rem;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Country</label>
                    <input type="text" name="country" value="Nepal" required style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #DDD;">
                </div>

                <h3 style="margin-bottom: 1.5rem; font-weight: 800; border-bottom: 2px solid #EEE; padding-bottom: 0.5rem;">Payment Method</h3>
                <div style="display: flex; gap: 1.5rem; flex-wrap: wrap;">
                    <label style="display: flex; align-items: center; border: 1px solid #DDD; padding: 1rem; border-radius: 0.5rem; flex: 1; min-width: 200px; cursor: pointer;">
                        <input type="radio" name="payment_method" value="cod" checked style="margin-right: 1rem;"> Cash on Delivery
                    </label>
                    <label style="display: flex; align-items: center; border: 1px solid #DDD; padding: 1rem; border-radius: 0.5rem; flex: 1; min-width: 200px; cursor: pointer; background: #F9FAFB;">
                        <input type="radio" name="payment_method" value="esewa" style="margin-right: 1rem;"> 
                        <img src="https://esewa.com.np/common/images/esewa_logo.png" alt="eSewa" style="height: 20px; object-fit: contain;"> 
                    </label>
                </div>
            </div>

            <!-- Total Summary -->
            <div style="background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <h3 style="margin-bottom: 1.5rem; font-weight: 800; border-bottom: 2px solid #EEE; padding-bottom: 0.5rem;">Final Review</h3>
                <div style="margin-bottom: 1.5rem;">
                    @foreach($items as $item)
                        <div style="display: flex; justify-content: space-between; font-size: 0.9rem; margin-bottom: 0.5rem;">
                            <span style="color: #475569;">{{ $item->product->name }} x {{ $item->quantity }}</span>
                            <span style="font-weight: 600;">NPR {{ number_format($item->product->price * $item->quantity, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div style="border-top: 1px solid #EEE; margin-top: 1rem; padding-top: 1.5rem; display: flex; flex-direction: column; gap: 0.8rem;">
                    <div style="display: flex; justify-content: space-between; font-size: 0.95rem; color: #64748B;">
                        <span>Subtotal</span>
                        <span style="font-weight: 600;">NPR {{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 0.95rem; color: #64748B;">
                        <span>Shipping Cost</span>
                        <span style="font-weight: 600; color: var(--primary);">+ NPR <span id="shipping-display">{{ number_format($shippingCost, 2) }}</span></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 800; color: #1E293B; margin-top: 0.5rem; padding-top: 0.5rem; border-top: 2px dashed #F1F5F9;">
                        <span>Final Amount</span>
                        <span>NPR <span id="total-display">{{ number_format($total, 2) }}</span></span>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1.25rem; margin-top: 2rem; font-size: 1.1rem; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2);">Confirm Order</button>
            </div>
        </div>
    </form>
</div>

<script>
    document.querySelectorAll('input[name="location_type"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const insideCost = {{ $insideCost }};
            const outsideCost = {{ $outsideCost }};
            const subtotal = {{ $subtotal }};
            
            const shippingCost = this.value === 'inside_valley' ? insideCost : outsideCost;
            const total = subtotal + shippingCost;
            
            // Update displays
            document.getElementById('shipping-display').innerText = shippingCost.toLocaleString(undefined, {minimumFractionDigits: 2});
            document.getElementById('total-display').innerText = total.toLocaleString(undefined, {minimumFractionDigits: 2});
            
            // Update label styles
            document.querySelectorAll('input[name="location_type"]').forEach(r => {
                const label = r.closest('label');
                if (r.checked) {
                    label.style.background = '#F3F4FB';
                    label.style.borderColor = 'var(--primary)';
                } else {
                    label.style.background = 'white';
                    label.style.borderColor = '#DDD';
                }
            });
        });
    });
</script>
@endsection
