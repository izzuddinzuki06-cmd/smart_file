<?php
include '../config/session.php';
include '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $f = $_FILES['file'];
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));

    // Limit 2MB
    if ($ext === 'pdf' && $f['size'] <= 2097152) {
        $stored = uniqid('', true) . '.pdf';
        $path = '../uploads/' . $stored;

        if (!is_dir('../uploads')) {
            mkdir('../uploads', 0777, true);
        }

        if (move_uploaded_file($f['tmp_name'], $path)) {
            $stmt = $pdo->prepare("INSERT INTO submissions 
                (user_id, original_name, stored_name, file_path, file_size) 
                VALUES (?,?,?,?,?)");
            if ($stmt->execute([$_SESSION['user_id'], $f['name'], $stored, $path, $f['size']])) {
                // Notice upload success
                $_SESSION['notice'] = "Upload success: " . htmlspecialchars($f['name']);
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Database insert gagal.";
            }
        } else {
            $error = "Failed to move uploaded file. Error code: " . $f['error'];
        }
    } else {
        $error = "Invalid file (must be PDF under 2MB).";
    }
}
?>
