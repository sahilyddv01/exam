<?php
// server.php

$uploadDir = 'uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $filename = basename($_FILES['file']['name']);
    $targetFile = $uploadDir . $filename;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFile)) {
        echo "<p style='font-family: Poppins; color: green; text-align: center;'>✅ File uploaded successfully!</p>";
    } else {
        echo "<p style='font-family: Poppins; color: red; text-align: center;'>❌ Error uploading file.</p>";
    }
    echo "<div style='text-align:center; margin-top:20px;'><a href='upload.html'>⬅ Back to Upload</a></div>";
} else {
    echo "<p style='font-family: Poppins; color: red; text-align: center;'>No file selected.</p>";
    echo "<div style='text-align:center; margin-top:20px;'><a href='upload.html'>⬅ Back to Upload</a></div>";
}
?>f