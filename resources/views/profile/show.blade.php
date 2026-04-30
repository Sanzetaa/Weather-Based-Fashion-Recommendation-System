@extends('layouts.app')
@section('title', 'My Profile | Weather Fashion')

@section('content')
<div style="max-width: 900px; margin: 3rem auto;">
    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 2rem;">
        
        <!-- Sidebar Info -->
        <div style="background: white; border-radius: 1.5rem; padding: 2rem; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); border: 1px solid #F1F5F9; height: fit-content;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="position: relative; width: 150px; height: 150px; margin: 0 auto 1.5rem;">
                    <img id="profile-preview" src="{{ $user->profile_image_url }}" alt="{{ $user->name }}" 
                         style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 4px solid white; box-shadow: 0 10px 20px rgba(0,0,0,0.1);">
                    <label for="profile_image" style="position: absolute; bottom: 5px; right: 5px; width: 40px; height: 40px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 3px solid white; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.2s;">
                        <span style="font-size: 1.2rem;">📸</span>
                    </label>
                </div>
                <h2 style="font-size: 1.25rem; font-weight: 800; color: #1E293B; margin-bottom: 0.25rem;">{{ $user->name }}</h2>
                <p style="color: #64748B; font-size: 0.9rem;">{{ $user->email }}</p>
                <div style="margin-top: 1rem;">
                    <span style="background: #ECFDF5; color: #059669; padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">
                        Active Account
                    </span>
                </div>
            </div>

            <div style="border-top: 1px solid #F1F5F9; padding-top: 1.5rem;">
                <p style="font-size: 0.85rem; color: #94A3B8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 1rem;">Quick Stats</p>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem;">
                    <span style="color: #64748B; font-size: 0.9rem;">Member Since</span>
                    <span style="font-weight: 700; color: #1E293B; font-size: 0.9rem;">{{ $user->created_at->format('M Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div style="background: white; border-radius: 1.5rem; padding: 2.5rem; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); border: 1px solid #F1F5F9;">
            <h1 style="font-size: 1.75rem; font-weight: 800; color: #1E293B; margin-bottom: 2rem;">Profile Settings</h1>
            
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" id="profile_image" name="profile_image" style="display: none;" onchange="previewImage(this)">

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div>
                        <label style="display: block; font-size: 0.9rem; font-weight: 700; color: #475569; margin-bottom: 0.5rem;">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #E2E8F0; border-radius: 0.75rem; font-family: inherit; font-size: 0.95rem; transition: border-color 0.2s;">
                        @error('name') <p style="color: #EF4444; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.9rem; font-weight: 700; color: #475569; margin-bottom: 0.5rem;">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #E2E8F0; border-radius: 0.75rem; font-family: inherit; font-size: 0.95rem; transition: border-color 0.2s;">
                        @error('email') <p style="color: #EF4444; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div style="padding: 1.5rem; background: #F8FAFC; border-radius: 1rem; margin-bottom: 2rem; border: 1px solid #F1F5F9;">
                    <h3 style="font-size: 1rem; font-weight: 700; color: #1E293B; margin-bottom: 1rem;">Security Update</h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #64748B; margin-bottom: 0.5rem;">New Password</label>
                            <input type="password" name="password" 
                                   style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #E2E8F0; border-radius: 0.75rem; font-family: inherit; font-size: 0.95rem;">
                            @error('password') <p style="color: #EF4444; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #64748B; margin-bottom: 0.5rem;">Confirm Password</label>
                            <input type="password" name="password_confirmation" 
                                   style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #E2E8F0; border-radius: 0.75rem; font-family: inherit; font-size: 0.95rem;">
                        </div>
                    </div>
                    <p style="font-size: 0.75rem; color: #94A3B8; margin-top: 1rem;">Leave blank if you don't want to change your password.</p>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 1rem;">
                    <a href="{{ route('home') }}" style="padding: 0.75rem 1.5rem; background: #F1F5F9; color: #475569; border-radius: 0.75rem; text-decoration: none; font-weight: 700; font-size: 0.95rem;">Cancel</a>
                    <button type="submit" style="padding: 0.75rem 2rem; background: var(--primary); color: white; border: none; border-radius: 0.75rem; font-weight: 700; font-size: 0.95rem; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                        Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profile-preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
