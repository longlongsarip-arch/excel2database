<?php
session_start();

// Admin credentials
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin100'); // change to a secure password

$message = "";
if (isset($_POST['admin_login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === ADMIN_USER && $password === ADMIN_PASS) {
        $_SESSION['is_admin'] = true;
        header("Location: read.php"); // redirect to student records
        exit();
    } else {
        $message = "❌ Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Babag SHS - Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #e0f2ff, #f8fbff);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        .header {
            background: linear-gradient(135deg, #0d6efd, #003c8f);
            color: white;
            padding: 30px 0;
            text-align: center;
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }
        .header img { border-radius: 50%; margin-bottom: 10px; }
        .header-title { font-size: 24px; font-weight: 700; }
        .header-sub { font-size: 14px; opacity: 0.9; }

        /* MAIN CARD */
        .main-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            max-width: 420px;
            margin: auto;
            margin-top: 60px;
            padding: 40px 30px;
            text-align: center;
            transition: transform 0.3s ease;
        }
        .main-card:hover {
            transform: translateY(-5px);
        }

        /* BUTTONS */
        .btn-portal {
            border-radius: 50px;
            padding: 14px 35px;
            font-size: 17px;
            margin: 12px 0;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-portal:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        /* MODAL */
        .modal-content {
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        .modal-header { border-bottom: none; }
        .modal-title { font-weight: 600; font-size: 20px; }
        .form-label { font-weight: 500; }

        /* ALERT */
        .alert { border-radius: 15px; font-size: 14px; }

        /* FOOTER SPACE */
        body::after { content: ""; display: block; flex-grow: 1; }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <img src="gg.png" width="75">
    <div class="header-title">Babag Senior High School</div>
    <div class="header-sub">Student Academic Records System</div>
</div>

<!-- MAIN PORTAL CARD -->
<div class="main-card">
    <h4 class="mb-3">Welcome to the Portal</h4>
    <p class="text-muted mb-4">Select your access type</p>

    <!-- Admin Button -->
    <button class="btn btn-primary btn-portal w-100" data-bs-toggle="modal" data-bs-target="#adminModal">
        Admin
    </button>

    <!-- User Button -->
    <a href="read1.php" class="btn btn-outline-primary btn-portal w-100">
        View Students
    </a>

    <!-- Display message -->
    <?php if($message): ?>
        <div class="alert alert-danger mt-3"><?= $message ?></div>
    <?php endif; ?>
</div>

<!-- ADMIN LOGIN MODAL -->
<div class="modal fade" id="adminModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">
      <div class="modal-header border-0">
        <h5 class="modal-title">Admin Login</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form method="post">
            <div class="mb-3 text-start">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3 text-start">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="admin_login" class="btn btn-primary w-100">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>