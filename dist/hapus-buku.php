<?php
session_start();
include __DIR__ . '/../konek.php';

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php?page=tampilan-buku');
    exit;
}

$id = intval($_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM buku WHERE id = $id");
$buku = mysqli_fetch_array($query);

// Check if book exists
if (!$buku) {
    header('Location: index.php?page=tampilan-buku');
    exit;
}

// Delete the photo if exists
if (!empty($buku['foto'])) {
    $uploadDir = __DIR__ . '/uploads';
    $photoPath = $uploadDir . '/' . $buku['foto'];
    if (file_exists($photoPath)) {
        unlink($photoPath);
    }
}

// Delete the record
$delete = mysqli_query($conn, "DELETE FROM buku WHERE id=$id");

if ($delete) {
    echo "<script>alert('Data buku berhasil dihapus.'); window.location.href = 'index.php?page=tampilan-buku';</script>";
} else {
    echo "<script>alert('Gagal menghapus data buku: " . mysqli_error($conn) . "'); window.location.href = 'index.php?page=tampilan-buku';</script>";
}
?>
