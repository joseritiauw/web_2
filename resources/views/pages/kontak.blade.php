@extends('layouts.app')

@section('title', 'Hubungi Kami - INA KLUG')

@push('styles')
    <style>
        body {
            font-family: 'Ubuntu', sans-serif;
        }

        /* ===== Hero Section ===== */
        .hero {
            position: relative;
            height: 460px;
            background: url('/images/becak.png') center center/cover no-repeat;
            color: #fff;
            display: flex;
            align-items: flex-end;
            padding: 0 140px 70px;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(70, 7, 78, 0.85) 0%, transparent 100%);
            z-index: 1;
        }

        .hero h1 {
            position: relative;
            z-index: 2;
            font-size: 2.5rem;
            font-weight: 500;
            text-transform: uppercase;
            text-shadow: 0 3px 8px rgba(0, 0, 0, 0.25);
        }

        /* ===== Contact Form Section ===== */
        .contact-section {
            background-color: #fff;
            padding-top: 80px;
            padding-bottom: 5px;
            padding-left: 0;
            padding-right: 0;
        }

        .contact-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 40px;
        }

        .section-title {
            font-size: 22px;
            font-weight: 400;
            color: #333;
            margin-bottom: 40px;
            margin-top: -30px;
            text-transform: uppercase;
            letter-spacing: 0px;
        }

        /* Form Styling */
        .contact-form {
            width: 100%;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .form-group-full {
            grid-column: 1 / -1;
            margin-bottom: 40px;
        }

        .form-group {
            position: relative;
        }

        .form-label {
            display: block;
            font-size: 14px;
            color: #666;
            margin-bottom: 8px;
            font-weight: 400;
        }

        .form-control {
            width: 100%;
            padding: 7px 15px;
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            color: #333;
            outline: none;
            transition: all 0.3s ease;
            font-family: 'Ubuntu', sans-serif;
        }

        .form-control::placeholder {
            color: #666;
            font-weight: 400;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #46074E;
            box-shadow: 0 0 0 2px rgba(70, 7, 78, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 140px;
            padding: 15px;
            border-radius: 8px;
        }

        .form-group-full {
            grid-column: 1 / -1;
            margin-bottom: 30px;
            position: relative;
        }

        /* Form Bottom Section */
        .form-bottom {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 30px;
            gap: 30px;
        }

        .form-divider {
            height: 1px;
            background-color: #e0e0e0;
            width: 110%;
            position: relative;
            left: 50%;
            transform: translateX(-50%);
            margin-bottom: 60px;
        }

        .section-divider {
            height: 1px;
            background-color: #e0e0e0;
            position: relative;
            width: calc(100vw - 15px);
            left: 50%;
            transform: translateX(-50%);
            margin: 60px 0;
        }

        /* reCAPTCHA Wrapper */
        .recaptcha-wrapper {
            flex-shrink: 0;
        }

        /* Submit Button */
        .btn-submit {
            position: relative;
            padding: 15px 50px;
            font-weight: 400;
            text-transform: uppercase;
            font-size: 15px;
            text-decoration: none;
            border: 1.5px solid transparent;
            border-radius: 50px;
            background-image: linear-gradient(white, white), linear-gradient(90deg, #46074E, #197BD0);
            background-clip: padding-box, border-box;
            background-origin: border-box;
            transition: all 0.3s ease;
            display: inline-block;
            cursor: pointer;
            letter-spacing: 0px;
        }

        .btn-submit span {
            color: transparent;
            background-image: linear-gradient(90deg, #46074E, #197BD0);
            -webkit-background-clip: text;
            background-clip: text;
        }

        .btn-submit:hover {
            background-image: linear-gradient(90deg, #46074E, #197BD0);
            transform: translateY(-2px);
        }

        .btn-submit:hover span {
            background-image: none;
            -webkit-background-clip: unset;
            background-clip: unset;
            color: #fff;
        }

        /* Form Status Message */
        .form-status {
            margin-top: 30px;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-size: 15px;
            display: none;
        }

        .form-status.show {
            display: block;
        }

        .form-status.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .form-status.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .form-status.loading {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        /* ===== Lokasi Kami Section ===== */
        .lokasi-title {
            font-size: 20px;
            font-weight: 400;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 0px;
            margin-bottom: 30px;
        }

        .lokasi-blok {
            margin-bottom: 25px;
        }

        .lokasi-sub-title {
            font-size: 17px;
            font-weight: 400;
            color: #222;
            margin-bottom: 10px;
        }

        .lokasi-text {
            font-size: 15px;
            color: #666;
            font-weight: 400;
            line-height: 1.6;
            margin: 0;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .hero {
                height: 300px;
                padding: 0 60px;
            }

            .section-divider {
                border: 0;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .contact-section {
                padding: 60px 0;
            }

            .section-divider {
                border: 0;
            }

            .form-row {
                gap: 30px;
                margin-bottom: 30px;
            }
        }

        @media (max-width: 768px) {
            .hero {
                height: 250px;
                padding: 0 40px;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .contact-container {
                padding: 0 30px;
            }

            .section-title {
                font-size: 22px;
                margin-bottom: 40px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .form-bottom {
                flex-direction: column;
                align-items: stretch;
                gap: 25px;
            }

            .recaptcha-wrapper {
                display: flex;
                justify-content: center;
            }

            .btn-submit {
                width: 100%;
                text-align: center;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .hero {
                height: 220px;
                padding: 0 25px;
            }

            .hero h1 {
                font-size: 1.6rem;
            }

            .contact-section {
                padding: 50px 0;
            }

            .contact-container {
                padding: 0 20px;
            }

            .section-title {
                font-size: 20px;
                margin-bottom: 35px;
            }

            .form-control {
                font-size: 14px;
                padding: 10px 0;
            }

            .btn-submit {
                padding: 13px 40px;
                font-size: 14px;
            }
        }

        @media (max-width: 425px) {
            .hero {
                height: 200px;
                padding: 0 20px;
            }

            .hero h1 {
                font-size: 1.4rem;
                letter-spacing: 1px;
            }
        }

        /* ===== RESPONSIVE ===== */

        /* Untuk layar ≤ 992px (Tablet Landscape) */
        @media (max-width: 992px) {
            .hero {
                height: 380px;
                padding: 0 80px 60px;
            }

            .hero h1 {
                font-size: 2.2rem;
            }

            .contact-section {
                padding-top: 60px;
            }

            .contact-container {
                max-width: 900px;
            }

            .form-row {
                gap: 30px;
                margin-bottom: 30px;
            }

            .lokasi-title {
                font-size: 19px;
            }

            .lokasi-sub-title {
                font-size: 16px;
            }

            /* Perbaiki divider agar tidak menabrak padding 40px */
            .section-divider {
                width: calc(100% + 80px);
                /* 100% + 40px padding kiri + 40px padding kanan */
                margin: 60px 0;
                border: 0;
            }
        }

        /* Untuk layar ≤ 768px (Tablet Portrait) */
        @media (max-width: 768px) {
            .hero {
                height: 320px;
                padding: 0 40px 50px;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .contact-section {
                padding-top: 50px;
            }

            .contact-container {
                padding: 0 30px;
                /* Ubah padding container */
            }

            .section-title {
                font-size: 20px;
                margin-bottom: 35px;
            }

            /* Ubah form jadi 1 kolom */
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
                /* Hapus gap grid */
            }

            .form-group {
                margin-bottom: 30px;
                /* Beri jarak antar input */
            }

            .form-group:last-child {
                margin-bottom: 0;
            }

            .form-row:last-of-type {
                margin-bottom: 0;
            }

            .form-group-full {
                margin-bottom: 30px;
            }

            /* Susun tombol & captcha ke bawah */
            .form-bottom {
                flex-direction: column;
                align-items: stretch;
                /* Buat tombol full width */
                gap: 25px;
                margin-top: 30px;
            }

            .recaptcha-wrapper {
                display: flex;
                justify-content: center;
                /* Tengahkan reCAPTCHA */
            }

            .btn-submit {
                width: 100%;
                text-align: center;
            }

            /* Reset divider agar tidak overflow di mobile */
            .form-divider,
            .section-divider {
                width: 100%;
                /* Buat divider 100% dari container (termasuk padding baru) */
                position: static;
                left: auto;
                transform: none;
                margin: 40px 0;
                /* Jarak atas/bawah */
                border: 0;
            }

            .section-divider {
                margin-bottom: 50px;
                /* Jarak khusus ke LOKASI KAMI */
            }
        }

        /* Untuk layar ≤ 576px (Mobile) */
        @media (max-width: 576px) {
            .hero {
                height: 280px;
                padding: 0 25px 40px;
            }

            .hero h1 {
                font-size: 1.6rem;
            }

            .contact-section {
                padding-top: 40px;
            }

            .contact-container {
                padding: 0 20px;
                /* Perkecil padding container */
            }

            .section-title {
                font-size: 18px;
                margin-top: -20px;
                margin-bottom: 30px;
            }

            .form-group {
                margin-bottom: 25px;
                /* Kurangi jarak input */
            }

            .form-control {
                font-size: 14px;
            }

            .btn-submit {
                padding: 13px 40px;
                font-size: 14px;
            }

            .lokasi-title {
                font-size: 18px;
                margin-bottom: 25px;
            }

            .lokasi-sub-title {
                font-size: 16px;
            }

            .lokasi-text {
                font-size: 14px;
            }

            /* Reset divider lagi untuk padding 20px */
            .form-divider,
            .section-divider {
                width: 100%;
                position: static;
                left: auto;
                transform: none;
            }
        }

        /* Untuk layar ≤ 425px (Small Mobile) */
        @media (max-width: 425px) {
            .hero {
                height: 240px;
            }

            .hero h1 {
                font-size: 1.4rem;
            }

            /* Kecilkan reCAPTCHA agar muat */
            .g-recaptcha {
                transform: scale(0.9);
                transform-origin: center;
            }
        }

        /* Untuk layar ≤ 375px (Extra Small Mobile) */
        @media (max-width: 375px) {

            /* Perkecil reCAPTCHA lebih lanjut */
            .g-recaptcha {
                transform: scale(0.8);
                transform-origin: center;
            }
        }
    </style>
@endpush

@section('content')

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Hubungi Kami</h1>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="contact-section">
        <div class="contact-container">
            <h2 class="section-title">Kirim Pesan</h2>

            <form id="contact-form" class="contact-form">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label for="nama" class="form-label">Nama*</label>
                        <input type="text" id="nama" name="nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="email" class="form-label">Email*</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="organisasi" class="form-label">Perusahaan/Organisasi</label>
                        <input type="text" id="organisasi" name="organisasi" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="telepon" class="form-label">Telepon</label>
                        <input type="tel" id="telepon" name="telepon" class="form-control">
                    </div>
                </div>

                <div class="form-group-full">
                    <label for="pesan" class="form-label">Isi Pesan*</label>
                    <textarea id="pesan" name="pesan" class="form-control" required placeholder="Isi Pesan*"></textarea>
                </div>

                <hr class="form-divider">

                <div class="form-bottom">
                    <div class="recaptcha-wrapper">
                        <div class="g-recaptcha" data-sitekey="6LfayQAsAAAAAP9E5-sciBWCV0crBuqDwggVbUQb"></div>
                    </div>
                    <button type="submit" class="btn-submit">
                        <span>Kirim Pesan</span>
                    </button>
                </div>

                <div id="form-status" class="form-status"></div>

            </form>

            <hr class="section-divider">

            <div class="lokasi-section">
                <h3 class="lokasi-title">LOKASI KAMI</h3>

                <div class="lokasi-blok">
                    <h4 class="lokasi-sub-title">Kantor Pusat</h4>
                    <p class="lokasi-text">
                        Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat<br>
                        Phone: (6285) 286754052 - Fax: (6285) 286754052<br>
                        Hotline: +6285286754052 / +6285286754052
                    </p>
                </div>

                <div class="lokasi-blok">
                    <h4 class="lokasi-sub-title">Kantor Cabang</h4>
                    <p class="lokasi-text">
                        Gedung Ir. H. M. Suseno - Jl. R.P Soeroso No.6, Menteng, Jakarta Pusat<br>
                        Phone: (6285) 286754052 - Fax: (6285) 286754052<br>
                        Hotline: +6285286754052 / +6285286754052
                    </p>
                </div>
            </div>

        </div>

    </section>
    </div>
    </section>

@endsection

@push('scripts')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const contactForm = document.getElementById("contact-form");
            const formStatus = document.getElementById("form-status");

            if (contactForm) {
                contactForm.addEventListener("submit", async function(e) {
                    e.preventDefault();

                    // Reset status classes
                    formStatus.className = "form-status show loading";
                    formStatus.innerHTML = "Mengirim pesan...";

                    const formData = new FormData(contactForm);

                    try {
                        const response = await fetch("{{ route('kontak.submit') }}", {
                            method: "POST",
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').getAttribute("content"),
                                "Accept": "application/json",
                            },
                            body: formData,
                        });

                        const result = await response.json();

                        if (response.ok) {
                            formStatus.className = "form-status show success";
                            formStatus.innerHTML = result.message || "Pesan berhasil dikirim!";
                            contactForm.reset();
                            if (typeof grecaptcha !== 'undefined') {
                                grecaptcha.reset();
                            }
                        } else {
                            formStatus.className = "form-status show error";
                            formStatus.innerHTML = result.message ||
                                "Terjadi kesalahan. Silakan coba lagi.";
                            if (typeof grecaptcha !== 'undefined') {
                                grecaptcha.reset();
                            }
                        }
                    } catch (error) {
                        formStatus.className = "form-status show error";
                        formStatus.innerHTML = "Terjadi kesalahan jaringan. Silakan coba lagi nanti.";
                        console.error('Error:', error);
                    }
                });
            }
        });
    </script>
@endpush
