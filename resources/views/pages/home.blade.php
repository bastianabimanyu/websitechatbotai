@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('title', 'Home - Coffee Shop')

@section('content')

    <!-- HERO -->
    <section class="hero">
        <div class="hero-overlay"></div>

        <div class="hero-content">
            <h1>
                Beri Jeda, Istirahatlah<br>
                untuk Sejenak.
            </h1>

            <p>
                Luangkan waktu untuk diri sendiri, duduklah sejenak dan biarkan hangatnya secangkir kopi
                menenangkan pikiran sebelum beraktifitas kembali.
            </p>

            <a href="{{ route('menu') }}" class="hero-button">
                Jelajahi Menu
            </a>
        </div>
    </section>


    <!-- SERVICES -->
    <section class="services-section">
        <div class="services-wrapper">

            <div class="services-heading">
                <h2>Pilih Layanan</h2>
            </div>

            <div class="services-container">

                <!-- DINE IN -->
                <div class="service-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 48 48" fill="none" aria-hidden="true">
                            <path d="M6 19L24 7L42 19V42H6V19Z"/>
                            <path d="M4 19H44V27H4V19Z"/>
                            <path d="M16 42V29H32V42"/>
                            <path d="M17 19V27"/>
                            <path d="M31 19V27"/>
                            <path d="M17 27C17 23 20 21 24 21C28 21 31 23 31 27"/>
                        </svg>
                    </div>

                    <h3>Dine In</h3>

                    <p>
                        Pesan menu favoritmu dan nikmati
                        langsung di kafe.
                    </p>

                    <a href="{{ route('menu') }}" class="service-button">
                        Pesan Sekarang
                    </a>
                </div>


                <!-- TAKEAWAY -->
                <div class="service-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 48 48" fill="none" aria-hidden="true">
                            <path d="M12 7H36L33 42H15L12 7Z"/>
                            <path d="M12 7H36"/>
                            <path d="M14 17H34"/>
                            <path d="M15 25H33"/>
                        </svg>
                    </div>

                    <h3>Takeaway</h3>

                    <p>
                        Pesan dan ambil menu favoritmu
                        langsung di counter.
                    </p>

                    <a href="{{ route('menu') }}" class="service-button">
                        Pesan Sekarang
                    </a>
                </div>


                <!-- ORDER ONLINE -->
                <div class="service-card">
                    <div class="service-icon">
                        <svg viewBox="0 0 48 48" fill="none" aria-hidden="true">
                            <path d="M5 9H10L15 30H36L41 16H13"/>
                            <circle cx="19" cy="37" r="3"/>
                            <circle cx="34" cy="37" r="3"/>
                            <path d="M25 5V19"/>
                            <path d="M19 13L25 19L31 13"/>
                        </svg>
                    </div>

                    <h3>Order Online</h3>

                    <p>
                        Pesan menu favoritmu dan jadwalkan
                        pengambilan tanpa perlu antre.
                    </p>

                    <a href="{{ route('menu') }}" class="service-button">
                        Pesan Sekarang
                    </a>
                </div>

            </div>
        </div>
    </section>


    <!-- FAVORITE MENU -->
    <section class="favorite-menu">

        <div class="favorite-menu-header">
            <div>
                <h2>Menu Favorit</h2>
                <p>Pilihan menu yang paling disukai pelanggan kami.</p>
            </div>

            <a href="{{ route('menu') }}" class="view-all-button">
                Lihat Semua Menu <span>→</span>
            </a>
        </div>


        <div class="menu-container">

            <!-- PRODUCT 1 -->
            <article class="menu-card">
                <div class="menu-image">
                    <img src="{{ asset('images/menu/cafe-latte.jpg') }}" alt="Caffè Latte">
                    <span class="product-badge">Terlaris</span>
                </div>

                <div class="menu-info">
                    <h3>Caffè Latte</h3>
                    <p>Espresso dengan susu steamed creamy dan rasa yang seimbang.</p>

                    <div class="menu-bottom">
                        <strong>Rp 28.000</strong>

                        <div class="quantity-control">
                            <button type="button" aria-label="Kurangi jumlah">−</button>
                            <span>0</span>
                            <button type="button" aria-label="Tambah jumlah">+</button>
                        </div>
                    </div>
                </div>
            </article>


            <!-- PRODUCT 2 -->
            <article class="menu-card">
                <div class="menu-image">
                    <img src="{{ asset('images/menu/iced-americano.jpg') }}" alt="Iced Americano">
                    <span class="product-badge">Favorit</span>
                </div>

                <div class="menu-info">
                    <h3>Iced Americano</h3>
                    <p>Espresso klasik dengan sensasi segar yang ringan.</p>

                    <div class="menu-bottom">
                        <strong>Rp 24.000</strong>

                        <div class="quantity-control">
                            <button type="button" aria-label="Kurangi jumlah">−</button>
                            <span>0</span>
                            <button type="button" aria-label="Tambah jumlah">+</button>
                        </div>
                    </div>
                </div>
            </article>


            <!-- PRODUCT 3 -->
            <article class="menu-card">
                <div class="menu-image">
                    <img src="{{ asset('images/menu/chocolate-cake.png') }}" alt="Chocolate Cake">
                </div>

                <div class="menu-info">
                    <h3>Chocolate Cake</h3>
                    <p>Kue cokelat lembut dengan rasa yang kaya dan legit.</p>

                    <div class="menu-bottom">
                        <strong>Rp 32.000</strong>

                        <div class="quantity-control">
                            <button type="button" aria-label="Kurangi jumlah">−</button>
                            <span>0</span>
                            <button type="button" aria-label="Tambah jumlah">+</button>
                        </div>
                    </div>
                </div>
            </article>


            <!-- PRODUCT 4 -->
            <article class="menu-card">
                <div class="menu-image">
                    <img src="{{ asset('images/menu/butter-croissant.jpg') }}" alt="Butter Croissant">
                </div>

                <div class="menu-info">
                    <h3>Butter Croissant</h3>
                    <p>Croissant renyah dan buttery, cocok sebagai teman kopimu.</p>

                    <div class="menu-bottom">
                        <strong>Rp 18.000</strong>

                        <div class="quantity-control">
                            <button type="button" aria-label="Kurangi jumlah">−</button>
                            <span>0</span>
                            <button type="button" aria-label="Tambah jumlah">+</button>
                        </div>
                    </div>
                </div>
            </article>

        </div>
    </section>


    <!-- ABOUT PREVIEW -->
    <section class="about-preview">

        <div class="about-preview-image">
            <div class="about-decoration about-decoration-one"></div>
            <div class="about-decoration about-decoration-two"></div>

            <img
                src="{{ asset('images/about-coffee.jpg') }}"
                alt="Proses pembuatan kopi"
            >
        </div>


        <div class="about-preview-content">

            <span class="about-label">Tentang Kami</span>

            <h2>Lebih dari Sekadar Kopi</h2>

            <p>
                Kami adalah coffee shop yang menghadirkan kopi berkualitas,
                makanan lezat, dan suasana nyaman untuk bekerja, belajar,
                atau sekadar bersantai.
            </p>


            <div class="about-features">

                <div class="about-feature">
                    <svg viewBox="0 0 40 40" fill="none" aria-hidden="true">
                        <path d="M20 4C13 11 8 18 8 25C8 31 13 36 20 36C27 36 32 31 32 25C32 18 27 11 20 4Z"/>
                        <path d="M14 25C16 21 19 18 25 15"/>
                        <path d="M11 31L28 14"/>
                    </svg>
                    <span>Bijih Kopi<br>Berkualitas</span>
                </div>

                <div class="about-feature">
                    <svg viewBox="0 0 40 40" fill="none" aria-hidden="true">
                        <path d="M7 16H29V25C29 31 25 35 19 35H17C11 35 7 31 7 25V16Z"/>
                        <path d="M29 19H32C36 19 36 27 30 27"/>
                        <path d="M13 8C13 5 16 5 16 2"/>
                        <path d="M22 8C22 5 25 5 25 2"/>
                        <path d="M4 38H34"/>
                    </svg>
                    <span>Tempat<br>Nyaman</span>
                </div>

                <div class="about-feature">
                    <svg viewBox="0 0 40 40" fill="none" aria-hidden="true">
                        <circle cx="20" cy="11" r="6"/>
                        <circle cx="7" cy="17" r="4"/>
                        <circle cx="33" cy="17" r="4"/>
                        <path d="M9 35V30C9 24 13 21 20 21C27 21 31 24 31 30V35H9Z"/>
                        <path d="M2 34V29C2 25 4 23 8 23"/>
                        <path d="M38 34V29C38 25 36 23 32 23"/>
                    </svg>
                    <span>Ramah untuk<br>Semua</span>
                </div>

            </div>
        </div>

    </section>


    <!-- SPECIAL PACKAGE -->
    <section class="special-package">

        <div class="special-package-banner">

            <div class="special-package-content">

                <span class="special-package-badge">
                    <span>◇</span> Paket Spesial
                </span>

                <h2>Croissant + Caffè Latte</h2>

                <p>
                    Dua sajian favorit dalam satu paket istimewa
                    untuk membuat waktu santaimu semakin berkesan.
                </p>

                <a href="{{ route('menu') }}" class="special-package-button">
                    Pesan Sekarang
                </a>

            </div>

        </div>

    </section>

@endsection


@push('scripts')
<script>
    document.querySelectorAll('.quantity-control').forEach((control) => {
        const minusButton = control.querySelector('button:first-child');
        const plusButton = control.querySelector('button:last-child');
        const quantityText = control.querySelector('span');

        let quantity = 0;

        minusButton.addEventListener('click', () => {
            quantity = Math.max(0, quantity - 1);
            quantityText.textContent = quantity;
        });

        plusButton.addEventListener('click', () => {
            quantity++;
            quantityText.textContent = quantity;
        });
    });
</script>
@endpush