<?php
include __DIR__ . '/../konek.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = mysqli_real_escape_string($konek, $_POST["judul"]);
    $penulis = mysqli_real_escape_string($konek, $_POST["penulis"]);
    $penerbit = mysqli_real_escape_string($konek, $_POST["penerbit"]);
    $tahun_terbit  = mysqli_real_escape_string($konek, $_POST["tahun_terbit"]);
    $foto = null;

    if (!empty($_FILES["foto"]["name"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK) {
        $originalName = basename($_FILES["foto"]["name"]);
        $tmp = $_FILES["foto"]["tmp_name"];
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (in_array($ext, $allowed, true)) {
            $uploadDir = __DIR__ . '/uploads';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $foto_baru = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', $originalName);
            $path = $uploadDir . '/' . $foto_baru;

            if (move_uploaded_file($tmp, $path)) {
                $foto = $foto_baru;
            } else {
                echo "<script>alert('Gagal mengunggah foto. Periksa permissions folder uploads.');</script>";
            }
        } else {
            echo "<script>alert('Format file tidak valid. Hanya JPG, JPEG, dan PNG yang diperbolehkan.');</script>";
            exit;
        }
    }

    $fotoValue = $foto !== null ? "'" . mysqli_real_escape_string($konek, $foto) . "'" : 'NULL';
    $insert = mysqli_query($konek, "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, foto) VALUES ('$judul', '$penulis', '$penerbit', '$tahun_terbit', $fotoValue)");

    if ($insert) {
        echo "<script>alert('Data buku berhasil ditambahkan.'); window.location.href = 'index.php?page=tampilan-buku';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data buku.');</script>";
    }
}
?>

            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Tambah Buku</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Tambah Buku</li>
                    </ol>

                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-book me-1"></i>
                            Form Tambah Buku
                        </div>
                        <div class="card-body">
                            <form action="Tambah-bukup.php" method="post" enctype="multipart/form-data">
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="inputName" type="text" placeholder="Masukkan Nama Buku" name="judul" /> <label for="inputName">Judul Buku</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="inputPenulis" type="text" placeholder="Masukkan Nama Penulis" name="penulis" /> <label for="inputPenulis">Penulis</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="inputPenerbit" type="text" placeholder="Masukkan Nama Penerbit" name="penerbit" /> <label for="inputPenerbit">Penerbit</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="inputTahun" type="number" placeholder="Masukkan Tahun Terbit" name="tahun_terbit" /> <label for="inputTahun">Tahun Terbit</label>
                                </div>
                                <div class="form-floating mb-3">
                                    <input type="file" class="form-control" name="foto" accept="image/*"> <label for="inputImage">Foto Cover Buku</label>
                                </div>
                                <div class="mt-4 mb-8">
                                    <div class="d-flex justify-content-between">
                                        <input type="submit" class="btn btn-primary btn-block" value="Tambah Buku">
                                        <input type="reset" class="btn btn-danger btn-block" value="reset data">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Your Website 2023</div>
                        <div>
                            <a href="#">Privacy Policy</a>
                            &middot;
                            <a href="#">Terms &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
</body>

</html>