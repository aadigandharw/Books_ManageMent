<?php
session_start();

// Agar already logged in hai toh dashboard pe bhej do
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("location: dashboard.php");
    exit;
}

$err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Hardcoded admin (bilkul guaranteed working)
    if ($username === "admin" && $password === "admin123") {
        
        // Login successful
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = "admin";
        header("location: dashboard.php");
        exit;

    } else {
        $err = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LibraryPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-box {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
            width: 100%;
            max-width: 420px;
        }
        .btn-login {
            height: 50px;
            font-size: 18px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="login-box">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary">LibraryPro</h2>
        <p class="text-muted">Admin Login</p>
    </div>

    <?php if($err): ?>
        <div class="alert alert-danger">
            <i class="fas fa-times-circle"></i> <?= $err ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label fw-bold">Username</label>
            <input type="text" name="username" class="form-control form-control-lg" placeholder="admin" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Password</label>
            <input type="password" name="password" class="form-control form-control-lg" placeholder="admin123" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-login">
            <i class="fas fa-sign-in-alt"></i> Login Now
        </button>
    </form>

    <div class="text-center mt-4 p-3 bg-light rounded">
        <small class="text-success fw-bold">
            Username: <span class="text-dark">admin</span><br>
            Password: <span class="text-dark">admin123</span>
        </small>
    </div>
</div>

</body>
</html>