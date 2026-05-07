<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Little Star Smart School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 800;
            color: #5856D6 !important;
            font-size: 1.5rem;
        }
        .nav-link {
            font-weight: 600;
            color: #555 !important;
            margin: 0 10px;
            transition: 0.3s;
        }
        .nav-link:hover {
            color: #5856D6 !important;
        }
        .hero-section {
            background: linear-gradient(135deg, rgba(88, 86, 214, 0.9) 0%, rgba(107, 99, 214, 0.9) 100%), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?fit=crop&w=1920&q=80') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            color: white;
            padding-top: 76px;
        }
        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        .hero-subtitle {
            font-size: 1.5rem;
            font-weight: 300;
            margin-bottom: 40px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .btn-custom {
            padding: 15px 40px;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 50px;
            transition: 0.3s;
        }
        .btn-primary-custom {
            background-color: #FFFFFF;
            color: #5856D6;
            border: none;
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.4);
        }
        .btn-primary-custom:hover {
            background-color: #F5F5F5;
            color: #5856D6;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.5);
        }
        .btn-outline-custom {
            border: 2px solid #fff;
            color: #fff;
        }
        .btn-outline-custom:hover {
            background-color: #fff;
            color: #5856D6;
        }
        .features-section {
            padding: 100px 0;
            background-color: #f8f9fa;
        }
        .feature-card {
            background: #fff;
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: 0.3s;
            height: 100%;
            border-bottom: 5px solid transparent;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            border-bottom-color: #5856D6;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }
        .feature-icon {
            width: 80px;
            height: 80px;
            background: rgba(88, 86, 214, 0.1);
            color: #5856D6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 20px;
            transition: 0.3s;
        }
        .feature-card:hover .feature-icon {
            background: #5856D6;
            color: #fff;
        }
        .stats-section {
            padding: 80px 0;
            background: #5856D6;
            color: white;
        }
        .stat-item h2 {
            font-size: 3.5rem;
            font-weight: 800;
            color: #FFFFFF;
        }
        .footer {
            background: #3F39B5;
            color: #a0aec0;
            padding: 60px 0 30px;
        }
        .footer h4 {
            color: #fff;
            margin-bottom: 20px;
            font-weight: 600;
        }
        .footer-links a {
            color: #a0aec0;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: 0.3s;
        }
        .footer-links a:hover {
            color: #FFFFFF;
            padding-left: 5px;
        }
        .social-icons a {
            display: inline-flex;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            color: #fff;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            text-decoration: none;
            transition: 0.3s;
        }
        .social-icons a:hover {
            background: #FFFFFF;
            transform: translateY(-3px);
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="fas fa-graduation-cap fa-2x text-primary me-2" style="color: #5856D6 !important;"></i>
                Little Star Smart School
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Academics</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <div class="d-flex">
                    <a href="login.php" class="btn btn-primary px-4 fw-bold" style="background-color: #5856D6; border-radius: 50px;">
                        <i class="fas fa-sign-in-alt me-2"></i> Login Portal
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section text-center text-md-start">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-3 fw-bold fs-6">Welcome to the Future of Education</span>
                    <h1 class="hero-title">Empowering Minds,<br>Shaping the Future</h1>
                    <p class="hero-subtitle">Providing quality education for primary standards with modern facilities, expert teachers, and a comprehensive curriculum designed for your child's success.</p>
                    <div>
                        <a href="login.php" class="btn btn-custom btn-primary-custom me-3"><i class="fas fa-user-graduate me-2"></i> Access Portal</a>
                        <a href="#about" class="btn btn-custom btn-outline-custom">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-section">
        <div class="container">
            <div class="text-center mb-5">
                <h6 class="text-primary fw-bold text-uppercase tracking-wide" style="color: #5856D6 !important;">Why Choose Us</h6>
                <h2 class="fw-bold" style="font-size: 2.5rem; color: #333;">Excellence in Every Step</h2>
                <div style="width: 80px; height: 4px; background: #FFFFFF; margin: 15px auto;"></div>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                        <h4 class="fw-bold mb-3">Expert Faculty</h4>
                        <p class="text-muted">Our highly qualified and experienced teachers are dedicated to bringing out the best in every student through personalized attention.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-laptop-code"></i></div>
                        <h4 class="fw-bold mb-3">Modern Curriculum</h4>
                        <p class="text-muted">An interactive and updated curriculum keeping pace with global standardizations to prepare students for tomorrow's challenges.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                        <h4 class="fw-bold mb-3">Safe Environment</h4>
                        <p class="text-muted">We provide a highly secure, caring, and nurturing atmosphere where your child can learn and grow without any hesitation.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4 mb-md-0 stat-item">
                    <h2>500+</h2>
                    <p class="fw-bold fs-5 mb-0 text-white-50">Happy Students</p>
                </div>
                <div class="col-md-3 col-6 mb-4 mb-md-0 stat-item">
                    <h2>50+</h2>
                    <p class="fw-bold fs-5 mb-0 text-white-50">Expert Teachers</p>
                </div>
                <div class="col-md-3 col-6 stat-item">
                    <h2>20+</h2>
                    <p class="fw-bold fs-5 mb-0 text-white-50">Modern Classes</p>
                </div>
                <div class="col-md-3 col-6 stat-item">
                    <h2>100%</h2>
                    <p class="fw-bold fs-5 mb-0 text-white-50">Success Rate</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-graduation-cap fa-2x text-info me-2"></i>
                        <h4 class="mb-0">Little Star Smart School</h4>
                    </div>
                    <p>Little Star Smart School brings a digital revolution in primary education, fostering an environment where young minds innovate, learn, and grow securely.</p>
                    <div class="social-icons mt-4">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h4>Quick Links</h4>
                    <div class="footer-links">
                        <a href="#home"><i class="fas fa-chevron-right me-2 text-info" style="font-size: 0.8rem;"></i> Home</a>
                        <a href="#about"><i class="fas fa-chevron-right me-2 text-info" style="font-size: 0.8rem;"></i> About Us</a>
                        <a href="#features"><i class="fas fa-chevron-right me-2 text-info" style="font-size: 0.8rem;"></i> Academics</a>
                        <a href="login.php"><i class="fas fa-chevron-right me-2 text-info" style="font-size: 0.8rem;"></i> Access Portal</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <h4>Contact Information</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fas fa-map-marker-alt text-info mt-1 me-3"></i>
                            <span>123 Education Lane, Smart City, <br>Gujarat, India 380001</span>
                        </li>
                        <li class="mb-3 d-flex align-items-center">
                            <i class="fas fa-phone-alt text-info me-3"></i>
                            <span>99999 99999</span>
                        </li>
                        <li class="d-flex align-items-center">
                            <i class="fas fa-envelope text-info me-3"></i>
                            <span>info@littlestarschool.edu</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-top border-secondary mt-5 pt-4 text-center">
                <p class="mb-0">&copy; 2026 Little Star Smart School. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
