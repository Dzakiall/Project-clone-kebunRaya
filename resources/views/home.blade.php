@extends('templates.layouts')

@section('content')
    {{-- HERO SECTION --}}
    <section class="position-relative" style="height: 100vh; overflow: hidden;">
        <video autoplay muted loop playsinline class="bg-video w-100" style="object-fit: cover; height: 100vh;">
            <source src="{{ asset('videos/kebunRaya.mp4') }}" type="video/mp4">
        </video>

        {{-- Overlay gelap agar teks lebih jelas --}}
        <div class="position-absolute top-0 start-0 w-100 h-100"
             style="background: rgba(0, 0, 0, 0.45);"></div>

        <div class="position-absolute top-50 start-50 translate-middle text-center text-white px-3">
            <h1 class="fw-bold display-4 mb-3 animate__animated animate__fadeInDown shadow-text">
                Selamat Datang di Kebun Raya Indonesia 🌿
            </h1>
            <p class="fs-5 mb-4 animate__animated animate__fadeInUp shadow-text">
                Jelajahi keindahan alam dan ragam tumbuhan nusantara
            </p>

            <form class="search-bar mx-auto d-flex justify-content-center animate__animated animate__fadeInUp"
                  style="max-width: 500px;">
                <input type="text" class="form-control rounded-start-pill px-3"
                       placeholder="Cari Tumbuhan..." name="search">
                <button type="submit" class="btn btn-success rounded-end-pill px-4">Cari</button>
            </form>
        </div>
    </section>

    {{-- SECTION KEBUN RAYA --}}
    <section class="container text-dark text-center py-5" style="margin-top: 80px;">
        <h1 class="fw-bold mb-5 text-success">Kebun Raya Indonesia</h1>

        <div class="row justify-content-center">
            @php
                $kebun = [
                    ['nama' => 'Kebun Raya Bogor', 'img' => 'images/bogor.webp', 'desc' => 'Taman botani tertua di Asia Tenggara dengan ribuan koleksi tumbuhan.'],
                    ['nama' => 'Kebun Raya Cibodas', 'img' => 'images/cibodas.webp', 'desc' => 'Terletak di kaki Gunung Gede, menghadirkan suasana pegunungan yang sejuk.'],
                    ['nama' => 'Kebun Raya Purwodadi', 'img' => 'images/purwodadi.jpg', 'desc' => 'Fokus pada tanaman dataran rendah dan kering di Jawa Timur.'],
                    ['nama' => 'Kebun Raya Bali', 'img' => 'images/bali.jpg', 'desc' => 'Kebun raya tropis yang memadukan keindahan budaya dan alam Pulau Dewata.'],
                ];
            @endphp

            @foreach ($kebun as $item)
                <div class="col-12 col-sm-6 col-md-3 mb-4">
                    <div class="card shadow border-0 rounded-4 overflow-hidden h-100 hover-card">
                        <img src="{{ asset($item['img']) }}" class="card-img-top"
                             alt="{{ $item['nama'] }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="fw-bold text-success">{{ $item['nama'] }}</h5>
                            <p class="text-muted small">{{ $item['desc'] }}</p>
                            <a href="#" class="btn btn-outline-success btn-sm mt-2 rounded-pill">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- SECTION 5 PILAR KEBUN RAYA --}}
    <section class="container py-5 my-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold text-success display-4 mb-3">5 Pilar Kebun Raya</h1>
            <p class="fs-5 text-muted max-w-3xl mx-auto">
                Kebun Raya memiliki peran multifungsi yang mencakup konservasi, pendidikan, penelitian, wisata alam, dan jasa lingkungan untuk keseimbangan ekosistem dan kesejahteraan masyarakat.
            </p>
        </div>

        <div class="row g-4">
            <!-- Pilar 1: Konservasi -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-card conservation-card">
                    <div class="card-header conservation-bg text-white py-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-wrapper bg-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-seedling text-success fs-5"></i>
                            </div>
                            <h5 class="card-title mb-0 fw-bold">Konservasi</h5>
                        </div>
                    </div>
                    <div class="card-body py-4">
                        <p class="card-text">
                            Mengonservasi keanekaragaman jenis tumbuhan secara ex-situ (konservasi di luar habitat alami) sebagai koleksi nyata yang bernilai ilmiah tinggi, pengembangan, pelestarian, pemanfaatan secara berkelanjutan, serta menjalankan peran penting dalam penyelamatan jenis-jenis tumbuhan terancam kepunahan serta pemulihan lahan-lahan terdegradasi.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Pilar 2: Wisata Alam -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-card tourism-card">
                    <div class="card-header tourism-bg text-white py-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-wrapper bg-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-tree text-success fs-5"></i>
                            </div>
                            <h5 class="card-title mb-0 fw-bold">Wisata Alam</h5>
                        </div>
                    </div>
                    <div class="card-body py-4">
                        <p class="card-text">
                            Menyelenggarakan wisata alam yang memiliki muatan ilmu pengetahuan, sekaligus menyegarkan dan inspiratif untuk mendukung kehidupan sosial kemasyarakatan yang lebih baik.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Pilar 3: Jasa Lingkungan -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-card environment-card">
                    <div class="card-header environment-bg text-white py-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-wrapper bg-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-leaf text-success fs-5"></i>
                            </div>
                            <h5 class="card-title mb-0 fw-bold">Jasa Lingkungan</h5>
                        </div>
                    </div>
                    <div class="card-body py-4">
                        <p class="card-text">
                            Memberikan dampak ekologis bagi peningkatan kualitas lingkungan yang meliputi iklim mikro, keanekaragaman hayati, penyerapan karbon dan keindahan landscape.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Pilar 4: Edukasi -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-card education-card">
                    <div class="card-header education-bg text-white py-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-wrapper bg-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-graduation-cap text-success fs-5"></i>
                            </div>
                            <h5 class="card-title mb-0 fw-bold">Edukasi</h5>
                        </div>
                    </div>
                    <div class="card-body py-4">
                        <p class="card-text">
                            Menyajikan informasi yang bermutu bagi pengunjung untuk meningkatkan pengetahuan di bidang botani, konservasi, lingkungan dan pemanfaatan tumbuhan, serta untuk meningkatkan kesadaran, kepedulian, penghargaan dan komitmen masyarakat terhadap pelestarian tumbuhan.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Pilar 5: Penelitian -->
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-card research-card">
                    <div class="card-header research-bg text-white py-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-wrapper bg-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-flask text-success fs-5"></i>
                            </div>
                            <h5 class="card-title mb-0 fw-bold">Penelitian</h5>
                        </div>
                    </div>
                    <div class="card-body py-4">
                        <p class="card-text">
                            Melaksanakan dan memfasilitasi berbagai kegiatan penelitian dan pengembangan di bidang konservasi, domestikasi dan reintroduksi tumbuhan serta botani ekonomi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PARALLAX SECTION --}}
    <section class="parallax d-flex align-items-center text-center text-black position-relative"
        style="background-image: url('{{ asset('images/nature-bg.jpg') }}');
               background-attachment: fixed;
               background-size: cover;
               background-position: center;
               height: 60vh;">

        {{-- Overlay gradient --}}
        <div class="position-absolute top-0 start-0 w-100 h-100"
             style="background: linear-gradient(to bottom, rgba(255,255,255,0.4), rgba(255,255,255,0.8));"></div>

        <div class="container position-relative">
            <h2 class="fw-bold display-5 animate__animated animate__fadeInUp" style="color: #000;">
                Menjaga Alam, Menjaga Kehidupan
            </h2>
            <p class="fs-5 mt-3 animate__animated animate__fadeInUp" style="color: #000;">
                Mari bersama melestarikan kekayaan flora Indonesia untuk generasi masa depan 🌱
            </p>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="bg-dark text-white pt-5 pb-4">
        <div class="container">
            <div class="row">
                <!-- Logo dan Deskripsi -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="fw-bold text-success mb-3">
                        <i class="fas fa-leaf me-2"></i>Kebun Raya Indonesia
                    </h5>
                    <p class="text-light">
                        Menjaga dan melestarikan keanekaragaman hayati Indonesia melalui konservasi, penelitian, pendidikan, dan wisata alam yang berkelanjutan.
                    </p>
                    <div class="social-links mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.instagram.com/kebunraya_id/" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Link Cepat -->
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="fw-bold text-success mb-3">Link Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none">Beranda</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none">Tentang Kami</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none">Koleksi Tumbuhan</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none">Kegiatan</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none">Kontak</a></li>
                    </ul>
                </div>

                <!-- Kebun Raya -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="fw-bold text-success mb-3">Kebun Raya</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none">Kebun Raya Bogor</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none">Kebun Raya Cibodas</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none">Kebun Raya Purwodadi</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none">Kebun Raya Bali</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none">Kebun Raya Eka Karya</a></li>
                    </ul>
                </div>

                <!-- Kontak -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="fw-bold text-success mb-3">Kontak Kami</h5>
                    <ul class="list-unstyled text-light">
                        <li class="mb-3">
                            <i class="fas fa-map-marker-alt me-2 text-success"></i>
                            Jl. Kebun Raya No. 1, Bogor 16122
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-phone me-2 text-success"></i>
                            (021) 1234-5678
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-envelope me-2 text-success"></i>
                            info@kebunraya.id
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-clock me-2 text-success"></i>
                            Buka: 08.00 - 17.00 WIB
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="bg-success my-4">

            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; 2024 Kebun Raya Indonesia. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item"><a href="#" class="text-light text-decoration-none">Privacy Policy</a></li>
                        <li class="list-inline-item mx-2">|</li>
                        <li class="list-inline-item"><a href="#" class="text-light text-decoration-none">Terms of Service</a></li>
                        <li class="list-inline-item mx-2">|</li>
                        <li class="list-inline-item"><a href="#" class="text-light text-decoration-none">Sitemap</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
@endsection

@push('styles')
<style>
    .hover-card {
        transition: all 0.3s ease;
    }
    .hover-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
    }

    .shadow-text {
        text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
    }

    .search-bar input {
        border: none;
        outline: none;
    }

    .search-bar button {
        border: none;
    }

    /* Parallax Responsiveness */
    @media (max-width: 768px) {
        .parallax {
            background-attachment: scroll;
            height: 40vh;
        }
    }

    /* 5 Pilar Styles */
    .max-w-3xl {
        max-width: 800px;
    }

    /* Warna untuk setiap pilar */
    .conservation-bg {
        background: linear-gradient(135deg, #2c5530, #4a7c59);
    }

    .tourism-bg {
        background: linear-gradient(135deg, #4a7c59, #7d9f6f);
    }

    .environment-bg {
        background: linear-gradient(135deg, #7d9f6f, #a8c686);
    }

    .education-bg {
        background: linear-gradient(135deg, #a8c686, #c9d897);
    }

    .research-bg {
        background: linear-gradient(135deg, #c9d897, #e4e8c9);
        color: #2c5530 !important;
    }

    .research-bg h5 {
        color: #2c5530 !important;
    }

    .icon-wrapper {
        transition: transform 0.3s ease;
    }

    .hover-card:hover .icon-wrapper {
        transform: scale(1.1);
    }

    .card-header {
        border-bottom: none;
    }

    /* Footer Styles */
    .social-links a {
        transition: color 0.3s ease;
    }

    .social-links a:hover {
        color: #4a7c59 !important;
    }

    footer a {
        transition: color 0.3s ease;
    }

    footer a:hover {
        color: #4a7c59 !important;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .display-4 {
            font-size: 2rem;
        }

        .card-header .d-flex {
            flex-direction: column;
            text-align: center;
        }

        .icon-wrapper {
            margin-bottom: 10px;
            margin-right: 0 !important;
        }

        footer .text-md-start,
        footer .text-md-end {
            text-align: center !important;
        }

        footer .list-inline {
            justify-content: center;
        }
    }
</style>
@endpush

@push('scripts')
<!-- Font Awesome untuk ikon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
@endpush
