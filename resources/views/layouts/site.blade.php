<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Restaurant Website')</title>
    <!-- Bootstrap 5 (CDN) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
    <div class="site-shell">
        <header class="site-header">
            <div class="container nav-row">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark">MK</span>
                    <span>
                        <strong>Mitho Khana</strong>
                        <small>Taste of Nepal</small>
                    </span>
                </a>

                <nav class="navbar">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
                    <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Services</a>
                    <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                    @auth
                        @if(auth()->user()->role === 'customer')
                            <a href="{{ route('customer.tables.index') }}" class="{{ request()->routeIs('customer.tables.*') ? 'active' : '' }}">Table Status</a>
                        @endif
                        <form method="POST" action="{{ url('/logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn-login" style="border:0;">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-login">Login</a>
                        <a href="{{ route('register') }}" class="btn-register">Registration</a>
                    @endauth
                </nav>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="site-footer">
            <div class="container footer-grid">
                <div>
                    <h4>Mitho Khana</h4>
                    <p>Premium dining, curated menus, and event-ready hospitality.</p>
                </div>
                <div>
                    <h4>Address</h4>
                    <p>Itahari-6, Sunsari, Nepal</p>
                </div>
                <div>
                    <h4>Contact</h4>
                    <p>+977 25-580219</p>
                    <p>hello@mithokhana.com</p>
                </div>
            </div>
            <div class="footer-bottom">© {{ date('Y') }} Mitho Khana. All rights reserved.</div>
        </footer>
    </div>

    <!-- Bootstrap JS bundle (Popper included) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
