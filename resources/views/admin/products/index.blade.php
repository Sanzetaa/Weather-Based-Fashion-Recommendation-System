@extends('layouts.admin')
@section('title', 'Product Management | Weather Fashion')

@section('admin_content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 style="font-size: 1.5rem; font-weight: 800; color: #1E293B;">Product Management</h1>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary" style="padding: 0.6rem 1.2rem; border-radius: 0.5rem; font-weight: 600; text-decoration: none;">+ Add New Product</a>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 2px solid #EEE;">
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Image</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Name</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Category</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Price</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Stock</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Climate Tags</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr style="border-bottom: 1px solid #F3F4F6;">
                        <td style="padding: 1rem;">
                            <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/50x50' }}" alt="Thumb" style="width: 50px; height: 50px; border-radius: 0.5rem; object-fit: cover; border: 1px solid #E2E8F0;">
                        </td>
                        <td style="padding: 1rem; font-weight: 700; color: #1E293B;">{{ $product->name }}</td>
                        <td style="padding: 1rem; color: #64748B;">{{ $product->category->name }}</td>
                        <td style="padding: 1rem; font-weight: 600; color: #1E293B;">NPR {{ number_format($product->price, 2) }}</td>
                        <td style="padding: 1rem;">
                            <span style="font-weight: 600; color: {{ $product->stock < 10 ? '#EF4444' : '#10B981' }}">{{ $product->stock }}</span>
                        </td>
                        <td style="padding: 1rem;">
                            @foreach($product->climateTags as $tag)
                                <span class="tag-badge" style="background-color: {{ $tag->color }}; color: white; padding: 0.2rem 0.6rem; border-radius: 2rem; font-size: 0.7rem; font-weight: 700; margin-right: 0.25rem;">{{ $tag->name }}</span>
                            @endforeach
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.75rem;">
                                <a href="{{ route('admin.products.edit', $product) }}" style="color: var(--primary); font-weight: 600; text-decoration: none;">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="color: #EF4444; background: none; border: none; cursor: pointer; padding: 0; font-weight: 600;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="padding: 3rem; text-align: center; color: #94A3B8;">No products found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 2rem; display: flex; justify-content: center;">
            {{ $products->links() }}
        </div>
    </div>
@endsection
