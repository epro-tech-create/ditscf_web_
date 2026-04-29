<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Iringa Mission – Home</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <style>
    /* ================= Global ================= */
    html, body {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: 'Lato', sans-serif;
      background: url('images/ward1.jpg') no-repeat center center fixed;
      background-size: cover;
      color: #191919;
      scroll-behavior: smooth;
    }

    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(10,62,91,0.7);
      z-index: -1;
    }

    a {
      text-decoration: none;
      transition: color 0.3s ease;
    }
    a:hover { text-decoration: none; }

    /* ================= Navbar ================= */
    .navbar {
      background-color: rgba(10,62,91,0.95) !important;
      z-index: 1000;
    }
    .navbar-brand {
      font-family: 'Montserrat', sans-serif;
      font-weight: 600;
      font-size: 1.3rem;
      color: #0a3e5b;
    }
    .navbar-logo {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border-radius: 50%;
      border: 2px solid #ffc107;
    }
    .navbar-nav .nav-link {
      color: #fff !important;
      font-weight: 500;
    }
    .navbar-nav .nav-link.active {
      color: #ffc107 !important;
      font-weight: 700;
    }
    .navbar .btn {
      font-weight: 600;
      border-radius: 6px;
    }
    .navbar .btn-light { background-color: #ffc107; color: #0a3e5b; }
    .navbar .btn-light:hover { background-color: #e0a800; color: #0a3e5b; }
    .navbar .btn-warning { background-color: #007bff; color: #fff; }
    .navbar .btn-warning:hover { background-color: #0056b3; color: #fff; }

    /* ================= Hero ================= */
    .hero-banner {
      min-height: 70vh;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 2rem 1rem;
      position: relative;
      z-index: 10;
    }
    .hero-card {
      background: rgba(255,255,255,0.95);
      padding: 40px;
      border-radius: 14px;
      box-shadow: 0 12px 35px rgba(0,0,0,0.25);
    }
    .hero-title {
      font-family: 'Montserrat', sans-serif;
      font-weight: 700;
      color: #0a3e5b;
      font-size: clamp(1.8rem, 5vw, 3rem);
      text-transform: uppercase;
      line-height: 1.3;
      margin-bottom: 20px;
    }
    .btn-join {
      font-weight: 600;
      font-size: clamp(0.9rem, 2vw, 1.1rem);
      padding: 10px 25px;
      background-color: #ffc107;
      color: #0a3e5b;
      border: none;
      border-radius: 6px;
    }
    .btn-join:hover {
      background-color: #e0a800;
      color: #0a3e5b;
    }

    /* ================= Main Container ================= */
.container {
  font-size: clamp(0.95rem, 2.5vw, 1.05rem);
  font-weight: 500;
  margin-top: 30px;
  background-color: rgba(10,62,91,0.95) !important; /* Updated background */
  padding: 25px;
  border-radius: 14px;
  color: #f8f9fa; /* Light text for readability */
}

.section-title {
  font-family: 'Montserrat', sans-serif;
  font-weight: 700;
  color: #ffc107; /* Keep gold titles for contrast */
  font-size: clamp(1.5rem, 3vw, 2rem);
  margin-top: 2rem;
  margin-bottom: 1rem;
  text-align: center;
}

.container p, 
.container ul, 
.container blockquote {
  color: #f8f9fa; /* Light text for readability */
  margin-bottom: 1rem;
}

.container blockquote p {
  font-style: italic;
  color: #f8f9fa; /* Highlight blockquote */
  font-family: 'Lato', sans-serif;
}

ul li {
  margin-bottom: 0.5rem;
  font-weight: 500;
}

.container a.btn {
  background-color: #ffc107;
  color: #0a3e5b;
  font-weight: 600;
  border-radius: 6px;
  padding: 10px 20px;
}

.container a.btn:hover {
  background-color: #e0a800;
  color: #0a3e5b;
}


    /* ================= Footer ================= */
    footer {
      background-color: #0a3e5b;
      color: #fff;
      width: 100%;
      padding: 20px 0;
      text-align: center;
    }
    footer a {
      color: #ffc107;
      text-decoration: none;
    }
    footer a:hover {
      color: #fff;
    }
    footer .fa-lg { margin-left: 8px; }

    /* ================= Responsive ================= */
    @media (max-width: 768px) {
      .hero-card { padding: 25px; }
      .hero-title { font-size: clamp(1.5rem, 5vw, 2.5rem); }
      .navbar .d-flex { flex-direction: column; gap: 10px; }
    }
    @media (max-width: 576px) {
      .btn-join { width: 100%; }
      .container { padding: 20px; font-size: 0.95rem; }
    }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">

  <div class="flex-grow-1">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
          <img src="images/logo.jpg" alt="DITSCF Logo" class="me-2 navbar-logo" />
          DITSCF Fellowship
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
          </ul>
          <div class="d-flex ms-lg-3 mt-2 mt-lg-0">
            <a href="login.php" class="btn btn-light btn-sm me-2 mb-2 mb-lg-0">Login</a>
            <a href="register.php" class="btn btn-warning btn-sm">Register</a>
          </div>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-banner">
      <div class="hero-card">
        <h1 class="hero-title">Welcome to <br />Interdenominational Fellowship <br />DITSCF</h1>
        <a href="register.php" class="btn btn-join shadow"><i class="fas fa-hands-helping me-2"></i> Join Us</a>
      </div>
    </section>

    <!-- Main Content -->
    <div class="container card p-4">
      <h2 class="section-title mb-3">Fellowship</h2>
      <p><strong>Dar es Salaam Institute of Technology Students Christian Fellowship (DITSCF)</strong> is a vibrant family of believers right in the heart of our campus...</p>
      <p><strong>DITSCF is an interdenominational fellowship</strong>, where you’ll find God‑fearing and loving students standing together in one Spirit...</p>
      <p>We are <strong>ONE FAMILY FOR THE GOSPEL</strong>. DITSCF is a home where future engineers and technical professionals are built not only with knowledge in their field, but also with a strong foundation in Christ...</p>
      <p><strong>You are warmly invited.</strong> Bring your gifts, your questions, your passion, and even your struggles...</p>

        <div class="container card p-4">
        <h2 class="section-title mb-3">Our Mission & Vision</h2>
        <p><strong>Mission:</strong> To equip students with full knowledge of Jesus Christ through Gospel to be competent in prayer, evangelism and all life aspects.
      </p>
        <p><strong>Vision:</strong> To be a consolidated students’ Christian family.</p>
      </div>

      <blockquote class="mt-3">
        <p>"Let us not grow weary in doing good, for in due season we will reap, if we do not give up." – Galatians 6:9</p>
      </blockquote>

     <div class="container card p-4">
  <h2 class="section-title">Purpose & Themes</h2>
  <p>Our goal is to evangelize, nurture discipleship, and support vulnerable groups through services.</p>
  <p><strong>Themes:</strong> “Christ in You, the Hope of Glory”
— Colossians 1:27
</p>
</div>

<div class="container card p-4">
      <h2 class="section-title">Timetable for Weekly Services</h2>
      <ul>
        <li><strong>MONDAY:</strong>  BIBLE STUDY </li>
        <li><strong>TUESDAY:</strong> WORD OF GOD </li>
        <li><strong>WEDNESDAY:</strong> BIBLE STUDY </li>
        <li><strong>THURSDAY:</strong> HIGH PRAISE </li>
        <li><strong>FRIDAY:</strong> ACADEMIC SERVICE </li>
        <li><strong>SATURDAY:</strong> EVANGELISM SERVICE </li>
        <li><strong>SUNDAY:</strong> GENERAL PRAYERS </li>
      </ul>
      <p><strong>TIME: FROM 1900-2030 HRS</strong><br />VENUE: @C2 HALL</p>
    </div>
  </div>

  <!-- Footer -->
  <footer class="mt-auto py-3">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center text-light">
      <div class="mb-2 mb-md-0"><strong>DITSCF</strong> 
     </div>
     <small>One Family For Gospel.</small>
      <div>
        <a href="https://www.instagram.com/fellowshipditscf" target="_blank"><i class="fab fa-instagram fa-lg"></i></a>
      </div>
    </div>
    <div class="text-center mt-3 small text-light">&copy; <?= date("Y") ?> DITSC Fellowship. All rights reserved.</div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
