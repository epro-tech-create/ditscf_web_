<?php
session_start();
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

include 'config/db.php';

$message = '';
$name = $_SESSION['full_name'] ?? '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $member_id = $_SESSION['member_id'];
    $phone     = trim($_POST['phone'] ?? '');
    $amount    = trim($_POST['amount'] ?? '');
    $date      = date('Y-m-d');
    $transactionImage = null;

    /* ===== IMAGE UPLOAD ===== */
$transactionImage = null;

if (!empty($_FILES['transaction_image']['name'])) {

    $uploadDir = __DIR__ . '/uploads/transactions/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $ext = strtolower(pathinfo($_FILES['transaction_image']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if (in_array($ext, $allowed)) {

        $filename = 'txn_' . time() . '_' . uniqid() . '.' . $ext;
        $uploadPath = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['transaction_image']['tmp_name'], $uploadPath)) {
            $transactionImage = $filename; // ✅ SAVE FILENAME ONLY
        }
    }
}


    /* ===== SAVE CONTRIBUTION ===== */
    if (empty($message) && !empty($phone) && is_numeric($amount) && $amount > 0) {

        $stmt = $conn->prepare(
            "INSERT INTO contributions 
            (member_id, name, phone, amount, date, status, transaction_image)
            VALUES (?, ?, ?, ?, ?, 'pending', ?)"
        );

        if ($stmt) {
            $stmt->bind_param(
                "issdss",
                $member_id,
                $name,
                $phone,
                $amount,
                $date,
                $transactionImage
            );

            if ($stmt->execute()) {
                $message = '<div class="alert alert-info text-center">
                    Contribution submitted successfully 🙏<br>
                    <strong>Waiting for admin approval.</strong>
                </div>';
            } else {
                $message = '<div class="alert alert-danger text-center">
                    Error saving contribution.
                </div>';
            }
            $stmt->close();
        }
    } elseif (empty($message)) {
        $message = '<div class="alert alert-warning text-center">
            Please enter valid details.
        </div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Contribute to Mission</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome (REQUIRED FOR ICONS) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">


  <style>
    body {
      font-family: 'Lato', sans-serif;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      background-color: #efefef;
      color: #191919;
    }

    h4 {
      font-family: 'Montserrat', sans-serif;
      color: #0a3e5b;
    }

    .navbar {
      background-color: #0a3e5b;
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
  border-radius: 50%;
  object-fit: cover;
  margin-right: 10px;
}
    .nav-link {
      color: #fff !important;
      font-weight: 500;
    }
    .nav-link:hover {
      color: #e2a54d !important;
    }

    .content-wrapper { flex: 1; }
    .contribute-container {
      max-width: 550px;
      margin: 30px auto;
      padding: 30px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .btn-submit {
      background-color: #e2a54d;
      color: #fff;
      font-weight: 600;
      border-radius: 6px;
      padding: 10px;
      transition: background 0.3s;
    }
    .btn-submit:hover {
      background-color: #92d8ff;
      color: #fff;
    }

    /* Preview Button */
.preview-btn {
    background-color: #0a3e5b;   /* Navy */
    color: #ffffff;
    font-weight: 600;
    border-radius: 8px;
    padding: 8px 18px;
    border: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.preview-btn:hover {
    background-color: #e2a54d;   /* Gold */
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(0,0,0,0.15);
}

.preview-btn:active {
    transform: scale(0.97);
}

.preview-btn:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(226, 165, 77, 0.4);
}

.modal-header {
    background-color: #0a3e5b;
    color: #ffffff;
}

.modal-title i {
    color: #e2a54d;
}


    footer {
      margin-top: auto;
      background-color: #0a3e5b;
      color: white;
      padding: 20px 0;
      text-align: center;
    }
    footer a {
      color: #e2a54d;
      text-decoration: none;
    }
    footer a:hover {
      color: #92d8ff;
    }

    @media (max-width: 576px) {
      .contribute-container { margin: 15px; padding: 20px; }
      .btn-submit { width: 100%; }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark mb-3">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="home.php">
      <img src="images/logo.jpg" alt="DITSCF Logo" class="me-2 navbar-logo">
      Mission Iringa
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="home.php"><i class="fa-solid fa-house me-1"></i> Home</a></li>
`       <li class="nav-item"><a class="nav-link" href="services.php"><i class="fa-solid fa-church me-1"></i> Services</a></li>
        <li class="nav-item"><a class="nav-link" href="contribute.php"><i class="fa-solid fa-hand-holding-heart me-1"></i> Contribute</a></li>
        <li class="nav-item"><a class="nav-link" href="contributions_list.php"><i class="fa-solid fa-file-invoice-dollar me-1"></i> My Contributions</a></li>
        <li class="nav-item"><a class="nav-link" href="event_attendance.php"><i class="fa fa-calendar-check"></i> Attendance</a></li>
        <li class="nav-item"><a class="nav-link" href="announcements.php"><i class="fa-solid fa-bullhorn"></i> Announcements</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="member_profile.php"><i class="fa-solid fa-user-pen me-1"></i> Profile</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="logout.php" onclick="confirmLogout()"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Contribute Form -->
<div class="content-wrapper">
  <div class="contribute-container">
    <h4 class="mb-3 text-center">Contribute to Mission</h4>
    <?= $message ?>
    <form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" class="form-control" value="<?= htmlspecialchars($name) ?>" readonly>
    </div>

    <div class="mb-3">
        <label class="form-label">Phone Number</label>
        <input type="text" name="phone" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Amount (TZS)</label>
        <input type="number" name="amount" min="1" class="form-control" required>
    </div>

    <div class="mb-3">
  <label class="form-label">Transaction Proof</label>

  <input type="file"
         name="transaction_image"
         id="transactionImage"
         class="form-control"
         accept="image/*"
         required>

  <small class="text-muted">Upload an image screenshot of payment</small>

  <!-- Preview Button -->
  <button type="button"
          class="btn preview-btn mt-2"
          onclick="openPreview()">
    <i class="fa-solid fa-eye"></i> Preview Image
  </button>
</div>

<!-- Image Preview Modal -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">
          <i class="fa-solid fa-image"></i> Image Preview
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center">
        <img id="previewImg"
             src=""
             class="img-fluid rounded"
             style="max-height: 450px; border: 2px solid #e2a54d;">
      </div>

      <div class="modal-footer">
        <button type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal">
          Close
        </button>
      </div>

    </div>
  </div>
</div>


<button type="submit" class="btn btn-submit w-100">
<i class="fa-solid fa-paper-plane"></i> Submit Contribution
</button>
</form>
  </div>
</div>

<!-- Footer -->
<footer>
  <div class="container text-center mt-3">
    <p class="mb-0" style="color: #e2a54d;">&copy; <?= date('Y') ?> DITSCF - Dar es Salaam Institute of Technology Students Christian Fellowship</p>
    <small style="color: #e2a54d;">One Family for the Gospel</small>
  </div>

  </div>
</footer>
<script>
function openPreview() {
    const input = document.getElementById('transactionImage');
    const file = input.files[0];

    if (!file) {
        alert('Please select an image first.');
        return;
    }

    const previewImg = document.getElementById('previewImg');
    previewImg.src = URL.createObjectURL(file);

    const modal = new bootstrap.Modal(
        document.getElementById('imagePreviewModal')
    );
    modal.show();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
