<?php 
include '../includes/header.php'; ?>

<h2>Student Dashboard</h2>

<?php
// Papar notice upload success jika ada
if (isset($_SESSION['notice'])) {
    echo "<div class='alert alert-success'>" . $_SESSION['notice'] . "</div>";
    unset($_SESSION['notice']); // buang selepas papar
}
?>

<div class="card mb-4">
    <div class="card-header">Upload Assignment</div>
    <div class="card-body">
        <form action="upload.php" method="POST" enctype="multipart/form-data" id="uploadForm">
            <input type="file" name="file" id="fileInput" class="form-control" accept=".pdf" required>
            <button type="submit" class="btn btn-primary mt-3">Upload PDF (max 2MB)</button>
        </form>
    </div>
</div>

<h4>Your Files</h4>
<input type="text" id="search" class="form-control mb-3" placeholder="Live search file name" onkeyup="liveSearch()">
<div id="results"></div>

<script>
function liveSearch() {
    let q = document.getElementById('search').value;
    fetch('../ajax/search.php?q=' + encodeURIComponent(q))
    .then(r => r.text())
    .then(data => document.getElementById('results').innerHTML = data);
}

document.getElementById('uploadForm').addEventListener('submit', function(e) {
    let file = document.getElementById('fileInput').files[0];
    if (file.type !== 'application/pdf') {
        alert('PDF only');
        e.preventDefault();
        return;
    }
    if (file.size > 2097152) {
        alert('Max 2MB');
        e.preventDefault();
    }
});
</script>

<?php include '../includes/footer.php'; ?>
