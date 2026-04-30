@extends('layouts.app')
@section('title', 'Contact Us | Weather Fashion')

@section('content')
<div style="max-width: 800px; margin: 4rem auto;">
    <div style="background: white; padding: 3rem; border-radius: 1rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
        <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 1rem; text-align: center;">Get in Touch</h1>
        <p style="text-align: center; color: #6B7280; margin-bottom: 3rem; font-size: 1.1rem;">Have questions about our climate-aware outfits? We're here to help.</p>

        <form action="{{ route('contact.store') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Your Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #D1D5DB;">
                    @error('name')<p style="color: #DC2626; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #D1D5DB;">
                    @error('email')<p style="color: #DC2626; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Subject</label>
                <input type="text" name="subject" value="{{ old('subject') }}" required style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #D1D5DB;">
                @error('subject')<p style="color: #DC2626; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem;">Message</label>
                <textarea name="message" rows="5" required style="width: 100%; padding: 0.8rem; border-radius: 0.5rem; border: 1px solid #D1D5DB;">{{ old('message') }}</textarea>
                @error('message')<p style="color: #DC2626; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1.25rem; font-size: 1.1rem; font-weight: 700;">Send Message</button>
        </form>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-top: 3.5rem;">
        <div style="background: white; padding: 2rem 1rem; border-radius: 1rem; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.03); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="width: 56px; height: 56px; background: #EEF2FF; color: #4F46E5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; font-size: 1.25rem;">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <h4 style="font-weight: 800; color: #1E293B; margin-bottom: 0.5rem; font-size: 1.1rem;">Our Office</h4>
            <p style="color: #64748B; font-size: 0.9rem; line-height: 1.5;">Kathmandu, Nepal</p>
        </div>
        
        <div style="background: white; padding: 2rem 1rem; border-radius: 1rem; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.03); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="width: 56px; height: 56px; background: #ECFDF5; color: #10B981; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; font-size: 1.25rem;">
                <i class="fas fa-envelope-open-text"></i>
            </div>
            <h4 style="font-weight: 800; color: #1E293B; margin-bottom: 0.5rem; font-size: 1.1rem;">Email Us</h4>
            <div style="color: #64748B; font-size: 0.85rem; line-height: 1.5; word-break: break-all; padding: 0 0.5rem;">
                <a href="mailto:support@weatherfashion.com" style="text-decoration: none; color: inherit; transition: color 0.2s; font-weight: 500;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='inherit'">support@weatherfashion.com</a>
            </div>
        </div>
        
        <div style="background: white; padding: 2rem 1rem; border-radius: 1rem; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.03); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="width: 56px; height: 56px; background: #FEF2F2; color: #EF4444; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; font-size: 1.25rem;">
                <i class="fas fa-phone-volume"></i>
            </div>
            <h4 style="font-weight: 800; color: #1E293B; margin-bottom: 0.5rem; font-size: 1.1rem;">Call Us</h4>
            <p style="color: #64748B; font-size: 0.9rem; line-height: 1.5;">
                <a href="tel:+97712345678" style="text-decoration: none; color: inherit; transition: color 0.2s; font-weight: 500;" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='inherit'">+977-1-2345678</a>
            </p>
        </div>
    </div>
</div>
@endsection
