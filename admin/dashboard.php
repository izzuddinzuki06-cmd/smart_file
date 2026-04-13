<?php 
include '../includes/header.php'; ?>
<h2>Admin Dashboard</h2>

<?php
// Papar notice upload success jika ada (contoh bila student upload)
if (isset($_SESSION['notice'])) {
    echo "<div class='alert alert-success'>" . $_SESSION['notice'] . "</div>";
    unset($_SESSION['notice']);
}

// Query semua fail dengan nama student
$stmt = $pdo->prepare("SELECT s.*, u.name AS student_name 
                       FROM submissions s 
                       JOIN users u ON s.user_id = u.id 
                       ORDER BY s.upload_date DESC");
$stmt->execute();

echo '<input type="text" id="search" class="form-control mb-3" 
       placeholder="Live search file name" onkeyup="liveSearch()">';
echo '<div id="results">';

echo '<table class="table">
<thead>
<tr>
    <th>File</th>
    <th>Size</th>
    <th>Date</th>
    <th>Student</th>
    <th>Action</th>
</tr>
</thead><tbody>';

while ($row = $stmt->fetch()) {
    echo '<tr>
        <td>' . htmlspecialchars($row['original_name']) . '</td>
        <td>' . $row['file_size'] . '</td>
        <td>' . $row['upload_date'] . '</td>
        <td>' . htmlspecialchars($row['student_name']) . '</td>
        <td><a href="' . htmlspecialchars($row['file_path']) . '" 
               class="btn btn-sm btn-success">Download</a></td>
    </tr>';
}

echo '</tbody></table></div>';
?>

<script>
function liveSearch() {
    let q = document.getElementById('search').value;
    fetch('../ajax/search.php?q=' + encodeURIComponent(q))
    .then(r => r.text())
    .then(data => document.getElementById('results').innerHTML = data);
}
</script>

<?php include '../includes/footer.php'; ?>
