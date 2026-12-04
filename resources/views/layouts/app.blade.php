
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Coffee Shop')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')
</head>
<body>

    <!-- =========================
        NAVBAR
    ========================== -->

    <header class="navbar">

        <!-- Logo -->
        <a href="{{ route('home') }}" class="logo">
            KOPI<span>.</span>
        </a>

        <!-- Navigation -->
        <nav class="nav-links">

            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'active' : '' }}"
               @if(request()->routeIs('home')) aria-current="page" @endif>
                Home
            </a>

            <a href="{{ route('menu') }}"
               class="{{ request()->routeIs('menu') ? 'active' : '' }}"
               @if(request()->routeIs('menu')) aria-current="page" @endif>
                Menu
            </a>

            <a href="{{ route('about') }}"
               class="{{ request()->routeIs('about') ? 'active' : '' }}"
               @if(request()->routeIs('about')) aria-current="page" @endif>
                About
            </a>

        </nav>

        <!-- Shopping Cart -->
        <a href="{{ route('menu') }}"
           class="nav-cart"
           aria-label="Lihat menu">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="21"
                 height="21"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <circle cx="9" cy="21" r="1"/>
                <circle cx="20" cy="21" r="1"/>

                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>

            </svg>

        </a>

    </header>


    <!-- =========================
         MAIN CONTENT
    ========================== -->

    <main>
        @yield('content')
    </main>


    <!-- =========================
         FOOTER
    ========================== -->

    <footer class="footer">

        <!-- Brand -->
        <div class="footer-brand">

            <h2>KOPI<span>.</span></h2>

            <p>
                Nikmati beragam pilihan kopi, minuman
                non-kopi, serta cake dan pastry dengan
                cita rasa yang istimewa.
            </p>

        </div>


        <!-- Navigation -->
        <div class="footer-column footer-navigation">

            <h3>Navigasi</h3>

            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('menu') }}">Menu</a>
            <a href="{{ route('about') }}">About</a>

        </div>


        <!-- Services -->
        <div class="footer-column">

            <h3>Layanan</h3>

            <span>Dine In</span>
            <span>Takeaway</span>
            <span>Order Online</span>

        </div>


        <!-- Social Media -->
        <div class="footer-column footer-social">

            <h3>Sosial Media</h3>

            <!-- Instagram -->
            <a href="#" target="_blank" rel="noopener noreferrer">

                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="3" y="3" width="18" height="18" rx="5"/>
                    <circle cx="12" cy="12" r="4"/>
                    <circle class="social-dot" cx="18" cy="6" r="1"/>
                </svg>

                Instagram

            </a>


            <!-- TikTok -->
            <a href="#" target="_blank" rel="noopener noreferrer">

                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M16.6 3c.3 2.4 1.7 3.8 4.4 4v4c-1.7.1-3.2-.4-4.5-1.3v6.2c0 5.2-5.7 7.1-9.2 4.2-3.2-2.7-1.8-8.1 2.6-9.1.8-.2 1.6-.2 2.4 0v4.1c-2.1-.7-3.9.3-3.7 2 .2 1.7 3.1 2.2 4.1.5.2-.4.3-.9.3-1.4V3z"/>
                </svg>

                Tiktok

            </a>


            <!-- WhatsApp -->
            <a href="#" target="_blank" rel="noopener noreferrer">

                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M20.5 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20l1.2-4.7a8.5 8.5 0 1 1 16.3-3.8z"/>
                    <path d="M8.5 7.8c.2-.4.4-.4.7-.4h.5c.2 0 .4.1.5.4l.8 1.9c.1.3.1.5-.1.7l-.6.7c-.2.2-.2.4 0 .7.5.9 1.3 1.7 2.2 2.2.3.2.5.2.7 0l.8-.9c.2-.2.4-.3.7-.2l1.8.9c.3.1.4.3.4.5 0 .3-.2 1.3-.9 1.8-.7.5-1.5.7-2.3.5-1.1-.3-2.5-.9-4.1-2.4-1.4-1.3-2.3-2.9-2.6-4-.3-1.1.2-1.9.6-2.4z"/>
                </svg>

                Whatsapp

            </a>

        </div>


        <!-- Operating Hours -->
        <div class="footer-column footer-hours">

            <h3>Jam Operasional</h3>

            <span>SENIN - MINGGU</span>
            <span>08.00 - 22.00 WIB</span>
            <span>Jl. Veteran No.17 Jakarta Pusat</span>

        </div>

    </footer>


    <!-- =========================
         AI CHATBOT LAUNCHER
    ========================== -->

    <a href="{{ route('chatbot') }}" class="chatbot-launcher">

        <span>☕</span>
        <span>Chat AI</span>

    </a>


    @stack('scripts')

</body>
</html>
