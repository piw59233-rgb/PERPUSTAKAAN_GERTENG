<?php
session_start();
include __DIR__ . '/../konek.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php?page=tampilan-anggota');
    exit;
}

$id = (int)$_GET['id'];

$delete = mysqli_query($konek, "DELETE FROM anggota WHERE id=$id");

if ($delete) {
    echo "<script>alert('Data anggota berhasil dihapus.'); window.location.href = 'index.php?page=tampilan-anggota';</script>";
} else {
    echo "<script>alert('Gagal menghapus data anggota: " . mysqli_error($konek) . "'); window.location.href = 'index.php?page=tampilan-anggota';</script>";
}

