
@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('title', 'About Us - Brew & Bean')

@section('content')

<div class="about-page">

    <!-- HERO SECTION -->
    <section class="about-hero">
        <div class="about-hero__content">

            <span class="about-pill">OUR STORY</span>

            <h1>
                More Than Just Coffee,<br>
                It's a Place to Connect.
            </h1>

            <p>
                Brew & Bean hadir sebagai tempat untuk menikmati kopi berkualitas,
                menciptakan cerita, dan menemukan kenyamanan dalam setiap kunjungan.
            </p>

            <a href="{{ route('menu') }}" class="about-button about-button--light">
                Explore Our Menu
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>

        </div>
    </section>


    <!-- OUR STORY SECTION -->
    <section class="about-story">

        <div class="about-story__image-wrap">
            <img
                src="{{ asset('images/image-aboutus2.png') }}"
                alt="Suasana dan proses pembuatan kopi di Brew & Bean"
            >
        </div>

        <div class="about-story__content">

            <span class="section-eyebrow">ABOUT BREW & BEAN</span>

            <h2>
                A Little Coffee,<br>
                A Lot of Happiness.
            </h2>

            <p>
                Brew & Bean merupakan coffee shop yang menghadirkan pengalaman
                menikmati kopi dengan suasana hangat dan nyaman.
            </p>

            <p>
                Kami percaya bahwa secangkir kopi bukan hanya tentang rasa,
                tetapi juga tentang momen. Mulai dari mengawali hari,
                menyelesaikan pekerjaan, bertemu teman, hingga menikmati
                waktu untuk diri sendiri.
            </p>

            <p>
                Dengan pilihan minuman dan makanan yang beragam, kami ingin
                menjadikan setiap kunjungan sebagai pengalaman yang
                menyenangkan.
            </p>

            <div class="story-highlights">

                <span>
                    <i class="fa-solid fa-mug-hot" aria-hidden="true"></i>
                    Biji Kopi Berkualitas
                </span>

                <span>
                    <i class="fa-solid fa-heart" aria-hidden="true"></i>
                    Dibuat dengan Sepenuh Hati
                </span>

                <span>
                    <i class="fa-solid fa-leaf" aria-hidden="true"></i>
                    Bahan Pilihan
                </span>

            </div>

        </div>

    </section>


    <!-- OUR HISTORY SECTION -->
    <section class="about-history">

        <div class="section-heading section-heading--left">

            <span class="section-eyebrow">OUR JOURNEY</span>

            <h2>Our Coffee Journey</h2>

            <p>
                Perjalanan Brew & Bean dibangun dari kecintaan terhadap kopi
                dan keinginan menghadirkan tempat yang nyaman bagi semua orang.
            </p>

        </div>

        <div class="history-grid">

            <article class="history-card">
                <span class="history-year">2022</span>
                <h3>The Beginning</h3>
                <p>
                    Ide Brew & Bean dimulai dari kecintaan terhadap kopi
                    dan budaya menikmati secangkir kopi.
                </p>
            </article>

            <article class="history-card">
                <span class="history-year">2023</span>
                <h3>First Experience</h3>
                <p>
                    Mengembangkan konsep coffee shop dengan suasana
                    hangat dan pilihan menu yang beragam.
                </p>
            </article>

            <article class="history-card">
                <span class="history-year">2024</span>
                <h3>Growing Together</h3>
                <p>
                    Terus meningkatkan kualitas pelayanan dan pengalaman
                    pelanggan dalam menikmati kopi.
                </p>
            </article>

            <article class="history-card">
                <span class="history-year">2025</span>
                <h3>Better Every Day</h3>
                <p>
                    Menghadirkan pengalaman yang lebih baik melalui
                    inovasi menu dan pelayanan.
                </p>
            </article>

        </div>

    </section>


    <!-- OUR VALUES SECTION -->
    <section class="about-values">

        <div class="section-heading">

            <span class="section-eyebrow">WHAT WE BELIEVE</span>

            <h2>Our Values</h2>

            <p>
                Hal-hal sederhana yang menjadi bagian dari setiap pengalaman
                bersama Brew & Bean.
            </p>

        </div>

        <div class="values-grid">

            <article class="value-card">

                <i class="fa-solid fa-seedling value-icon" aria-hidden="true"></i>

                <h3>Quality First</h3>

                <p>
                    Mengutamakan kualitas bahan dan rasa untuk menghadirkan
                    pengalaman menikmati kopi yang menyenangkan.
                </p>

            </article>

            <article class="value-card">

                <i class="fa-solid fa-heart value-icon" aria-hidden="true"></i>

                <h3>Made with Love</h3>

                <p>
                    Setiap sajian dibuat dengan perhatian dan sepenuh hati
                    untuk memberikan pengalaman terbaik.
                </p>

            </article>

            <article class="value-card">

                <i class="fa-solid fa-people-group value-icon" aria-hidden="true"></i>

                <h3>Warm Hospitality</h3>

                <p>
                    Menciptakan suasana ramah dan nyaman agar setiap
                    pengunjung merasa diterima.
                </p>

            </article>

        </div>

    </section>


    <!-- OUR TEAM SECTION -->
    <section class="about-team">

        <div class="section-heading">

            <span class="section-eyebrow">THE PEOPLE BEHIND US</span>

            <h2>Meet Our Team</h2>

            <p>
                Orang-orang yang berkontribusi dalam menghadirkan
                pengalaman terbaik di Brew & Bean.
            </p>

        </div>

        <div class="team-grid">

            <article class="team-card">

                <img
                    src="{{ asset('images/image-people1.jpg') }}"
                    alt="Coffee Shop Manager"
                >

                <div class="team-card__body">
                    <h3>Alex Morgan</h3>
                    <span>Store Manager</span>
                    <p>
                        Bertanggung jawab menjaga kualitas operasional
                        dan pengalaman pelanggan.
                    </p>
                </div>

            </article>

            <article class="team-card">

                <img
                    src="{{ asset('images/image-people2.jpg') }}"
                    alt="Head Barista"
                >

                <div class="team-card__body">
                    <h3>Daniel Carter</h3>
                    <span>Head Barista</span>
                    <p>
                        Menghadirkan racikan kopi dengan cita rasa
                        dan kualitas yang konsisten.
                    </p>
                </div>

            </article>

            <article class="team-card">

                <img
                    src="{{ asset('images/image-people3.jpg') }}"
                    alt="Coffee Shop Staff"
                >

                <div class="team-card__body">
                    <h3>Sophia Williams</h3>
                    <span>Customer Service</span>
                    <p>
                        Membantu memberikan pelayanan yang ramah
                        dan pengalaman nyaman bagi pelanggan.
                    </p>
                </div>

            </article>

        </div>


        <!-- VISIT US SECTION -->
        <div class="visit-card">

            <div class="visit-card__content">

                <span class="visit-label">
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    COME AND VISIT US
                </span>

                <h2>Your Next Coffee Moment Starts Here.</h2>

                <p>
                    Luangkan waktu sejenak, nikmati kopi favoritmu,
                    dan rasakan suasana hangat bersama Brew & Bean.
                </p>

                <div class="visit-meta">

                    <span>
                        <i class="fa-solid fa-mug-hot" aria-hidden="true"></i>
                        Fresh Coffee
                    </span>

                    <span>
                        <i class="fa-solid fa-wifi" aria-hidden="true"></i>
                        Comfortable Space
                    </span>

                </div>

                <a href="{{ route('menu') }}" class="about-button about-button--dark">
                    Discover Our Menu
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>

            </div>

            <div class="visit-card__image">

                <img
                    src="{{ asset('images/special-package.jpg') }}"
                    alt="Bagian depan kedai Brew & Bean"
                >

            </div>

        </div>

    </section>

</div>

@endsection
