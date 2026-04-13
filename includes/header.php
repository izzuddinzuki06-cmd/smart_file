<?php
// Mulakan session sekali sahaja
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sambungan database
if (file_exists(__DIR__ . '/../config/database.php')) {
    include __DIR__ . '/../config/database.php';
} else {
    include __DIR__ . '/config/database.php';
}

// Dapatkan nama file & folder semasa
$current_file = basename($_SERVER['PHP_SELF']);
$dir = basename(dirname($_SERVER['PHP_SELF']));

// Senarai file public (boleh akses tanpa login)
$allowed_public = ['index.php', 'register.php', 'login.php'];

// Redirect ke login jika belum login dan cuba akses page protected
if (!isset($_SESSION['user_id']) && !in_array($current_file, $allowed_public)) {
    $login_path = ($dir === 'auth') ? 'login.php' : '../auth/login.php';
    header("Location: $login_path");
    exit;
}

// Tentukan root path untuk link homepage
$to_root = ($dir === '') ? '' : '../';

// Tentukan navigation ikut role/folder
if ($dir === 'student') {
    // Buang link Upload
    $role_nav = '
        <a class="nav-link" href="dashboard.php">Dashboard</a>';
    $logout_link = '../auth/logout.php';
} elseif ($dir === 'admin') {
    $role_nav = '<a class="nav-link" href="dashboard.php">Dashboard</a>';
    $logout_link = '../auth/logout.php';
} elseif ($dir === 'auth') {
    $role_nav = '';
    $logout_link = 'logout.php';
} else {
    $role_nav = '';
    $logout_link = 'auth/logout.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Student File Submission System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{padding-top:80px}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php echo $to_root; ?>index.php">HOMEPAGE</a>
        <div class="navbar-nav ms-auto">
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php echo $role_nav; ?>
                <a class="nav-link text-danger" href="<?php echo $logout_link; ?>">Logout</a>
            <?php else: ?>
                <a class="nav-link" href="<?php echo $to_root; ?>auth/register.php">Register</a>
                <a class="nav-link" href="<?php echo $to_root; ?>auth/login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
