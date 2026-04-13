<?php
include '../config/session.php';
include '../config/database.php';

$q = $_GET['q'] ?? '';

if (isset($_SESSION['role']) && $_SESSION['role'] === 'student') {
    if (!isset($_SESSION['user_id'])) {
        die("User not logged in.");
    }
    $stmt = $pdo->prepare("SELECT * FROM submissions WHERE user_id=? AND original_name LIKE ?");
    $stmt->execute([$_SESSION['user_id'], "%$q%"]);
} else {
    $stmt = $pdo->prepare("SELECT s.*, u.name AS student_name 
                           FROM submissions s 
                           JOIN users u ON s.user_id=u.id 
                           WHERE original_name LIKE ?");
    $stmt->execute(["%$q%"]);
}

echo '<table class="table"><thead><tr><th>File</th><th>Size</th><th>Date</th><th>Action</th></tr></thead><tbody>';

if ($stmt->rowCount() === 0) {
    echo '<tr><td colspan="4">No files found</td></tr>';
}

while ($row = $stmt->fetch()) {
    echo '<tr>
            <td>' . htmlspecialchars($row['original_name']) . '</td>
            <td>' . $row['file_size'] . '</td>
            <td>' . $row['upload_date'] . '</td>
            <td>';
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'student') {
        // Tambah View + Delete
        echo '<a href="view.php?id=' . $row['id'] . '" 
                 class="btn btn-sm btn-info" target="_blank">View</a> ';
        echo '<a href="delete.php?id=' . $row['id'] . '" 
                 class="btn btn-sm btn-danger" 
                 onclick="return confirm(\'Are you sure you want to delete this file?\')">Delete</a>';
    } else {
        // Admin boleh download
        echo '<a href="' . htmlspecialchars($row['file_path']) . '" 
                 class="btn btn-sm btn-success" target="_blank">Download</a>';
    }
    echo '</td></tr>';
}

echo '</tbody></table>';
?>
