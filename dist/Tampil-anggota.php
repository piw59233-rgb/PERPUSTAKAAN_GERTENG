<?php
include __DIR__ . '/../konek.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Daftar Anggota</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Daftar Anggota</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-users me-1"></i>
                Data Anggota
            </div>
            <div class="card-body">
                <table id="datatablesSimple" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nama Anggota</th>
                            <th>Alamat</th>
                            <th>Jenis Kelamin</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM anggota";
                        $result = mysqli_query($konek, $sql);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $id = isset($row['id']) ? (int)$row['id'] : 0;
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($row['nama_anggota'] ?? '') . "</td>";
                                echo "<td>" . htmlspecialchars($row['alamat'] ?? '') . "</td>";
                                echo "<td>" . htmlspecialchars($row['jk'] ?? '') . "</td>";
                                echo "<td>" . htmlspecialchars($row['gmail'] ?? '') . "</td>";
                                echo "<td>";
                                echo "<a href='edit-anggota.php?id=" . $id . "' class='btn btn-sm btn-warning me-1'>Edit</a>";
                                echo "<a href='hapus-anggota.php?id=" . $id . "' class='btn btn-sm btn-danger' onclick=\"return confirm('Hapus anggota ini?');\">Hapus</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>Tidak ada data anggota.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="js/scripts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
<script src="assets/demo/chart-area-demo.js"></script>
<script src="assets/demo/chart-bar-demo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>
</body>
</html>

