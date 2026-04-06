<!DOCTYPE html>
<html lang="id">
<head>
    <title>News Crypto</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa; /* Background abu-abu muda */
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        /* Tombol Hijau Neon Khas Referensi */
        .btn-crypto {
            background-color: #4ade80; /* Hijau Neon */
            color: #fff;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-crypto:hover {
            background-color: #22c55e;
            color: #fff;
        }

        /* Search Bar */
        .search-container {
            position: relative;
            margin-bottom: 20px;
        }
        .search-input {
            width: 100%;
            padding: 12px 20px;
            border-radius: 50px;
            border: 1px solid #ddd;
            background: #fff;
            padding-left: 45px;
        }
        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }

        /* Sidebar Kiri */
        .sidebar-left {
            background: #fff;
            height: 100vh;
            position: sticky;
            top: 0;
            padding: 20px;
            border-right: 1px solid #eee;
        }
        .nav-item-custom {
            padding: 10px 15px;
            border-radius: 8px;
            color: #555;
            text-decoration: none;
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        .nav-item-custom:hover, .nav-item-custom.active {
            background-color: #f0fdf4; /* Hijau sangat muda */
            color: #22c55e;
        }

        /* Card Berita */
        .news-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            transition: transform 0.3s;
            background: #fff;
            margin-bottom: 25px;
            height: 100%;
        }
        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .news-img-wrapper {
            height: 200px;
            overflow: hidden;
        }
        .news-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .news-body {
            padding: 20px;
        }
        .news-title {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        .news-meta {
            font-size: 0.8rem;
            color: #888;
            margin-bottom: 15px;
        }
        
        /* Filter Tags (Pills) */
        .tag-pill {
            padding: 5px 15px;
            border-radius: 20px;
            border: 1px solid #ddd;
            background: #fff;
            font-size: 0.85rem;
            color: #666;
            margin-right: 5px;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 10px;
        }
        .tag-pill.active {
            background-color: #4ade80;
            color: white;
            border-color: #4ade80;
        }

        /* Right Sidebar */
        .right-sidebar h5 {
            font-weight: 700;
            margin-bottom: 20px;
        }
        .trending-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            text-decoration: none;
            color: #333;
        }
        .trending-item:hover h6 {
            color: #22c55e;
        }
        .trending-img {
            width: 80px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            margin-right: 10px;
        }

        /* Responsive Fix */
        @media (max-width: 991px) {
            .sidebar-left {
                height: auto;
                position: relative;
                border-right: none;
                border-bottom: 1px solid #eee;
            }
        }
        
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
        <div class="col-lg-2 d-none d-lg-block sidebar-left">
            <div class="mb-4 text-center">
                <h3 class="fw-bold">NC <span style="color: #4ade80;">■</span></h3>
            </div>

            <h6 class="text-muted text-uppercase small fw-bold mt-4 mb-3">Welcome News Crypto</h6>
            <a href="#" class="nav-item-custom active"><i class="fas fa-newspaper me-2"></i> News</a>
            <a href="#" class="nav-item-custom"><i class="fas fa-chart-line me-2"></i> Trending</a>
            <a href="#" class="nav-item-custom"><i class="fas fa-microchip me-2"></i> Technology</a>
            
            <div class="mt-auto pt-5">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small text-muted">Dark Mode</span>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7 py-4 px-lg-5">
            
            <nav class="navbar navbar-light d-lg-none mb-3">
                <span class="navbar-brand mb-0 h1 fw-bold">CW News</span>
                <button class="btn btn-outline-dark" type="button" data-bs-toggle="collapse" data-bs-target="#mobileMenu">
                    <i class="fas fa-bars"></i>
                </button>
            </nav>

            <div class="search-container">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Cari berita, topik, atau penulis...">
            </div>

            <div class="mb-4 overflow-auto text-nowrap pb-2">
                <a href="#" class="tag-pill active">Breaking News</a>
                <a href="#" class="tag-pill">Trending</a>
                <a href="#" class="tag-pill">Technology</a>
                <a href="#" class="tag-pill">Campus Life</a>
                <a href="#" class="tag-pill">Event</a>
                <a href="#" class="tag-pill">Academic</a>
            </div>

            <h4 class="fw-bold mb-4">Latest Updates</h4>

            <div class="row">
                <?php
                include "config.php";
                
                // Pastikan tabel dan kolom sesuai dengan database Anda
                $sql = "SELECT berita_id, berita_judul, berita_isi, berita_gambar, user_nama, berita_tanggal FROM berita ORDER BY berita_id DESC";
                $hasil = mysqli_query($config, $sql);
                
                if (!$hasil) {
                    echo "<div class='alert alert-danger'>Error Query: " . mysqli_error($config) . "</div>";
                }

                while ($data = mysqli_fetch_array($hasil)) {

                    // 1. PERBAIKAN ERROR: Definisikan $isi_singkat di sini
                    // Mengambil 100 huruf pertama dari isi berita
                    $isi_singkat = substr($data['berita_isi'], 0, 100) . "...";

                    // 2. LOGIKA WARNA RANDOM (Untuk Avatar)
                    $pilihan_warna = [
                        '#ef4444', '#f97316', '#f59e0b', '#84cc16', 
                        '#10b981', '#06b6d4', '#3b82f6', '#6366f1', 
                        '#8b5cf6', '#d946ef', '#f43f5e'
                    ];
                    // Memilih warna berdasarkan nama user
                    $index_warna = crc32($data['user_nama']) % count($pilihan_warna);
                    $warna_final = $pilihan_warna[$index_warna];
                
                    ?>              

                    <div class="col-md-6 mb-4">
                        <div class="news-card h-100">
                            <div class="news-img-wrapper">
                                <a href="detail_berita.php?id=<?php echo $data['berita_id']; ?>">
                                    <img src="admin_3287/<?php echo $data['berita_gambar']; ?>" alt="Gambar Berita">
                                </a>
                            </div>
                            <div class="news-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-light text-success border">News</span>
                                    <small class="text-muted"><i class="far fa-clock"></i> <?php echo $data['berita_tanggal']; ?></small>
                                </div>

                                <a href="detail_berita.php?id=<?php echo $data['berita_id']; ?>" class="text-decoration-none text-dark">
                                    <h5 class="news-title"><?php echo $data['berita_judul']; ?></h5>
                                </a>

                                <p class="text-muted small mb-3"><?php echo $isi_singkat; ?></p>

                                <div class="d-flex align-items-center mt-auto">
                                    <div class="rounded-circle text-white d-flex justify-content-center align-items-center small" 
                                         style="width: 35px; height: 35px; background-color: <?php echo $warna_final; ?>;">
                                        <?php echo strtoupper(substr($data['user_nama'], 0, 1)); ?>
                                    </div>
                                    <small class="ms-2 fw-bold text-secondary"><?php echo $data['user_nama']; ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>

        <div class="col-lg-3 py-4 right-sidebar d-none d-lg-block">
            <h5>Featured Article</h5>
            
            <div class="card border-0 shadow-sm p-3 mb-4">
                <img src="gibran.png" class="img-fluid rounded mb-3" alt="Ad">
                <h6 class="fw-bold">Kenalkan QRIS, Wapres Gibran Soroti Aset Kripto</h6>
                <p class="small text-muted">Wapres Gibran memperkenalkan QRIS di KTT G20 sambil menyoroti risiko dari pesatnya perkembangan aset kripto dan pentingnya dialog economic intelligence</p>
            </div>

            <h5>Top Trending</h5>
            <div class="list-group list-group-flush">
                <a href="#" class="trending-item">
                    <img src="COINBASE_CEO.png" class="trending-img" alt="img">
                    <div>
                        <h6 class="mb-1 small fw-bold">News</h6>
                        <small class="text-muted">CEO Coinbase Brian Armstrong: Kami Beli Lebih Banyak Bitcoin Setiap Minggu</small>
                    </div>
                </a>
                <a href="#" class="trending-item">
                    <img src="synfutures.png" class="trending-img" alt="img">
                    <div>
                        <h6 class="mb-1 small fw-bold">Web3</h6>
                        <small class="text-muted">SynFutures Luncurkan Kontrak Perpetual untuk Emas dan Minyak Bumi</small>
                    </div>
                </a>
                <a href="#" class="trending-item">
                    <img src="arbitrum.png" class="trending-img" alt="img">
                    <div>
                        <h6 class="mb-1 small fw-bold">Altcoin</h6>
                        <small class="text-muted">Arbitrum Melonjak 17% Akibat Spekulasi Kemitraan dengan Robinhood</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Footer -->
    <footer class="text-white" style="background: linear-gradient(rgba(0, 0, 0, 1), rgba(54, 47, 28, 1)); cursor: default;">
    <!-- Section: Social media -->

        <!-- Section: Links  -->
        <section class="p-3">
            <div class="container text-center text-md-start mt-5">
                <div class="row mt-3">
                    <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mb-4">
                        <h6 class="text-uppercase fw-bold mb-4">
                            <i class="fas fa-gem me-3"></i>News Crypto
                        </h6>
                        <p>
                            Your trusted source for the latest cryptocurrency news, market insights, and blockchain technology trends.
                        </p>
                        <div class="col-fluid mt-5">
                        <a href="https://www.facebook.com/" target="_blank" class="me-4 text-reset" style="text-decoration: none;">
                            <i class="fab fa-facebook-f social-icon"></i>
                        </a>
                        <a href="https://twitter.com/" target="_blank" class="me-4 text-reset" style="text-decoration: none;">
                            <i class="fab fa-twitter social-icon"></i>
                        </a>
                        <a href="https://www.instagram.com/" target="_blank" class="me-4 text-reset" style="text-decoration: none;">
                            <i class="fab fa-instagram social-icon"></i>
                        </a>
                        <a href="https://www.linkedin.com/" target="_blank" class="me-4 text-reset" style="text-decoration: none;">
                            <i class="fab fa-linkedin social-icon"></i>
                        </a>
                        <a href="https://github.com/" target="_blank" class="me-4 text-reset" style="text-decoration: none;">
                            <i class="fab fa-github social-icon"></i>
                        </a>
                    </div>
                    </div>

                    
                    <!-- Right -->
                    <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
                        <h6 class="text-uppercase fw-bold mb-4">Contact</h6>
                        <p><i class="fas fa-home me-3"></i>Condongcatur, Kabupaten Sleman, Daerah Istimewa Yogyakarta</p>
                        <p>
                            <i class="fas fa-envelope me-3"></i>
                            newscrypto@gmail.com
                        </p>
                        <p><i class="fas fa-phone me-3"></i>+62 274884 201</p>   
                    </div>
                </div>
            </div>
        </section>

        <div class="text-center p-4" style="background-color: #000000;">
            <span class="fw-medium">&#169; 2025 News Crypto</span>
        </div>
    </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>