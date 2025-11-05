<!--
Jose Manuel Ritiauw
41523010104
--!>

@extends('layouts.app')

@section('title', 'Artikel - INA KLUG')

@push('styles')
    <style>
                            body {
                                font-family: 'Ubuntu', sans-serif;
                            }

                            /* ===== Hero Section ===== */
                            .hero {
                                position: relative;
                                height: 550px;
                                background: url('/images/artikel.jpg') center 90%/cover no-repeat;
                                color: #fff;
                                display: flex;
                                align-items: center;
                                padding: 0 350px;
                                padding-top: 400px;
                            }

                            .hero::before {
                                content: '';
                                position: absolute;
                                top: 0;
                                left: 0;
                                width: 100%;
                                height: 100%;
                                background: linear-gradient(90deg, rgba(70, 7, 78, 0.85) 0%, rgba(0, 0, 0, 0.3) 50%, transparent 100%);
                                z-index: 1;
                            }

                            .hero-content {
                                position: relative;
                                z-index: 2;
                                max-width: 600px;
                            }

                            .hero .badge-tips {
                                display: inline-block;
                                background: transparent;
                                color: #fff;
                                padding: 0;
                                font-size: 1.7rem;
                                font-weight: 400;
                                letter-spacing: 1px;
                                margin-bottom: -10px;
                                text-transform: uppercase;
                            }

                            .hero h1 {
                                position: relative;
                                z-index: 2;
                                font-size: 2rem;
                                font-weight: 500;
                                line-height: 1.4;
                                margin: 0;
                                text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
                                text-transform: none;
                            }

                            /* ===== Artikel Section ===== */
                            .artikel-section {
                                background-color: #fff;
                                padding: 60px 0 80px;
                            }

                            /* ===== Article Grid ===== */
                            .article-grid {
                                max-width: 800px;
                                margin: 0 auto -60px;
                                padding: 0 20px;
                                display: flex;
                                justify-content: center;
                            }

                            .article-card {
                                background: transparent;
                                border-radius: 0;
                                overflow: visible;
                                margin-bottom: 30px;
                                transition: transform 0.3s ease;
                                max-width: 380px;
                            }

                            .article-card:hover {
                                transform: translateY(-5px);
                            }

                            .article-card img {
                                width: 100%;
                                height: auto;
                                aspect-ratio: 16/9;
                                object-fit: cover;
                                border-radius: 8px;
                                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                            }

                            .article-card .card-body {
                                padding: 15px 0 0 0;
                                background: transparent;
                            }

                            .article-card .card-title {
                                font-size: 0.95rem;
                                font-weight: 600;
                                color: #333;
                                margin: 0;
                                line-height: 1.5;
                                transition: color 0.3s ease;
                                text-align: center;
                                word-wrap: break-word;
                            }

                            .article-card:hover .card-title {
                                color: #46074E;
                            }

                            /* ===== Garis Pemisah ===== */
                            .artikel-divider {
                                width: 53%;
                                max-width: 1200px;
                                height: 1px;
                                background-color: #e0e0e0;
                                margin: 0px auto;
                            }

                            /* ===== Mitra Kami Section ===== */
                            .mitra-section {
                                padding: 60px 0;
                                background-color: #fff;
                                display: flex;
                                flex-direction: column;
                                align-items: center;
                            }

                            .mitra-title {
                                font-size: 22px;
                                color: #333;
                                margin-bottom: 40px;
                                font-weight: 400;
                                text-transform: capitalize;
                                letter-spacing: 0.5px;
                                text-align: left;
                                width: 100%;
                                max-width: 800px;
                            }

                            /* Container mitra */
                            .mitra-container {
                                display: flex;
                                flex-direction: column;
                                gap: 30px;
                                max-width: 800px;
                                width: 100%;
                            }

                            /* Setiap kartu mitra */
                            .mitra-card {
                                overflow: hidden;
                                margin-bottom: 20px;
                                transition: transform 0.3s ease;
                            }

                            .mitra-card:hover {
                                transform: translateX(5px);
                            }

                            /* Gambar di kiri */
                            .mitra-card img {
                                float: left;
                                width: 250px;
                                height: 120px;
                                object-fit: cover;
                                border-radius: 8px;
                                margin-right: 20px;
                                margin-bottom: 10px;
                                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                            }

                            /* Konten di kanan */
                            .mitra-content {
                                display: block;
                            }

                            .mitra-content .card-title {
                                font-size: 18px;
                                margin: 0 0 10px 0;
                                color: #222;
                                font-weight: 500;
                                line-height: 1.5;
                                transition: color 0.3s ease;
                            }

                            .mitra-card:hover .card-title {
                                color: #46074E;
                            }

                            .mitra-content .card-description {
                                font-size: 14px;
                                color: #666;
                                margin: 0;
                                line-height: 1.6;
                            }

                            /* ===== Pagination ===== */
                            .pagination-wrapper {
                                display: flex;
                                justify-content: center;
                                margin-top: 50px;
                                margin-bottom: 50px;
                            }

                            .pagination {
                                display: flex;
                                align-items: center;
                                gap: 10px;
                                list-style: none;
                                padding: 0;
                                margin: 0;
                            }

                            .pagination .page-item {
                                list-style: none;
                            }

                            .pagination .page-link {
                                width: 45px;
                                height: 45px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                border-radius: 50%;
                                background: #fff;
                                color: #666;
                                text-decoration: none;
                                font-weight: 500;
                                transition: all 0.3s ease;
                                border: 2px solid #e0e0e0;
                            }

                            .pagination .page-link:hover {
                                background: linear-gradient(90deg, rgba(70, 7, 78, 0.95) 0%, rgba(25, 123, 208, 0.8) 100%);
                                color: #fff;
                                border-color: transparent;
                                background-origin: border-box;
                            }

                            .pagination .page-item.active .page-link {
                                background: linear-gradient(90deg, rgba(70, 7, 78, 0.95) 0%, rgba(25, 123, 208, 0.8) 100%);
                                color: #fff;
                                border-color: transparent;
                                background-origin: border-box;
                            }

                            .pagination .arrow {
                                font-size: 1.2rem;
                                color: #666;
                            }

                            /* ===== Garis Pemisah ===== */
                            .section-divider {
                                width: 100%;
                                max-width: 100%;
                                height: 1px;
                                background-color: #e0e0e0;
                                margin: 0;
                            }

                            /* ===== Hubungi Kami Section ===== */
                            .hubungi-kami-title {
                                font-weight: 500;
                                color: #555;
                                font-size: 26px;
                                text-transform: capitalize;
                                letter-spacing: 0px;
                                margin-bottom: 23px;
                            }

                            .hubungi-kami-subtitle {
                                text-transform: capitalize;
                                font-weight: 500;
                                font-size: 20px;
                                letter-spacing: 0px;
                                color: #666;
                                margin-bottom: 25px;
                            }

                            .hubungi-kami-info p {
                                font-size: 16px;
                                font-weight: 400;
                                text-transform: capitalize;
                                color: #4A4A4A;
                                line-height: 22px;
                                margin-top: -20px;
                                padding: 0;
                                font-family: 'Ubuntu', sans-serif;
                                margin-bottom: -15px;
                                letter-spacing: 0px;
                            }

                            /* ===== Tombol LOKASI KAMI ===== */
                            .btn-gradient {
                                color: #fff;
                                border: 2px solid transparent;
                                border-radius: 30px;
                                padding: 15px 65px;
                                font-size: 17px;
                                font-weight: 400;
                                text-transform: uppercase;
                                text-decoration: none;
                                background: linear-gradient(90deg, rgba(70, 7, 78, 0.95) 0%, rgba(25, 123, 208, 0.8) 100%);
                                transition: all 0.3s ease;
                                background-clip: padding-box;
                            }   background-origin: border-box;
                            }

                            .btn-gradient span {
                                color: #fff;
                                transition: all 0.3s ease;
                            }

                            .btn-gradient:hover {
                                transform: translateY(-2px);
                                background-image: linear-gradient(white, white), linear-gradient(90deg, rgba(70, 7, 78, 0.95) 0%, rgba(25, 123, 208, 0.8) 100%);
                                background-clip: padding-box, border-box;
                                background-origin: border-box;
                            }

                            .btn-gradient:hover span {
                                color: transparent;
                                background-image: linear-gradient(90deg, rgba(70, 7, 78, 0.95) 0%, rgba(25, 123, 208, 0.8) 100%);
                                -webkit-background-clip: text;
                                background-clip: text;
                            }

                            /* ===== Tombol KIRIM PESAN ===== */
                            .btn-outline-gradient {
                                position: relative;
                                padding: 15px 50px;
                                font-weight: 400;
                                text-transform: uppercase;
                                font-size: 17px;
                                text-decoration: none;
                                border: 2px solid transparent;
                                border-radius: 50px;
                                background-image: linear-gradient(white, white), linear-gradient(90deg, #46074E, #197BD0);
                                background-clip: padding-box, border-box;
                                background-origin: border-box;
                                transition: all 0.3s ease;
                                display: inline-block;
                            }

                            .btn-outline-gradient span {
                                color: transparent;
                                background-image: linear-gradient(90deg, #46074E, #197BD0);
                                -webkit-background-clip: text;
                                background-clip: text;
                            }

                            .btn-outline-gradient:hover {
                                background-image: linear-gradient(90deg, #46074E, #197BD0);
                                transform: translateY(-2px);
                            }

                            .btn-outline-gradient:hover span {
                                background-image: none;
                                -webkit-background-clip: unset;
                                background-clip: unset;
                                color: #fff;
                            }

                            /* ===== RESPONSIVE ===== */
                            /* Desktop Large */
                            @media (max-width: 1400px) {
                                .hero {
                                    padding: 0 100px;
                                    padding-top: 80px;
                                }

                                .hero h1 {
                                    font-size: 1.9rem;
                                }

                                .mitra-section {
                                    padding: 60px 100px;
                                }
                            }

                            /* Desktop */
                            @media (max-width: 1200px) {
                                .hero {
                                    padding: 0 80px;
                                    padding-top: 80px;
                                }

                                .hero h1 {
                                    font-size: 1.8rem;
                                }

                                .mitra-section {
                                    padding: 60px 80px;
                                }
                            }

                            /* Tablet Landscape */
                            @media (max-width: 992px) {
                                .hero {
                                    height: 400px;
                                    padding: 0 60px;
                                    padding-top: 60px;
                                }

                                .hero h1 {
                                    font-size: 1.6rem;
                                }

                                .hero .badge-tips {
                                    font-size: 13px;
                                }

                                .artikel-section {
                                    padding: 50px 0 70px;
                                }

                                .mitra-section {
                                    padding: 50px 60px;
                                }

                                .mitra-title {
                                    font-size: 18px;
                                }

                                .mitra-card img {
                                    width: 120px;
                                    height: 120px;
                                }
                            }

                            /* Tablet Portrait */
                            @media (max-width: 768px) {
                                .hero {
                                    height: 320px;
                                    padding: 0 40px;
                                    padding-top: 50px;
                                }

                                .hero h1 {
                                    font-size: 1.4rem;
                                }

                                .hero .badge-tips {
                                    font-size: 12px;
                                    margin-bottom: 10px;
                                }

                                .artikel-section {
                                    padding: 40px 0 60px;
                                }

                                .article-card {
                                    margin-bottom: 25px;
                                }

                                .mitra-section {
                                    padding: 50px 40px;
                                }

                                .mitra-title {
                                    font-size: 17px;
                                    margin-bottom: 30px;
                                }

                                .mitra-card img {
                                    width: 100px;
                                    height: 100px;
                                }

                                .mitra-content .card-title {
                                    font-size: 15px;
                                }

                                .mitra-content .card-description {
                                    font-size: 13px;
                                }

                                .pagination .page-link {
                                    width: 40px;
                                    height: 40px;
                                }

                                .hubungi-kami-section {
                                    padding: 50px 0;
                                }

                                .hubungi-kami-title {
                                    font-size: 1.6rem;
                                }

                                .hubungi-kami-subtitle {
                                    font-size: 1.1rem;
                                }

                                .hubungi-kami-info p {
                                    font-size: 0.95rem;
                                }

                                .btn-gradient,
                                .btn-outline-gradient {
                                    padding: 13px 40px;
                                    font-size: 15px;
                                }
                            }

                            /* Mobile */
                            @media (max-width: 576px) {
                                .hero {
                                    height: 280px;
                                    padding: 0 25px;
                                    padding-top: 40px;
                                }

                                .hero h1 {
                                    font-size: 1.2rem;
                                }

                                .hero .badge-tips {
                                    font-size: 11px;
                                    margin-bottom: 8px;
                                }

                                .artikel-section {
                                    padding: 30px 0 50px;
                                }

                                .article-card {
                                    margin-bottom: 20px;
                                }

                                .article-card .card-title {
                                    font-size: 1rem;
                                }

                                .mitra-section {
                                    padding: 40px 25px;
                                }

                                .mitra-title {
                                    font-size: 16px;
                                    margin-bottom: 25px;
                                }

                                .mitra-card img {
                                    width: 100%;
                                    height: auto;
                                    float: none;
                                    margin-right: 0;
                                    margin-bottom: 15px;
                                }

                                .mitra-content .card-title {
                                    font-size: 14px;
                                }

                                .mitra-content .card-description {
                                    font-size: 12px;
                                }

                                .pagination .page-link {
                                    width: 38px;
                                    height: 38px;
                                    font-size: 14px;
                                }

                                .hubungi-kami-section {
                                    padding: 40px 0;
                                }

                                .hubungi-kami-title {
                                    font-size: 1.4rem;
                                }

                                .hubungi-kami-subtitle {
                                    font-size: 1rem;
                                }

                                .hubungi-kami-info p {
                                    font-size: 0.9rem;
                                    padding: 0 15px;
                                }

                                .btn-gradient,
                                .btn-outline-gradient {
                                    padding: 12px 35px;
                                    font-size: 14px;
                                    display: block;
                                    max-width: 280px;
                                    margin: 0 auto 15px;
                                }
                            }

                            /* Mobile Small */
                            @media (max-width: 425px) {
                                .hero {
                                    height: 250px;
                                    padding: 0 20px;
                                    padding-top: 35px;
                                }

                                .hero h1 {
                                    font-size: 1.1rem;
                                }

                                .btn-gradient,
                                .btn-outline-gradient {
                                    padding: 11px 30px;
                                    font-size: 13px;
                                }
                            }

                            /* Mobile Extra Small */
                            @media (max-width: 375px) {
                                .hero {
                                    height: 230px;
                                    padding: 0 15px;
                                    padding-top: 30px;
                                }

                                .hero h1 {
                                    font-size: 1rem;
                                }

                                .btn-gradient,
                                .btn-outline-gradient {
                                    padding: 10px 25px;
                                    font-size: 12px;
                                }
                            }
                        </style>
@endpush

@section('content')

                        <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <span class="badge-tips">TIPS</span>
            <h1>Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa</h1>
        </div>
    </section>

    <!-- Artikel Section -->
    <section class="artikel-section">
        <div class="container">
            <!-- Article Grid -->
            <div class="article-grid">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="article-card">
                            <img src="{{ asset('images/artikel2.png') }}" alt="Artikel">
                            <div class="card-body">
                                <h3 class="card-title">Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa
                                </h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="article-card">
                            <img src="{{ asset('images/mitra3.png') }}" alt="Artikel">
                            <div class="card-body">
                                <h3 class="card-title">Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mitra Kami Section -->
    <div class="artikel-divider"></div>
    <section class="mitra-section">
        <h2 class="mitra-title">Mitra Kami</h2>
        <div class="mitra-container">
            @foreach ([
            /* Urutan gambar diubah agar tidak sama dengan page 1 */
            ['image' => 'nurse2.jpg', 'title' => 'Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa', 'description' => 'Selasa, 18 Feb 2020 12:01 WIB'],
            ['image' => 'artikel4.jpg', 'title' => 'Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa', 'description' => 'Selasa, 18 Feb 2020 12:01 WIB'],
            ['image' => 'artikel2.jpg', 'title' => 'Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa', 'description' => 'Selasa, 18 Feb 2020 12:01 WIB'],
            ['image' => 'mitraa1.jpg', 'title' => 'Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa', 'description' => 'Selasa, 18 Feb 2020 12:01 WIB'],
            ['image' => 'artikel3.jpg', 'title' => 'Penting! Cara Mudah agar Bisa Kuliah di Luar Negeri dengan Beasiswa', 'description' => 'Selasa, 18 Feb 2020 12:01 WIB'],
        ] as $mitra)
                <div class="mitra-card">
                    <img src="{{ asset('images/' . $mitra['image']) }}" alt="{{ $mitra['title'] }}">
                    <div class="mitra-content">
                        <h4 class="card-title">{{ $mitra['title'] }}</h4>
                        <p class="card-description">{{ $mitra['description'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pagination-wrapper">
            <ul class="pagination">
                <li class="arrow"><a href="{{ url('/artikel') }}" style="text-decoration: none; color: #666;">←</a></li>
                <li class="page-item">
                    <a class="page-link" href="{{ url('/artikel') }}">1</a>
                </li>
                <li class="page-item active"> <a class="page-link" href="{{ url('/artikel?page=2') }}">2</a>
                </li>
                <li class="page-item">
                    <a class="page-link" href="{{ url('/artikel?page=3') }}">3</a>
                </li>
                <li class="page-item">
                    <a class="page-link" href="{{ url('/artikel?page=4') }}">4</a>
                </li>
                <li class="page-item">
                    <a class="page-link" href="{{ url('/artikel?page=5') }}">5</a>
                </li>
                <li class="arrow"><a href="{{ url('/artikel?page=3') }}" style="text-decoration: none; color: #666;">→</a>
                </li>
            </ul>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- Hubungi Kami -->
    <section class="text-center bg-white py-5">
        <div class="container">
            <h2 class="section-title hubungi-kami-title">Hubungi Kami</h2>
            <p class="hubungi-kami-subtitle">Kantor Pusat</p>
            <div class="hubungi-kami-info">
                <p>Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat <br> Phone: 085286754052</p>
            </div>
            <div class="d-flex justify-content-center gap-3 mt-5 flex-wrap">
                <a href="#" class="btn btn-gradient">
                    <span>LOKASI KAMI</span>
                </a>
                <a href="#" class="btn btn-outline-gradient">
                    <span>KIRIM PESAN</span>
                </a>
            </div>
        </div>
    </section>

@endsection
