<?php
include '../konek.php';

$id_peminjaman = $_GET['id'] ?? '';

if ($id_peminjaman) {
    $query = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_peminjaman = '$id_peminjaman'");
    $data = mysqli_fetch_assoc($query);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $tanggal_pengembalian = $_POST['tanggal_pengembalian'];
        $status = $_POST['status'];

        $query_update = mysqli_query($conn, "UPDATE peminjaman SET tanggal_pengembalian = '$tanggal_pengembalian', status = '$status' WHERE id_peminjaman = '$id_peminjaman'");

        if ($query_update) {
            echo "<script>
                    alert('Data berhasil dikembalikan!');
                    window.location.href = '../index.php?page=tampilkan';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal mengembalikan data');
                    window.location.href = '../index.php?page=tampilkan';
                  </script>";
        }
    }
}
?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Kembalikan Buku</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Kembalikan Buku</li>
        </ol>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-book-return me-1"></i>
                Form Pengembalian Buku
            </div>
            <div class="card-body">
                <form action="index.php?page=kembalikan&id=<?php echo $id_peminjaman; ?>" method="post">
                    <div class="form-floating mb-3">
                        <input class="form-control" type="date" name="tanggal_pengembalian" value="<?php echo htmlspecialchars($data['tanggal_pengembalian'] ?? ''); ?>" required />
                        <label>Tanggal Pengembalian</label>
                    </div>

                    <div class="form-floating mb-3">
                        <select class="form-select" name="status" required>
                            <option value="Kembali" <?php if(($data['status'] ?? '') === 'Kembali') echo 'selected'; ?>>Kembali</option>
                            <option value="Terlambat" <?php if(($data['status'] ?? '') === 'Terlambat') echo 'selected'; ?>>Terlambat</option>
                        </select>
                        <label>Status</label>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="index.php?page=tampilkan" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>