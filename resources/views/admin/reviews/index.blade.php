@extends('layouts.admin')

@section('admin_content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 style="font-size: 1.5rem; font-weight: 800; color: #1E293B;">Manage Reviews</h1>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 2px solid #EEE;">
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">User</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Product</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Rating</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Comment</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600;">Date</th>
                        <th style="padding: 1rem; color: #64748B; font-size: 0.875rem; font-weight: 600; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                    <tr style="border-bottom: 1px solid #F3F4F6;">
                        <td style="padding: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <img src="{{ $review->user->profile_image_url }}" alt="" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;">
                                <div style="font-weight: 600; color: #1E293B;">{{ $review->user->name }}</div>
                            </div>
                        </td>
                        <td style="padding: 1rem; font-weight: 600; color: #4F46E5;">
                            {{ $review->product->name }}
                        </td>
                        <td style="padding: 1rem;">
                            <div style="color: #F59E0B; display: flex; gap: 2px;">
                                @for($i = 1; $i <= 5; $i++)
                                    <span style="font-size: 0.9rem;">{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                @endfor
                            </div>
                        </td>
                        <td style="padding: 1rem; max-width: 300px;">
                            <p style="color: #475569; font-size: 0.9rem; line-height: 1.5;">{{ $review->comment }}</p>
                        </td>
                        <td style="padding: 1rem; color: #64748B; font-size: 0.875rem;">
                            {{ $review->created_at->format('M d, Y') }}
                        </td>
                        <td style="padding: 1rem; text-align: right;">
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this review?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color: #EF4444; background: #FEF2F2; border: 1px solid #FEE2E2; cursor: pointer; padding: 0.4rem 0.8rem; border-radius: 0.5rem; font-weight: 600; font-size: 0.85rem; transition: all 0.2s;">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="padding: 3rem; text-align: center; color: #94A3B8;">No reviews found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 2rem; display: flex; justify-content: center;">
            {{ $reviews->links() }}
        </div>
    </div>
@endsection
