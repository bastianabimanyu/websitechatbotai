@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
@endpush

@section('title', 'Menu - Brew & Bean')

@section('content')

@php
    $categories = [
        [
            'name' => 'Kopi',
            'description' => 'Racikan kopi pilihan dengan cita rasa yang kaya dan seimbang.',
            'image' => 'images/menu/image-coffee.jpg',
            'filter' => 'kopi'
        ],
        [
            'name' => 'Non-Kopi',
            'description' => 'Pilihan minuman segar dengan rasa yang beragam dan menyegarkan.',
            'image' => 'images/menu/image-noncoffee.jpg',
            'filter' => 'non-kopi'
        ],
        [
            'name' => 'Cake & Pastry',
            'description' => 'Pilihan cake dan pastry untuk menemani waktu santaimu.',
            'image' => 'images/menu/image-cakepastry.jpg',
            'filter' => 'cake-pastry'
        ],
    ];

    $products = [
        [
            'name' => 'Caffè Latte',
            'description' => 'Espresso dengan susu steamed creamy dan rasa yang seimbang.',
            'price' => 28000,
            'image' => 'cafe-latte.jpg',
            'category' => 'kopi',
            'badge' => 'Terlaris'
        ],
        [
            'name' => 'Iced Americano',
            'description' => 'Espresso klasik dengan sensasi segar yang ringan.',
            'price' => 24000,
            'image' => 'iced-americano.jpg',
            'category' => 'kopi',
            'badge' => 'Favorit'
        ],
        [
            'name' => 'Chocolate Cake',
            'description' => 'Kue cokelat lembut dengan rasa yang kaya dan legit.',
            'price' => 32000,
            'image' => 'chocolate-cake.png',
            'category' => 'cake-pastry',
            'badge' => ''
        ],
        [
            'name' => 'Butter Croissant',
            'description' => 'Croissant renyah dan buttery, cocok sebagai teman kopimu.',
            'price' => 18000,
            'image' => 'butter-croissant.jpg',
            'category' => 'cake-pastry',
            'badge' => ''
        ],
        [
            'name' => 'Caffè Latte',
            'description' => 'Espresso dengan susu steamed creamy dan rasa yang seimbang.',
            'price' => 28000,
            'image' => 'cafe-latte.jpg',
            'category' => 'kopi',
            'badge' => ''
        ],
        [
            'name' => 'Iced Americano',
            'description' => 'Espresso klasik dengan sensasi segar yang ringan.',
            'price' => 24000,
            'image' => 'iced-americano.jpg',
            'category' => 'non-kopi',
            'badge' => ''
        ],
        [
            'name' => 'Chocolate Cake',
            'description' => 'Kue cokelat lembut dengan rasa yang kaya dan legit.',
            'price' => 32000,
            'image' => 'chocolate-cake.png',
            'category' => 'non-kopi',
            'badge' => ''
        ],
        [
            'name' => 'Butter Croissant',
            'description' => 'Croissant renyah dan buttery, cocok sebagai teman kopimu.',
            'price' => 18000,
            'image' => 'butter-croissant.jpg',
            'category' => 'non-kopi',
            'badge' => ''
        ],
        [
            'name' => 'Chocolate Cake',
            'description' => 'Kue cokelat lembut dengan rasa yang kaya dan legit.',
            'price' => 32000,
            'image' => 'chocolate-cake.png',
            'category' => 'cake-pastry',
            'badge' => ''
        ],
        [
            'name' => 'Butter Croissant',
            'description' => 'Croissant renyah dan buttery, cocok sebagai teman kopimu.',
            'price' => 18000,
            'image' => 'butter-croissant.jpg',
            'category' => 'non-kopi',
            'badge' => ''
        ],
    ];
@endphp

<main class="menu-page">
    <!-- HERO -->
    <section class="menu-hero">
        <div class="menu-hero-overlay"></div>
        <div class="menu-hero-content">
            <div class="hero-decoration">
                <span></span>
                <svg viewBox="0 0 50 50" fill="none">
                    <path d="M25 8C14 5 8 15 13 27C17 38 31 43 37 33C44 21 35 11 25 8Z"
                        stroke="currentColor" stroke-width="2"/>
                    <path d="M15 13C24 20 29 29 34 38"
                        stroke="currentColor" stroke-width="2"/>
                </svg>
                <span></span>
            </div>

            <h1 class="judul-heromenu">Menu Kami</h1>

            <p>
                Nikmati beragam pilihan minuman kopi, minuman non-kopi,<br>
                serta cake dan pastry yang dibuat dengan bahan berkualitas
            </p>
        </div>
    </section>


    <!-- CATEGORY SECTION -->
    <section class="category-section">

        <div class="category-grid">

            @foreach ($categories as $category)
                <a href="#all-menu"
                   class="category-card"
                   data-category-link="{{ $category['filter'] }}">

                    <img
                        src="{{ asset($category['image']) }}"
                        alt="{{ $category['name'] }}"
                    >

                    <div class="category-overlay"></div>

                    <div class="category-content">
                        <h2>{{ $category['name'] }}</h2>
                        <p>{{ $category['description'] }}</p>
                    </div>

                </a>
            @endforeach

        </div>

    </section>


    <!-- ALL MENU -->
    <section class="all-menu-section" id="all-menu">

        <div class="menu-container">

            <div class="menu-section-heading">
                <h2>Semua Menu</h2>
            </div>


            <!-- FILTER -->
            <div class="menu-filter-row">

                <div class="menu-filters">

                    <button class="filter-btn active" data-filter="all">
                        Semua
                    </button>

                    <button class="filter-btn" data-filter="kopi">
                        Kopi
                    </button>

                    <button class="filter-btn" data-filter="non-kopi">
                        Non-Kopi
                    </button>

                    <button class="filter-btn" data-filter="cake-pastry">
                        Cake & Pastry
                    </button>

                </div>

                <span class="menu-total">
                    {{ count($products) }} pilihan menu
                </span>

            </div>


            <!-- PRODUCT GRID -->
            <div class="product-grid">

                @foreach ($products as $index => $product)

                    <article class="product-card"
                        data-category="{{ $product['category'] }}">

                        <div class="product-image">
                            @if ($product['badge'])
                                <span class="product-badge">
                                    {{ $product['badge'] }}
                                </span>
                            @endif

                            <img
                                src="{{ asset('images/menu/' . $product['image']) }}"
                                alt="{{ $product['name'] }}"
                                loading="lazy"
                                class="image-menu"
                            >
                        </div>


                        <div class="product-info">

                            <h3>{{ $product['name'] }}</h3>

                            <p>{{ $product['description'] }}</p>

                            <div class="product-bottom">

                                <strong>
                                    Rp {{ number_format($product['price'], 0, ',', '.') }}
                                </strong>

                                <div class="quantity-control">

                                    <button
                                        type="button"
                                        class="quantity-btn minus"
                                        aria-label="Kurangi jumlah"
                                        data-index="{{ $index }}"
                                    >−</button>

                                    <span class="quantity-value" id="quantity-{{ $index }}">
                                        0
                                    </span>

                                    <button
                                        type="button"
                                        class="quantity-btn plus"
                                        aria-label="Tambah jumlah"
                                        data-index="{{ $index }}"
                                    >+</button>

                                </div>

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        </div>

    </section>
</main>


<!-- MENU INTERACTION -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // FILTER MENU
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productCards = document.querySelectorAll('.product-card');
    const categoryLinks = document.querySelectorAll('[data-category-link]');

    function filterProducts(category) {

        filterButtons.forEach(button => {
            button.classList.toggle(
                'active',
                button.dataset.filter === category
            );
        });

        productCards.forEach(card => {
            const show = category === 'all' ||
                         card.dataset.category === category;

            card.classList.toggle('hidden', !show);
        });
    }

    filterButtons.forEach(button => {
        button.addEventListener('click', function () {
            filterProducts(this.dataset.filter);
        });
    });

    categoryLinks.forEach(link => {
        link.addEventListener('click', function () {
            filterProducts(this.dataset.categoryLink);
        });
    });


    // QUANTITY CONTROL
    let cartCount = 0;
    const quantities = {};

    document.querySelectorAll('.quantity-btn').forEach(button => {

        button.addEventListener('click', function () {

            const index = this.dataset.index;

            if (quantities[index] === undefined) {
                quantities[index] = 0;
            }

            if (this.classList.contains('plus')) {
                quantities[index]++;
                cartCount++;
            } else if (quantities[index] > 0) {
                quantities[index]--;
                cartCount--;
            }

            document.getElementById('quantity-' + index).textContent =
                quantities[index];

            document.getElementById('cart-count').textContent =
                cartCount;

        });

    });

});
</script>

@endsection