<?php
include '../config/session.php';
include '../config/database.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $pdo->prepare("SELECT file_path FROM submissions WHERE id=? AND user_id=?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $row = $stmt->fetch();

    if ($row && file_exists($row['file_path'])) {
        header("Content-Type: application/pdf");
        header("Content-Disposition: inline; filename=\"" . basename($row['file_path']) . "\"");
        readfile($row['file_path']);
        exit;
    } else {
        echo "File not found or not owned by you.";
    }
}
?>
