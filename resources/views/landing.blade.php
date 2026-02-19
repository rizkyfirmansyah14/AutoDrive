<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoDrive | Premium Cars</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Navbar transisi saat di-scroll */
        .navbar {
            transition: all 0.3s ease-in-out;
        }
        .navbar-scrolled {
            background-color: rgba(33, 37, 41, 0.95) !important;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        /* Hero Section Styling */
        #home {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.8)), 
                        url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat fixed;
            height: 100vh;
            color: white;
        }

        /* Hover Effect */
        .car-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2) !important;
        }
        .car-img-wrapper {
            overflow: hidden;
            height: 220px;
        }
        .car-img-wrapper img {
            transition: transform 0.5s ease;
        }
        .car-card:hover .car-img-wrapper img {
            transform: scale(1.05);
        }
    </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav" tabindex="0">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top py-3" id="mainNav">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="#home text-uppercase">
                <i class="bi bi-car-front-fill text-primary"></i> AutoDrive
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-semibold">
                    <li class="nav-item"><a class="nav-link" href="#home">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="#cars">Koleksi Mobil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="d-flex align-items-center text-center">
        <div class="container">
            <h1 class="display-3 fw-bolder mb-4">Temukan Mobil Impian Anda</h1>
            <p class="lead mb-5 max-w-75 mx-auto">Kami menyediakan koleksi kendaraan premium terbaik dengan performa maksimal dan penawaran eksklusif hanya untuk Anda.</p>
            <a href="#cars" class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-bold shadow">
                Lihat Koleksi Kami <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </section>

    <section id="about" class="py-5 bg-light">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1560958089-b8a1929cea89?auto=format&fit=crop&w=800&q=80" alt="Tentang AutoDrive" class="img-fluid rounded-4 shadow-lg">
                </div>
                <div class="col-lg-6 px-lg-5">
                    <h6 class="text-primary fw-bold text-uppercase mb-2">Tentang Kami</h6>
                    <h2 class="display-6 fw-bold mb-4">Dedikasi Untuk Kualitas & Performa</h2>
                    <p class="text-muted mb-4">AutoDrive adalah dealer otomotif terpercaya yang berfokus pada kendaraan berkualitas tinggi. Dengan pengalaman bertahun-tahun di industri ini, kami mengerti apa yang dicari oleh para pecinta otomotif: desain elegan, mesin tangguh, dan kenyamanan tanpa kompromi.</p>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Inspeksi kendaraan 150 titik</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Garansi mesin hingga 3 tahun</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Layanan purna jual premium</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="cars" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase mb-2">Showroom</h6>
                <h2 class="display-6 fw-bold">Koleksi Kendaraan Terbaru</h2>
                <div class="divider bg-primary mx-auto my-3" style="height: 3px; width: 60px;"></div>
            </div>

            <div id="loading" class="text-center py-5">
                <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3 text-muted">Memuat data kendaraan...</p>
            </div>

            <div class="row g-4" id="car-list">
                </div>
        </div>
    </section>

    <footer id="contact" class="bg-dark text-white pt-5 pb-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-car-front-fill text-primary"></i> AutoDrive</h5>
                    <p class="text-secondary">Destinasi utama Anda untuk menemukan kendaraan premium berkualitas dengan pelayanan kelas satu.</p>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="fw-bold mb-3">Kontak</h5>
                    <ul class="list-unstyled text-secondary">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> Jl. Otomotif Raya No. 123, Jakarta</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i> +62 812 3456 7890</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i> info@autodrive.com</li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-12 mb-4">
                    <h5 class="fw-bold mb-3">Ikuti Kami</h5>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white fs-4"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-white fs-4"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-white fs-4"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
            </div>
            <hr class="border-secondary mt-4">
            <div class="text-center text-secondary">
                <small>&copy; {{ date('Y') }} AutoDrive. All rights reserved.</small>
            </div>
        </div>
    </footer>

    <div class="modal fade" id="carDetailModal" tabindex="-1" aria-labelledby="carDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fw-bold" id="modalCarTitle">Nama Mobil</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <img src="" id="modalCarImage" class="img-fluid rounded shadow-sm w-100 object-fit-cover" alt="Gambar Mobil" style="height: 300px;">
                        </div>
                        <div class="col-md-6">
                            <span id="modalCarBrand" class="badge bg-primary mb-2 fs-6">Merek</span>
                            <h3 id="modalCarPrice" class="text-dark fw-bolder mb-3">Rp 0</h3>
                            
                            <h6 class="fw-bold border-bottom pb-2">Deskripsi Kendaraan</h6>
                            <p id="modalCarDesc" class="text-muted" style="white-space: pre-line;"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary fw-bold" data-bs-dismiss="modal">Tutup</button>
                    <a href="#" id="btnWhatsApp" target="_blank" class="btn btn-success fw-bold">
                        <i class="bi bi-whatsapp me-2"></i> Hubungi Penjual
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $(window).scroll(function() {
                if ($(this).scrollTop() > 50) {
                    $('#mainNav').addClass('navbar-scrolled').removeClass('py-3');
                } else {
                    $('#mainNav').removeClass('navbar-scrolled').addClass('py-3');
                }
            });

            $.ajax({
                url: '/api/cars',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    $('#loading').hide();
                    let html = '';
                    
                    if(response.length === 0) {
                        $('#car-list').html('<div class="col-12 text-center py-5"><i class="bi bi-inbox fs-1 text-muted"></i><h4 class="mt-3 text-muted">Belum ada kendaraan yang tersedia.</h4></div>');
                        return;
                    }

                    $.each(response, function(index, car) {
                        let price = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(car.price);
                        let imgUrl = car.image_url ? `/storage/${car.image_url}` : 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=600&q=80';
                        
                        // Encode data
                        let carDataString = encodeURIComponent(JSON.stringify(car));

                        html += `
                            <div class="col-lg-4 col-md-6">
                                <div class="card h-100 border-0 shadow-sm car-card">
                                    <div class="car-img-wrapper">
                                        <img src="${imgUrl}" class="card-img-top w-100 h-100 object-fit-cover" alt="${car.brand} ${car.name}">
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-primary text-uppercase">${car.brand}</span>
                                        </div>
                                        <h5 class="card-title fw-bold mb-3">${car.name}</h5>
                                        <p class="card-text text-muted small mb-4">${car.description.length > 100 ? car.description.substring(0, 100) + '...' : car.description}</p>
                                        <h4 class="text-dark fw-bolder mb-0">${price}</h4>
                                    </div>
                                    <div class="card-footer bg-transparent border-0 p-4 pt-0">
                                        <button class="btn btn-outline-dark w-100 fw-bold btn-detail" data-car="${carDataString}">Detail Kendaraan</button>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    
                    $('#car-list').html(html);
                },
                error: function() {
                    $('#loading').hide();
                    $('#car-list').html('<div class="alert alert-danger w-100 text-center shadow-sm">Gagal memuat data dari server. Pastikan API telah berjalan.</div>');
                }
            });

            $(document).on('click', '.btn-detail', function() {
                let carData = JSON.parse(decodeURIComponent($(this).data('car')));
                
                let priceFormatted = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(carData.price);
                let imgUrl = carData.image_url ? `/storage/${carData.image_url}` : 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=600&q=80';

                $('#modalCarTitle').text(carData.brand + ' ' + carData.name);
                $('#modalCarBrand').text(carData.brand);
                $('#modalCarImage').attr('src', imgUrl);
                $('#modalCarPrice').text(priceFormatted);
                $('#modalCarDesc').text(carData.description);

                let waNumber = "6281234567890"; 
                let waMessage = `Halo, saya tertarik dengan mobil *${carData.brand} ${carData.name}* yang ditawarkan dengan harga ${priceFormatted}. Apakah unit ini masih tersedia?`;
                $('#btnWhatsApp').attr('href', `https://wa.me/${waNumber}?text=${encodeURIComponent(waMessage)}`);

                $('#carDetailModal').modal('show');
            });
        });
    </script>
</html>