<?php
include __DIR__ . '/../konek.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// proses tambah anggota
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($konek, $_POST["nama_anggota"]);
    $alamat = mysqli_real_escape_string($konek, $_POST["alamat"]);
    $jenis_kelamin = mysqli_real_escape_string($konek, $_POST["jenis_kelamin"]);
    $email = mysqli_real_escape_string($konek, $_POST["email"]);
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

    $insert = mysqli_query(
        $konek,
        "INSERT INTO anggota (nama_anggota, alamat, jk, gmail) VALUES ('$nama', '$alamat', '$jenis_kelamin', '$email')"
    );

    if (!$insert) {
        die('SQL Error: ' . mysqli_error($konek));
    }

    if ($insert) {
        echo "<script>alert('Data anggota berhasil ditambahkan.'); window.location.href = 'index.php?page=tampilan-anggota';</script>";
        exit;
    }

    echo "<script>alert('Gagal menambahkan data anggota.');</script>";
}
?>

<main>

    <div class="container-fluid px-4">
        <h1 class="mt-4">Tambah Anggota</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Tambah Anggota</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-book me-1"></i>
                Form Tambah Anggota
            </div>

            <div class="card-body">
                <form action="Tambah_anggota.php" method="post" enctype="multipart/form-data">
                    <div class="form-floating mb-3">
                        <input type="file" class="form-control" name="foto" accept="image/*" />
                        <label>Foto</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="inputName" type="text" placeholder="Masukkan Nama Anggota" name="nama_anggota" />
                        <label for="inputName">Nama Anggota</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="inputAlamat" type="text" placeholder="Masukkan Alamat Anggota" name="alamat" />
                        <label for="inputAlamat">Alamat Anggota</label>
                    </div>
                    <div class="form-floating mb-3">
                        <select class="form-control" id="inputJenisKelamin" name="jenis_kelamin" required>
                            <option value="" disabled selected>Pilih Jenis Kelamin</option>
                            <option value="pria">Pria</option>
                            <option value="wanita">Wanita</option>
                        </select>
                        <label for="inputJenisKelamin">Jenis Kelamin</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input class="form-control" id="inputEmail" type="email" placeholder="Masukkan Email" name="email" />
                        <label for="inputEmail">Email</label>
                    </div>

                    <div class="mt-4 mb-8">
                        <div class="d-flex justify-content-between">
                            <input type="submit" class="btn btn-primary btn-block" value="Tambah Anggota">
                            <input type="reset" class="btn btn-danger btn-block" value="reset data">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
