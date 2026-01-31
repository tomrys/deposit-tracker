<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['password']) && $_POST['password'] === APP_PASSWORD) {
        $_SESSION['logged_in'] = true;
        header('Location: index.php');
        exit;
    } else {
        $error = "Incorrect password";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Deposit Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <meta name="theme-color" content="#4e73df">
    <style>
        body { display: flex; align-items: center; justify-content: center; height: 100vh; background-color: #f8f9fa; padding: 0; }
        .login-card { width: 100%; max-width: 400px; padding: 2rem; border-radius: 1rem; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); background: white; }
    </style>
</head>
<body>
    <div class="login-card text-center">
        <img src="assets/glass_full.png" alt="Logo" style="width: 64px; margin-bottom: 1rem;">
        <h2 class="fw-bold text-primary mb-4">Deposit Tracker</h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger py-2"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <input type="password" name="password" class="form-control form-control-lg text-center" placeholder="Enter Password" required autofocus>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm">Unlock</button>
        </form>
    </div>
</body>
</html>
