@extends('layouts.app')
@section('title', 'Edit Product | Weather Fashion')

@section('content')
    <div style="background: white; padding: 2rem; border-radius: 1rem; margin-top: 2rem; box-shadow: 0 4px 6px rgba(0,0,0,0.05); max-width: 800px; margin: 2rem auto;">
        <h1 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 2rem;">Edit Product: {{ $product->name }}</h1>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Product Name</label>
                <input type="text" name="name" class="form-control" style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #DDD;" value="{{ old('name', $product->name) }}" required>
                @error('name')<p style="color: red; font-size: 0.8rem;">{{ $message }}</p>@enderror
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Product Image</label>
                <div id="image-preview-container" style="margin-bottom: 1rem; {{ $product->image ? '' : 'display: none;' }}">
                    <img id="image-preview" src="{{ $product->image ? asset('storage/' . $product->image) : '#' }}" alt="Preview" style="width: 200px; height: 150px; border-radius: 0.5rem; object-fit: cover; border: 1px solid #DDD;">
                </div>
                <input type="file" name="image" id="product-image-input" style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px dashed #CCC; background: #F9FAFB;">
                @error('image')<p style="color: red; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
                <p style="font-size: 0.75rem; color: #666; margin-top: 0.25rem;">Upload new to replace. Max 5MB (JPG, PNG).</p>
            </div>

            <script>
                document.getElementById('product-image-input').addEventListener('change', function(e) {
                    const previewContainer = document.getElementById('image-preview-container');
                    const previewImage = document.getElementById('image-preview');
                    const file = e.target.files[0];
                    
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            previewImage.src = event.target.result;
                            previewContainer.style.display = 'block';
                        }
                        reader.readAsDataURL(file);
                    }
                });
            </script>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Category</label>
                    <select name="category_id" style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #DDD;" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p style="color: red; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Price (NPR)</label>
                    <input type="number" step="0.01" name="price" style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #DDD;" value="{{ old('price', $product->price) }}" required>
                    @error('price')<p style="color: red; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Climate Tags (Recommendation Engine)</label>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap; background: #F9FAFB; padding: 1rem; border-radius: 0.5rem;">
                    @php $currentTags = $product->climateTags->pluck('id')->toArray(); @endphp
                    @foreach($climateTags as $tag)
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" name="climate_tags[]" value="{{ $tag->id }}" style="margin-right: 0.5rem;" {{ in_array($tag->id, old('climate_tags', $currentTags)) ? 'checked' : '' }}>
                            <span style="background: {{ $tag->color }}; color: white; padding: 0.2rem 0.6rem; border-radius: 1rem; font-size: 0.8rem;">{{ $tag->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Gender</label>
                    <select name="gender" style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #DDD;" required>
                        <option value="male" {{ old('gender', $product->gender) == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $product->gender) == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="unisex" {{ old('gender', $product->gender) == 'unisex' ? 'selected' : '' }}>Unisex</option>
                    </select>
                    @error('gender')<p style="color: red; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Stock Quantity</label>
                    <input type="number" name="stock" style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #DDD;" value="{{ old('stock', $product->stock) }}" required>
                    @error('stock')<p style="color: red; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Description</label>
                <textarea name="description" rows="4" style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #DDD;">{{ old('description', $product->description) }}</textarea>
                @error('description')<p style="color: red; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: flex; align-items: center; cursor: pointer; gap: 0.5rem;">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                    <span>Featured Product</span>
                </label>
                <label style="display: flex; align-items: center; cursor: pointer; gap: 0.5rem; margin-top: 0.5rem;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                    <span>Active (Display on site)</span>
                </label>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">Update Product</button>
                <a href="{{ route('admin.products.index') }}" class="btn" style="background: #EEE; color: #333; text-decoration: none; padding: 0.8rem 1.5rem; border-radius: 0.5rem; text-align: center;">Cancel</a>
            </div>
        </form>
    </div>
@endsection
