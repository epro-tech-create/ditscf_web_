<?php
session_start();
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mission Iringa - Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

  <style>
    /* Brand Colors */
    :root {
      --navy: #0a3e5b;
      --gold: #e2a54d;
      --light-blue: #92d8ff;
      --dark: #191919;
      --light: #efefef;
      --soft-gold: #ffe8a6;
    }

    /* Global Styles */
    body {
      font-family: 'Lato', sans-serif;
      background-color: var(--light);
      color: var(--dark);
    }
    h1, h2, h3, h4, h5 {
      font-family: 'Montserrat', sans-serif;
      color: var(--navy);
    }

    /* Navbar */
    .navbar {
      background-color: var(--navy);
    }
    .navbar-brand {
      display: flex;
      align-items: center;
      font-weight: 700;
      font-size: 1.3rem;
      color: #fff;
    }
    .navbar-logo {
      height: 60px;
      width: 60px;
      object-fit: cover;
      border-radius: 50%;
      margin-right: 10px;
    }
    .nav-link {
      color: #fff !important;
      font-weight: 500;
    }
    .nav-link:hover {
      color: var(--gold) !important;
    }

    /* Hero / Welcome */
    .hero-section {
      background-color: #fff;
      padding: 50px 20px;
      text-align: center;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      margin-bottom: 40px;
    }
    .hero-section h2 {
      font-size: clamp(2rem, 3vw, 2.5rem);
      font-weight: 700;
      margin-bottom: 20px;
    }
    .hero-section p {
      font-size: 1.1rem;
      color: var(--dark);
      margin-bottom: 20px;
    }
    .btn-gold {
      background-color: var(--gold);
      color: #fff;
      font-weight: 600;
      border-radius: 6px;
      padding: 10px 25px;
      transition: background 0.3s ease;
    }
    .btn-gold:hover {
      background-color: var(--light-blue);
      color: #fff;
    }

    /* Carousel */
    .carousel-caption {
      background: rgba(10,62,91,0.85);
      border-radius: 8px;
      padding: 10px;
    }
    .carousel-caption h5, .carousel-caption p {
      color: #fff;
    }
          /* Mission/Ward Images - uniform size */
        .card-img-top, .mission-img {
          width: 100%;
          height: 250px; /* same height for all images */
          object-fit: cover; /* crop without stretching */
          border-radius: 12px;
        }
        /* Slide animation base */
        .carousel-item {
          position: relative;
        }

        /* Image animations */
        .slide-img {
          opacity: 0;
          transform: translateX(-40px);
          animation: imgIn 1s ease forwards;
        }

        /* Text animations */
        .slide-text {
          opacity: 0;
          transform: translateY(30px);
          animation: textIn 1s ease forwards;
        }

        /* Image first */
        .image-first .slide-img {
          animation-delay: 0.2s;
        }
        .image-first .slide-text {
          animation-delay: 1.2s;
        }

        /* Text first */
        .text-first .slide-text {
          animation-delay: 0.2s;
        }
        .text-first .slide-img {
          animation-delay: 1.2s;
        }

        /* Keyframes */
        @keyframes imgIn {
          to {
            opacity: 1;
            transform: translateX(0);
          }
        }

        @keyframes textIn {
          to {
            opacity: 1;
            transform: translateY(0);
          }
        }



    /* Cards */
    .card {
      border-radius: 12px;
      border: none;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      background: #fff;
      margin-bottom: 30px;
    }

    /* Blockquote */
    blockquote {
      font-style: italic;
      border-left: 5px solid var(--gold);
      padding-left: 1rem;
      color: var(--navy);
    }

    /* Footer */
    footer {
      background-color: var(--navy);
      color: #fff;
      text-align: center;
      padding: 20px 0;
    }
    footer a {
      color: var(--gold);
      text-decoration: none;
      transition: color 0.3s;
    }
    footer a:hover {
      color: var(--light-blue);
    }

    /* Responsive */
    @media (max-width: 576px) {
      .btn-gold {
        width: 100%;
        margin-bottom: 10px;
      }
      .navbar-brand {
        font-size: 1.1rem;
      }
    }
  </style>
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="home.php">
      <img src="images/logo.jpg" alt="DITSCF Logo" class="navbar-logo">
      Mission Iringa
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="home.php"><i class="fa-solid fa-house me-1"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link" href="services.php"><i class="fa-solid fa-church me-1"></i> Services</a></li>
        <li class="nav-item"><a class="nav-link" href="contribute.php"><i class="fa-solid fa-hand-holding-heart me-1"></i> Contribute</a></li>
        <li class="nav-item"><a class="nav-link" href="contributions_list.php"><i class="fa-solid fa-file-invoice-dollar me-1"></i> My Contributions</a></li>
        <li class="nav-item"><a class="nav-link" href="event_attendance.php"><i class="fa fa-calendar-check"></i> Attendance</a></li>
        <li class="nav-item"><a class="nav-link" href="announcements.php"><i class="fa-solid fa-bullhorn"></i> Announcements</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="member_profile.php"><i class="fa-solid fa-user-pen me-1"></i> Profile</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="#" onclick="confirmLogout()"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Welcome Section -->
<div class="container text-center mb-4">
  <h2>Welcome, <?= htmlspecialchars($_SESSION['full_name']); ?> <br>to Mission Iringa</h2>
</div>

<!-- Hero Section -->
<div class="container hero-section text-center">
  <h2 class="mb-3">ONE FAMILY FOR GOSPEL</h2>

  <p>
    DITSCF (Dar es Salaam Institute of Technology Students’ Christian Fellowship)
    is a Christian fellowship that brings together interdenominational students
    studying at DIT.
  </p>

  <p class="mb-0">
    The fellowship aims to nurture students spiritually by providing a platform
    to serve, worship, and exercise their spiritual gifts while pursuing
    academic excellence.
  </p>
</div>


<!-- Carousel Section -->
        <div class="container mb-5">
            <p class="text-center fw-bold">LATELY MISSIONS</p>
          <div id="missionCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
              <div class="carousel-item active image-first">
                <img src="images/mission_mara.jpg" class="d-block w-100 mission-img slide-img" alt="Mission 2021">
                <div class="carousel-caption slide-text">
                  <h5>Mission Mara 2021</h5>
                  <p><strong>Theme: Huru Ndani Ya YESU</strong> </p>
          </div>
        </div>

            <div class="carousel-item image-first">
                  <img src="images/mission_dodoma.jpg" class="d-block w-100 mission-img slide-img" alt="Mission 2022">
                  <div class="carousel-caption slide-text">
                    <h5>Mission Dodoma 2022</h5>
                    <p><strong>Theme: Jina Jipya</strong> </p>
                  </div>
            </div>

            <div class="carousel-item image-first">
                    <img src="images/mission_mbeya.jpg" class="d-block w-100 mission-img slide-img" alt="Mission 2023">
                    <div class="carousel-caption slide-text">
                      <h5>Mission Mbeya 2023</h5>
                      <p><strong>Theme:</strong> Askari Mwema Wa YESU.</p>
                    </div>
            </div>

            <div class="carousel-item image-first">
                    <img src="images/mission_tanga.jpg" class="d-block w-100 mission-img slide-img" alt="Mission 2024">
                    <div class="carousel-caption slide-text">
                      <h5>Mission Tanga 2024</h5>
                      <p><strong>Theme:</strong> Nuru Ya Ulimwengu.</p>
                   </div>
            </div>

            <div class="carousel-item image-first">
                    <img src="images/mission_mwanza.jpg" class="d-block w-100 mission-img slide-img" alt="Mission 2025">
                    <div class="carousel-caption slide-text">
                      <h5>Mission Mwanza 2025</h5>
                      <p><strong>Theme:</strong> Nitume Mimi BWANA.</p>
                    </div>
            </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#missionCarousel" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#missionCarousel" data-bs-slide="next">
                  <span class="carousel-control-next-icon"></span>
                </button>
              </div>
            </div>

<!-- Mission & Vision -->
      <div class="container card p-4">
        <h2 class="section-title mb-3">Our Mission & Vision</h2>
        <p><strong>Mission:</strong> To equip students with full knowledge of Jesus Christ through Gospel to be competent in prayer, evangelism and all life aspects.
      </p>
        <p><strong>Vision:</strong> To be a consolidated students’ Christian family.</p>
      </div>

<!-- About Section -->
<div class="container card p-4">
  <h2 class="section-title mb-3">About Iringa Mission</h2>

              <p>
                Mission is one of the core objectives of our fellowship. Through mission
                outreach, we seek to take the holistic Gospel beyond the campus and into
                surrounding communities. Each year, we prayerfully identify a specific
                community to serve.
              </p>

              <p>
                Mission outreaches are conducted during academic holidays, where we spend
                not less than one week within the selected community. During this period,
                we engage in various activities such as:
              </p>

              <ul>
                <li>Outdoor evangelistic crusades</li>
                <li>Teaching and assisting in local schools</li>
                <li>Visiting and supporting people in need</li>
                <li>House-to-house prayers</li>
                <li>Participation in major community activities</li>
              </ul>

              <p>
                <strong>Mission 2026:</strong> In 2026, our mission focus will be the
                <strong>Iringa Region</strong>, specifically the communities of
                <strong>Mgama</strong> and <strong>Lumbelwasenga</strong>.
              </p>

              <p>
                Preparations are currently underway for the mission outreach scheduled from
                <strong>20<sup>th</sup> March to 28<sup>th</sup> March 2026</strong>. A team
                of more than <strong>120 missionaries</strong> will take part in Gospel
                sharing and holistic ministry within these communities.
              </p>

              <p class="mb-0">
                We warmly invite you to respond to this call and be part of the team that
                will bring spiritual and social transformation to the Iringa community.
              </p>
            </div>



<!-- Wards Gallery -->
<div class="container">
  <div class="row">
    <?php
    $wards = [
      ['img'=>'images/idodi.jpeg','name'=>'Lumbelwasenga Ward'],
      ['img'=>'images/migoli1.jpeg','name'=>'Mgama Ward'],
      ['img'=>'images/vijijini.jpeg','name'=>'Kitwiru Ward'],
      ['img'=>'images/church.jpeg','name'=>'Magulilwa Ward'],
      ['img'=>'images/migoli.jpeg','name'=>'Mogoli Ward'],
      ['img'=>'images/lumuli.jpeg','name'=>'Lumuli Ward'],
    ];
    foreach ($wards as $ward) {
      echo '<div class="col-md-4 mb-3">
              <div class="card">
                <img src="'.$ward['img'].'" class="card-img-top rounded" alt="'.$ward['name'].'">
                <div class="card-body text-center">
                  <p class="fw-bold">'.$ward['name'].'</p>
                </div>
              </div>
            </div>';
    }
    ?>
  </div>
</div>

<!-- Encouragement -->
          <div class="container card p-4">
            <h2 class="section-title mb-3">Word of Encouragement</h2>

            <p>
              Reaching the unreached is always a blessing. Through mission work, we have
              witnessed lives transformed, destinies shaped, hope restored to the
              hopeless, and light brought to those living in darkness. The Gospel
              continues to change individuals and communities in powerful ways.
            </p>

            <p>
              As we prepare for the mission to Iringa in 2026, we encourage you to
              prayerfully consider joining us in this transformative journey. Your
              participation, prayers, and support will contribute to the work God is
              doing among the people of Iringa.
            </p>

            <blockquote class="mt-3">
              “Let us not grow weary in doing good, for in due season we will reap, if we
              do not give up.”<br>
              <strong>Galatians 6:9</strong>
            </blockquote>
          </div>


<!-- Purpose & Themes -->
<div class="container card p-4">
  <h2 class="section-title">Purpose & Themes</h2>
  <p>Our goal is to evangelize, nurture discipleship, and support vulnerable groups through services.</p>
  <p><strong>Themes:</strong> “Christ in You, the Hope of Glory”
— Colossians 1:27
</p>
</div>

<!-- Committee -->
<div class="container card p-4">
  <h2 class="section-title">Our Mission Committee</h2>
  <p>The Mission Committee is composed of dedicated DITSCF members responsible for planning, mobilizing resources, and ensuring the successful implementation of the mission.</p>
  <ul>
    <li><strong>Chairperson:</strong> Rev. Emmanuel Magubu | <strong>Phone:</strong> 0764 040 470</li>
    <li><strong>Vice-Chairperson:</strong> Rev. Clement Gabriel | <strong>Phone:</strong> 0767 986 885</li>
    <li><strong>Secretary:</strong> Eng. Godlisen Ndossa | <strong>Phone:</strong> 0628 832 846</li>
    <li><strong>Treasurer:</strong> Naomi | <strong>Phone:</strong> 0748 438 908 </li>
    <li><strong>Prayer Coordinator:</strong> Mary Sonelo | <strong>Phone:</strong> 0697 050  625 </li>
    <li><strong>Prayer Coordinator:</strong> Esther Ming'arai | <strong>Phone:</strong> 0624 631 112 </li>
    <li><strong>Member:</strong> Rose Shani | <strong>Phone:</strong> 0695 352 534 </li>
    <li><strong>Member:</strong> Chrispin Alfredy | <strong>Phone:</strong> 0697 005  526</li>
    <li><strong>Member:</strong> Ezekiel Ezekiel | <strong>Phone:</strong> 0753 244 924 </li>
    <li><strong>Member:</strong> Lucy Dornald | <strong>Phone:</strong> 0656 554 413 </li>
    <li><strong>Member:</strong> Elia Mloe | <strong>Phone:</strong> 0628 096 730 </li>
    <li><strong>Member</strong> Justice Erick | <strong>Phone:</strong> 0755 916 104</li>
    <li><strong>Member</strong> Tony | <strong>Phone:</strong> 0748 221 349 </li>
    <li><strong>Member</strong> Belinda Godfrey | <strong>Phone:</strong> 0744 857 034</li>
    <li><strong>Member</strong> Gilbert Munuo | <strong>Phone:</strong> 0745 123 607</li>
    <li><strong>Advisors:</strong> Local pastors and elders across Iringa wards</li>
  </ul>
</div>

<!-- Footer -->
<footer>
 <div class="text-center mt-3 big" style="color: var(--gold);">
    <p class="mb-0">&copy; <?= date('Y') ?> DITSCF - Dar es Salaam Institute of Technology Students Christian Fellowship</p>
    <small>One Family for the Gospel</small>
  </div>

    <div class="mb-2 mb-md-0">
    <a href="https://www.instagram.com/fellowshipditscf?utm_source=qr&igsh=ZDAyZzZ5NWxqYTd6" target="_blank">ditscf fellowship<i class="fab fa-instagram fa-lg"></i></a>
    </div>
    
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function confirmLogout() {
  if (confirm("Are you sure you want to logout?")) {
    window.location.href = "logout.php";
  }
}

const carousel = document.querySelector('#missionCarousel');

carousel.addEventListener('slide.bs.carousel', function (e) {
  const nextSlide = e.relatedTarget;

  // reset animations
  nextSlide.querySelectorAll('.slide-img, .slide-text').forEach(el => {
    el.style.animation = 'none';
    el.offsetHeight; // reflow
    el.style.animation = '';
  });
});
</script>
</body>
</html>
