<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CanTech | PUP Sto. Tomas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body>

    <!-- navbar section -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="" alt=""> CanTECH
            </a>
            <button class="navbar-toggler" type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item mx-3">
                        <a class="nav-link px-3" href="#home">Home</a>
                    </li>
                    <li class="nav-item mx-3">
                        <a class="nav-link px-3" href="#about-us">About Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- hero section -->
    <header class="hero-section" id="home">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 text-center text-lg-start">
                    <h1 class="display-3 fw-bold mb-3">Canteen <span class="text-gradient">Ordering & Queuing System</span></h1>
                    <p class="lead my-4 text-secondary">
                        Experience the future of dining at PUP Sto. Tomas. Fast, secure, and efficient meal ordering designed to help you skip the queue and enjoy your break.
                    </p>
                    <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3">
                        <a href="register.php" class="btn btn-primary btn-lg rounded-pill">Register</a>
                        <a href="login.php" class="btn btn-outline-primary btn-lg rounded-pill">login</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative">
                        <a href="">
                            <img src="" alt="">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- feature section -->
    <section class="feature-section py-5 mt-n5" id="about-us">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card p-4">
                        <div class="icon-box">
                            <i class="bi bi-qr-code"></i>
                        </div>
                        <h4 class="fw-bold">QR Code Ordering</h4>
                        <p class="text-muted">Generate unique codes for secure ordering. Each code expires in 10 minutes to ensure your security.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card p-4">
                        <div class="icon-box">
                            <i class="bi bi-lightning-charge"></i>
                        </div>
                        <h4 class="fw-bold">Earn & Redeem</h4>
                        <p class="text-muted">Collect points with every meal purchase. Build your rewards faster with exclusive student combo deals.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card p-4">
                        <div class="icon-box">
                            <i class="bi bi-people"></i>
                        </div>
                        <h4 class="fw-bold">Smart Queuing</h4>
                        <p class="text-muted">Real-time tracking shows your position and estimated wait time. Never guess how long your lunch will take.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- about-us section -->
    <section class="about-us-section" id="about-us">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <div class="card feature-card p-4">
                                <div class="icon-box">
                                    <i class="bi bi-qr-code"></i>
                                </div>
                                <h4 class="fw-bold">About Us</h4>
                                <p class="text-muted">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iste unde, quae, quia natus provident, fugit recusandae quisquam deleniti quidem dolorum facere quaerat beatae ad accusantium voluptatum officia. Ad, nobis./p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- footer section -->
    <footer class="py-4 text-center text-muted border-top bg-white">
        <small>&copy; 2026 CanTech GRP 3 | PUP Sto. Tomas Campus</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>