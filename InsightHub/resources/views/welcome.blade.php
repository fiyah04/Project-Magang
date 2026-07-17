<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InsightHub - Pusat Analisis dan Insight Media Sosial</title>
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="#" class="logo">
            <i class="ph-fill ph-chart-bar"></i> InsightHub
        </a>
        <ul class="nav-links">
            <li><a href="#" class="active">Home</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Features</a></li>
            <li><a href="#">Team</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
        <div class="nav-actions">
            <a href="#" class="login-link">Log In</a>
            <button class="btn btn-primary">Get Started</button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="badge">
                <i class="ph ph-check-circle"></i> Powered by MMD Division
            </div>
            <h1 class="hero-title">InsightHub: Pusat Analisis dan <span>Insight Media Sosial</span></h1>
            <p class="hero-subtitle">Optimalkan strategi digital Anda dengan pengolahan data media sosial yang presisi. Divisi MMD menghadirkan platform analitik tercanggih untuk mengubah angka menjadi keputusan strategis.</p>
            <div class="hero-actions">
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Mulai Sekarang</a>
                <button class="btn btn-outline">Pelajari Lebih Lanjut</button>
            </div>
        </div>
        <div class="hero-image">
            <img src="{{ asset('assets/dashboard.png') }}" alt="InsightHub Dashboard">
        </div>
    </section>

    <!-- About Section -->
    <section class="about">
        <div class="about-image">
            <img src="{{ asset('assets/about.png') }}" alt="Cloud Analytics Dashboard">
        </div>
        <div class="about-content">
            <h2 class="section-title">Tentang InsightHub</h2>
            <p>InsightHub merupakan inisiatif unggulan dari Divisi MMD untuk mengintegrasikan data dari berbagai platform sosial ke dalam satu pusat kendali. Kami percaya bahwa data adalah aset digital yang paling berharga jika diolah dengan benar.</p>
            <p>Kami menyediakan infrastruktur lengkap mulai dari pengumpulan data mentah hingga visualisasi yang mudah dimengerti oleh pemangku kepentingan, memastikan setiap kampanye digital Anda memiliki dasar data yang kuat.</p>
            
            <div class="feature-list">
                <div class="feature-item">
                    <i class="ph-bold ph-check-circle"></i> Pengumpulan data multi-platform otomatis
                </div>
                <div class="feature-item">
                    <i class="ph-bold ph-check-circle"></i> Analisis sentimen berbasis AI yang akurat
                </div>
                <div class="feature-item">
                    <i class="ph-bold ph-check-circle"></i> Pelaporan real-time untuk respon cepat
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <h2 class="section-title">Fitur Unggulan</h2>
        <p class="section-subtitle">Solusi komprehensif untuk seluruh kebutuhan manajemen dan analisis data media sosial Anda dalam satu platform terpadu.</p>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="ph-fill ph-squares-four"></i>
                </div>
                <h3>Dashboard Analytics</h3>
                <p>Pantau performa kampanye secara real-time dengan metrik yang dikustomisasi sesuai kebutuhan bisnis Anda.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="ph-fill ph-pencil-simple"></i>
                </div>
                <h3>Manual Data Input</h3>
                <p>Fleksibilitas untuk memasukkan data spesifik secara manual untuk analisis yang lebih mendalam dan personal.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="ph-fill ph-chart-line-up"></i>
                </div>
                <h3>Interactive Dashboard</h3>
                <p>Eksplorasi data secara dinamis dengan filter interaktif dan drill-down ke detail terkecil setiap interaksi.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="ph-fill ph-calendar-blank"></i>
                </div>
                <h3>Monthly Report</h3>
                <p>Laporan bulanan otomatis yang komprehensif, mencakup tren, pencapaian, dan rekomendasi perbaikan.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="ph-fill ph-folder"></i>
                </div>
                <h3>Digital Assets</h3>
                <p>Manajemen aset konten digital Anda secara terpusat, memudahkan akses dan kolaborasi antar tim.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="ph-fill ph-download-simple"></i>
                </div>
                <h3>Export Report</h3>
                <p>Unduh data dan grafik dalam berbagai format (PDF, Excel, PPT) untuk keperluan presentasi dan dokumentasi.</p>
            </div>
        </div>
    </section>

    <!-- Workflow Section -->
    <section class="workflow">
        <h2 class="section-title">Alur Kerja Kami</h2>
        <p class="section-subtitle">Bagaimana data mentah bertransformasi menjadi insight strategis yang mendorong pertumbuhan bisnis Anda.</p>
        
        <div class="workflow-steps">
            <div class="step">
                <div class="step-icon"><i class="ph ph-sign-in"></i></div>
                <h4>Input</h4>
                <p>Gathering raw social data</p>
            </div>
            <div class="step-arrow"><i class="ph-bold ph-arrow-right"></i></div>
            <div class="step">
                <div class="step-icon"><i class="ph ph-database"></i></div>
                <h4>Database</h4>
                <p>Secure centralized storage</p>
            </div>
            <div class="step-arrow"><i class="ph-bold ph-arrow-right"></i></div>
            <div class="step">
                <div class="step-icon"><i class="ph ph-gear"></i></div>
                <h4>Processing</h4>
                <p>Cleaning & Structuring</p>
            </div>
            <div class="step-arrow"><i class="ph-bold ph-arrow-right"></i></div>
            <div class="step">
                <div class="step-icon"><i class="ph ph-chart-bar"></i></div>
                <h4>Dashboard</h4>
                <p>Live visual tracking</p>
            </div>
            <div class="step-arrow"><i class="ph-bold ph-arrow-right"></i></div>
            <div class="step">
                <div class="step-icon"><i class="ph ph-lightbulb"></i></div>
                <h4>Insight</h4>
                <p>Actionable strategy points</p>
            </div>
            <div class="step-arrow"><i class="ph-bold ph-arrow-right"></i></div>
            <div class="step">
                <div class="step-icon"><i class="ph ph-upload-simple"></i></div>
                <h4>Export</h4>
                <p>Ready-to-use reports</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-top">
            <a href="#" class="logo">
                <i class="ph-fill ph-chart-bar"></i> InsightHub
            </a>
            <div class="footer-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Cookie Settings</a>
                <a href="#">Contact Us</a>
            </div>
            <div class="footer-socials">
                <a href="#"><i class="ph ph-share-network"></i></a>
                <a href="#"><i class="ph ph-globe"></i></a>
                <a href="#"><i class="ph ph-envelope-simple"></i></a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 InsightHub by Divisi MMD. All rights reserved.</p>
        </div>
    </footer>

    <!-- Smooth Scrolling Script -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if(target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>
