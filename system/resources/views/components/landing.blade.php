<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>SDN 01 Sekolah Hebat</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #f59e0b;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --dark-color: #1f2937;
            --light-color: #f8fafc;
            --gradient-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
        }

        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Sub Header */
        .sub-header {
            background: var(--gradient-bg);
            color: white;
            padding: 10px 0;
            font-size: 14px;
        }

        .sub-header .social-icons a {
            color: white;
            margin: 0 8px;
            font-size: 16px;
            transition: transform 0.3s ease;
        }

        .sub-header .social-icons a:hover {
            transform: translateY(-2px);
            color: var(--secondary-color);
        }

        /* Header */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            padding: 1rem 0;
        }

        .navbar.scrolled {
            padding: 0.5rem 0;
            background: rgba(255, 255, 255, 0.98);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
        }

        .nav-link {
            font-weight: 500;
            margin: 0 10px;
            color: var(--dark-color) !important;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary-color) !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 50%;
            background: var(--primary-color);
            transition: all 0.3s ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
            left: 0;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(37, 99, 235, 0.8), rgba(99, 102, 241, 0.8)), url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><rect fill="%23e5e7eb" width="1200" height="600"/><rect fill="%236366f1" x="200" y="100" width="300" height="200" rx="10"/><rect fill="%23f59e0b" x="600" y="150" width="400" height="150" rx="10"/><rect fill="%2310b981" x="100" y="350" width="200" height="100" rx="10"/><rect fill="%23ef4444" x="800" y="300" width="250" height="180" rx="10"/></svg>');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            color: white;
            text-align: center;
            position: relative;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-content p {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-primary-custom {
            background: var(--secondary-color);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary-custom:hover {
            background: #d97706;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3);
        }

        /* Section Styling */
        .section {
            padding: 80px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 1rem;
        }

        .section-title p {
            font-size: 1.1rem;
            color: #6b7280;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Facilities */
        .facility-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
        }

        .facility-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .facility-icon {
            width: 80px;
            height: 80px;
            background: var(--gradient-bg);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
            font-weight: bold;
        }

        .facility-icon::before {
            content: "📚";
        }

        .facility-card:nth-child(1) .facility-icon::before {
            content: "🔬";
        }

        .facility-card:nth-child(2) .facility-icon::before {
            content: "📚";
        }

        .facility-card:nth-child(3) .facility-icon::before {
            content: "🎨";
        }

        .facility-card h4 {
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--dark-color);
        }

        /* Ekstrakurikuler */
        #ekskul {
            background: var(--light-color);
        }

        .ekskul-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            margin-bottom: 2rem;
        }

        .ekskul-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .ekskul-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .ekskul-card:nth-child(1) .ekskul-icon::before {
            content: "🎵";
        }

        .ekskul-card:nth-child(2) .ekskul-icon::before {
            content: "⛺";
        }

        .ekskul-card:nth-child(3) .ekskul-icon::before {
            content: "⚽";
        }

        /* Teacher Cards */
        .teacher-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            margin-bottom: 2rem;
        }

        .teacher-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .teacher-img {
            width: 100%;
            height: 250px;
            background: var(--gradient-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
        }

        .teacher-img::before {
            content: "👨‍🏫";
        }

        .teacher-card:nth-child(even) .teacher-img::before {
            content: "👩‍🏫";
        }

        .teacher-info {
            padding: 1.5rem;
            text-align: center;
        }

        .teacher-info h5 {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark-color);
        }

        .teacher-info p {
            color: var(--primary-color);
            font-weight: 500;
        }

        /* Activities */
        #kegiatan {
            background: var(--light-color);
        }

        .activity-list {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .activity-list ul {
            list-style: none;
            padding: 0;
        }

        .activity-list li {
            padding: 1rem 0;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            font-weight: 500;
        }

        .activity-list li:last-child {
            border-bottom: none;
        }

        .activity-list li::before {
            content: "✓";
            color: var(--success-color);
            margin-right: 1rem;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .activity-list li:nth-child(1)::before {
            content: "🏴";
        }

        .activity-list li:nth-child(2)::before {
            content: "🎭";
        }

        .activity-list li:nth-child(3)::before {
            content: "🏆";
        }

        .activity-list li:nth-child(4)::before {
            content: "⛺";
        }

        .activity-list li:nth-child(5)::before {
            content: "🎓";
        }

        .activity-image {
            background: var(--gradient-bg);
            border-radius: 15px;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 5rem;
        }

        .activity-image::before {
            content: "🏫";
        }

        /* Contact */
        .contact-form {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .form-control {
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px 20px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .contact-info {
            background: var(--gradient-bg);
            border-radius: 20px;
            padding: 2rem;
            color: white;
        }

        .contact-info ul {
            list-style: none;
            padding: 0;
        }

        .contact-info li {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .contact-info li::before {
            margin-right: 1rem;
            font-size: 1.2rem;
            width: 25px;
        }

        .contact-info li:nth-child(1)::before {
            content: "📞";
        }

        .contact-info li:nth-child(2)::before {
            content: "✉️";
        }

        .contact-info li:nth-child(3)::before {
            content: "📍";
        }

        .contact-info li:nth-child(4)::before {
            content: "🌐";
        }

        .contact-info li:nth-child(5)::before {
            content: "🕒";
        }

        /* Footer */
        .footer {
            background: var(--dark-color);
            color: white;
            text-align: center;
            padding: 2rem 0;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-content p {
                font-size: 1.1rem;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .section {
                padding: 60px 0;
            }

            .navbar-brand {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 576px) {
            .hero-content h1 {
                font-size: 2rem;
            }

            .facility-card,
            .ekskul-card,
            .teacher-card {
                margin-bottom: 1.5rem;
            }
        }

        /* Loading Animation */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body>
    <x-layouts.landing.header />

    <x-layouts.landing.navbar />

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <div class="hero-content" data-aos="fade-up" data-aos-duration="1000">
                <h6 class="mb-3">Selamat Datang di</h6>
                <h1>SDN 01 Sekolah Hebat</h1>
                <p>Mendidik generasi masa depan dengan cinta, ilmu, dan karakter yang kuat untuk menghadapi tantangan
                    zaman.</p>
                <a href="#contact" class="btn btn-primary-custom btn-lg">Daftar Sekarang</a>
            </div>
        </div>
    </section>

    <x-layouts.landing.profil />

    <x-layouts.landing.ekskul />

    <x-layouts.landing.guru />

    <x-layouts.landing.kegiatan />

    <x-layouts.landing.kontak />

    <x-layouts.landing.footer />

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

    <script>
        // Initialize AOS Animation
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Active
