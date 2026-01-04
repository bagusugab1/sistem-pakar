<?php
include '../koneksi.php';

if (isset($_POST['simpan_aturan'])) {
    $id_penyakit = $_POST['id_penyakit'];
    $id_gejala   = $_POST['id_gejala'];
    $cf_pakar    = $_POST['cf_pakar'];

    if (!empty($id_penyakit) && !empty($id_gejala) && !empty($cf_pakar)) {

        $cek = $conn->query("SELECT * FROM aturan WHERE id_penyakit='$id_penyakit' AND id_gejala='$id_gejala'");
        
        if ($cek->num_rows > 0) {
            echo "<script>alert('Aturan untuk penyakit dan gejala ini sudah ada!');</script>";
        } else {
            $sql = "INSERT INTO aturan (id_penyakit, id_gejala, cf_pakar) VALUES ('$id_penyakit', '$id_gejala', '$cf_pakar')";
            
            if ($conn->query($sql) === TRUE) {
                echo "<script>alert('Aturan berhasil ditambahkan!'); window.location='rule.php';</script>";
            } else {
                echo "<script>alert('Gagal menyimpan: " . $conn->error . "');</script>";
            }
        }
    } else {
        echo "<script>alert('Mohon lengkapi semua data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Aturan CF - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
</head>

<body>

    <div class="container-fluid">
        <div class="row flex-nowrap">
            <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-dark min-vh-100">
                <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white">
                    <span class="fs-5 d-none d-sm-inline fw-bold pb-3">Sistem Pakar</span>
                    <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start w-100">
                        <li class="nav-item w-100"><a href="penyakit.php" class="nav-link text-white"><i class="fas fa-virus"></i> <span class="d-none d-sm-inline ms-1">Penyakit</span></a></li>
                        <li class="nav-item w-100"><a href="gejala.php" class="nav-link text-white"><i class="fas fa-stethoscope"></i> <span class="d-none d-sm-inline ms-1">Gejala</span></a></li>
                        <li class="nav-item w-100"><a href="aturan.php" class="nav-link active"><i class="fas fa-book"></i> <span class="d-none d-sm-inline ms-1">Basis Aturan</span></a></li>
                        <li class="nav-item w-100 mt-4"><a href="#" onclick="logout()" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> <span class="d-none d-sm-inline ms-1">Logout</span></a></li>
                    </ul>
                </div>
            </div>

            <div class="col py-3 bg-light">
                <div class="container-fluid">
                    <h3>Basis Pengetahuan (Aturan & CF)</h3>
                    <p>Hubungkan Penyakit dengan Gejala dan tentukan nilai kepastian pakar (0.0 - 1.0).</p>

                    <div class="card mb-4 shadow-sm">
                        <div class="card-body">
                            <form id="formAturan" class="row g-3" method="POST" action="">
                                
                                <div class="col-md-4">
                                    <label class="form-label">Penyakit</label>
                                    <select class="form-select" name="id_penyakit" required>
                                        <option value="">-- Pilih Penyakit --</option>
                                        <?php
              
                                        $qp = $conn->query("SELECT * FROM penyakit ORDER BY nama_penyakit ASC");
                                        while ($dp = $qp->fetch_assoc()) {
                                            echo "<option value='" . $dp['id'] . "'>" . $dp['kode_penyakit'] . " - " . $dp['nama_penyakit'] . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Gejala</label>
                                    <select class="form-select" name="id_gejala" required>
                                        <option value="">-- Pilih Gejala --</option>
                                        <?php
                                        
                                        $qg = $conn->query("SELECT * FROM gejala ORDER BY nama_gejala ASC");
                                        while ($dg = $qg->fetch_assoc()) {
                                            echo "<option value='" . $dg['id'] . "'>" . $dg['kode_gejala'] . " - " . $dg['nama_gejala'] . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">Nilai CF Pakar</label>
                                    <input type="number" step="0.1" max="1" min="0" name="cf_pakar" class="form-control" placeholder="0.0 - 1.0" required>
                                </div>

                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" name="simpan_aturan" class="btn btn-primary w-100"><i class="fas fa-plus"></i> Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-body">
                            <table id="tableAturan" class="table table-striped" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Penyakit</th>
                                        <th>Gejala</th>
                                        <th width="10%">CF Pakar</th>
                                        <th width="10%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT aturan.id, penyakit.nama_penyakit, gejala.nama_gejala, aturan.cf_pakar 
                                            FROM aturan 
                                            JOIN penyakit ON aturan.id_penyakit = penyakit.id 
                                            JOIN gejala ON aturan.id_gejala = gejala.id
                                            ORDER BY penyakit.nama_penyakit ASC";

                                    $result = $conn->query($sql);
                                    $no = 1;

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                    ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo $row['nama_penyakit']; ?></td>
                                                <td><?php echo $row['nama_gejala']; ?></td>
                                                <td><?php echo $row['cf_pakar']; ?></td>
                                                <td>
                                                    <a href="hapus.php?id=<?php echo $row['id']; ?>&type=aturan" class="btn btn-sm btn-danger" onclick="return confirm('Hapus aturan ini?')"><i class="fas fa-trash"></i></a>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#tableAturan').DataTable();
        });

        function logout() {
            if (confirm('Yakin ingin keluar?')) {
                localStorage.removeItem('role');
                window.location.href = '../index.html';
            }
        }
    </script>

</body>
</html>