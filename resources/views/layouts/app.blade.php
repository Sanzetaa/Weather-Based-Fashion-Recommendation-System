<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Weather Fashion')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <meta name="description" content="A unique climate-aware e-commerce platform that recommends outfits based on your current weather.">
</head>
<body>
    <header>
        <div class="container navbar">
            <a href="/" class="nav-brand">Weather Fashion</a>
            <ul class="nav-links">
                <li><a href="/">Home</a></li>
                @if(!auth()->check() || !auth()->user()->is_admin)
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                @endif
                @auth
                    @if(auth()->user()->is_admin)
                        <li><a href="{{ route('admin.dashboard') }}" style="color: #FBBF24;">Dashboard</a></li>
                    @else
                        <li><a href="{{ route('orders.index') }}">My Orders</a></li>
                        <li>
                            <a href="{{ route('cart.index') }}" style="position: relative; display: flex; align-items: center; color: white; text-decoration: none; padding: 0.5rem; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                                <i class="fas fa-shopping-cart" style="font-size: 1.25rem;"></i>
                                @if(isset($cartCount) && $cartCount > 0)
                                    <span style="position: absolute; top: -2px; right: -5px; background: #EF4444; color: white; min-width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; font-weight: 800; border: 2px solid #4338CA; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                        {{ $cartCount }}
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endif
                @endauth



                @auth
                    <!-- Simple Profile Dropdown -->
                    <li class="profile-dropdown">
                        <div class="profile-trigger">
                            <img src="{{ auth()->user()->profile_image_url }}" alt="{{ auth()->user()->name }}" class="profile-img-nav">
                            <span class="user-name">{{ explode(' ', auth()->user()->name)[0] }}</span>
                            <span style="font-size: 0.7rem; margin-left: 2px;">▼</span>
                        </div>
                        <div class="dropdown-menu">
                            <div class="dropdown-links">
                                <a href="{{ route('profile.show') }}" class="dropdown-link">Profile</a>
                            </div>
                            <div class="dropdown-footer">
                                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                                    @csrf
                                    <button type="submit" class="logout-button">Logout</button>
                                </form>
                            </div>
                        </div>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Login</a></li>
                    @if(!Auth::check())
                        <li><a href="{{ route('register') }}">Sign Up</a></li>
                    @endif
                    <li>
                        <a href="{{ route('cart.index') }}" style="position: relative; display: flex; align-items: center; color: white; text-decoration: none; padding: 0.5rem; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                            <i class="fas fa-shopping-cart" style="font-size: 1.25rem;"></i>
                            @if(isset($cartCount) && $cartCount > 0)
                                <span style="position: absolute; top: -2px; right: -5px; background: #EF4444; color: white; min-width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; font-weight: 800; border: 2px solid #4338CA; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    </li>
                @endauth

            </ul>
        </div>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="flash-message" style="background: var(--secondary); color: white; padding: 1rem; border-radius: 0.5rem; margin: 1rem 0; box-shadow: 0 4px 6px rgba(0,0,0,0.1); position: relative; z-index: 1000;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="flash-message" style="background: #EF4444; color: white; padding: 1rem; border-radius: 0.5rem; margin: 1rem 0; box-shadow: 0 4px 6px rgba(0,0,0,0.1); position: relative; z-index: 1000;">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        // Auto-dismiss all flash messages after 3 seconds
        setTimeout(function() {
            const flashes = document.querySelectorAll('.flash-message');
            flashes.forEach(flash => {
                flash.style.transition = "opacity 0.5s ease";
                flash.style.opacity = "0";
                setTimeout(() => flash.remove(), 500);
            });
        }, 3000);
    </script>

    <footer style="margin-top: 4rem; padding-top: 4rem; background: #1E293B; color: #F8FAFC;">
        <div class="container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 3rem; padding-bottom: 3rem;">
            <!-- Brand Section -->
            <div>
                <a href="/" style="font-size: 1.5rem; font-weight: 800; color: #FFF; text-decoration: none; display: block; margin-bottom: 1rem;">Weather Fashion</a>
                <p style="color: #94A3B8; line-height: 1.6; font-size: 0.95rem;">
                    A unique climate-aware e-commerce platform that recommends perfect outfits tailored specifically to your current local weather conditions.
                </p>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h4 style="font-size: 1.1rem; font-weight: 700; color: #FFF; margin-bottom: 1.2rem;">Quick Links</h4>
                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.8rem;">
                    <li><a href="/" style="color: #94A3B8; text-decoration: none; font-size: 0.95rem;">Home</a></li>
                    <li><a href="{{ route('home') }}" style="color: #94A3B8; text-decoration: none; font-size: 0.95rem;">Shop All</a></li>
                    @auth
                    @if(!auth()->user()->is_admin)
                    <li><a href="{{ route('orders.index') }}" style="color: #94A3B8; text-decoration: none; font-size: 0.95rem;">My Orders</a></li>
                    @endif
                    @endauth
                    @if(!auth()->check() || !auth()->user()->is_admin)
                    <li><a href="{{ route('cart.index') }}" style="color: #94A3B8; text-decoration: none; font-size: 0.95rem;">Shopping Cart</a></li>
                    @endif
                    <li><a href="{{ route('contact') }}" style="color: #94A3B8; text-decoration: none; font-size: 0.95rem;">Contact Us</a></li>
                </ul>
            </div>

            <!-- Customer Service -->
            <div>
                <h4 style="font-size: 1.1rem; font-weight: 700; color: #FFF; margin-bottom: 1.2rem;">Customer Service</h4>
                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.8rem;">
                    <li><a href="#" style="color: #94A3B8; text-decoration: none; font-size: 0.95rem;">FAQ</a></li>
                    <li><a href="#" style="color: #94A3B8; text-decoration: none; font-size: 0.95rem;">Shipping & Returns</a></li>
                    <li><a href="#" style="color: #94A3B8; text-decoration: none; font-size: 0.95rem;">Privacy Policy</a></li>
                    <li><a href="#" style="color: #94A3B8; text-decoration: none; font-size: 0.95rem;">Terms & Conditions</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 style="font-size: 1.1rem; font-weight: 700; color: #FFF; margin-bottom: 1.2rem;">Get in Touch</h4>
                <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 1rem; color: #94A3B8; font-size: 0.95rem;">
                    <li style="display: flex; align-items: flex-start; gap: 1rem;">
                        <i class="fas fa-map-marker-alt" style="color: var(--primary); margin-top: 0.2rem;"></i>
                        <span>Kathmandu, Nepal</span>
                    </li>
                    <li style="display: flex; align-items: center; gap: 1rem;">
                        <i class="fas fa-phone-alt" style="color: var(--primary);"></i>
                        <span>+977-1-2345678</span>
                    </li>
                    <li style="display: flex; align-items: center; gap: 1rem;">
                        <i class="fas fa-envelope" style="color: var(--primary);"></i>
                        <span>support@weatherfashion.com</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div style="border-top: 1px solid #334155; padding: 1.5rem 0;">
            <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <p style="color: #94A3B8; font-size: 0.9rem; margin: 0;">&copy; {{ date('Y') }} Weather Fashion. All rights reserved.</p>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <a href="#" style="width: 36px; height: 36px; border-radius: 50%; background: #334155; color: #FFF; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.3s; font-size: 0.9rem;" onmouseover="this.style.background='var(--primary)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.background='#334155'; this.style.transform='translateY(0)'">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" style="width: 36px; height: 36px; border-radius: 50%; background: #334155; color: #FFF; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.3s; font-size: 0.9rem;" onmouseover="this.style.background='var(--primary)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.background='#334155'; this.style.transform='translateY(0)'">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" style="width: 36px; height: 36px; border-radius: 50%; background: #334155; color: #FFF; display: flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.3s; font-size: 0.9rem;" onmouseover="this.style.background='var(--primary)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.background='#334155'; this.style.transform='translateY(0)'">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
