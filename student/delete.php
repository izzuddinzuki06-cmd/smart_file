<?php
session_start();
include '../config/database.php';

if (isset($_GET['id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'student') {
    $id = $_GET['id'];

    // Cari fail berdasarkan id & user
    $stmt = $pdo->prepare("SELECT file_path FROM submissions WHERE id=? AND user_id=?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $row = $stmt->fetch();

    if ($row) {
        
        if (file_exists($row['file_path'])) {
            unlink($row['file_path']);
        }

        // Padam rekod DB
        $stmt = $pdo->prepare("DELETE FROM submissions WHERE id=? AND user_id=?");
        if ($stmt->execute([$id, $_SESSION['user_id']])) {
            $_SESSION['notice'] = "File deleted successfully.";
        } else {
            $_SESSION['notice'] = "Failed to delete file from database.";
        }
    } else {
        $_SESSION['notice'] = "File not found or not owned by you.";
    }
}

header("Location: dashboard.php");
exit;
?>
