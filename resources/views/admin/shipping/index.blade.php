@extends('layouts.admin')

@section('admin_content')
    <div class="card" style="max-width: 600px;">
        <div style="margin-bottom: 2rem;">
            <h1 style="font-size: 1.5rem; font-weight: 800; color: #1E293B;">Shipping Settings</h1>
            <p style="color: #64748B;">Manage shipping costs for different regions.</p>
        </div>

        <form action="{{ route('admin.shipping.update') }}" method="POST">
            @csrf
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div>
                    <label style="display: block; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Inside Valley Shipping Cost (NPR)</label>
                    <input type="number" name="inside_valley_cost" 
                           value="{{ $settings->where('key', 'inside_valley_cost')->first()->value }}" 
                           step="0.01" required
                           style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #E2E8F0; outline: none;">
                </div>

                <div>
                    <label style="display: block; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">Outside Valley Shipping Cost (NPR)</label>
                    <input type="number" name="outside_valley_cost" 
                           value="{{ $settings->where('key', 'outside_valley_cost')->first()->value }}" 
                           step="0.01" required
                           style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #E2E8F0; outline: none;">
                </div>

                <div style="margin-top: 1rem;">
                    <button type="submit" class="btn btn-primary" style="padding: 0.8rem 2rem;">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
@endsection
