<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Logging Out...</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f8f9fa;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      text-align: center;
    }
    .card {
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
  <div class="card">
    <h3 class="mb-4">You have been logged out successfully.</h3>
    <p class="text-muted mb-4">Redirecting to the login in 3 seconds...</p>
    <a href="admin_login.php" class="btn btn-primary">Go Now</a>
  </div>

  <script>
    setTimeout(() => {
      window.location.href = "admin_login.php";
    }, 3000);
  </script>
</body>
</html>
