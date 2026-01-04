<?php
include '../koneksi.php';
$sql = "SELECT * FROM penyakit ORDER BY kode_penyakit ASC";
$result = $conn->query($sql);
$no = 1;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penyakit - Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

    <style>
        .sidebar-container {
            min-height: 100vh;
        }

        .nav-pills .nav-link.active {
            background-color: #0d6efd;
            color: white;
        }

        .nav-pills .nav-link {
            color: white;
        }

        .nav-pills .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row flex-nowrap">

            <div class="container-fluid">
                <div class="row flex-nowrap">
                    <!-- Side Bar -->
                    <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-dark min-vh-100">
                        <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white">
                            <span class="fs-5 d-none d-sm-inline fw-bold pb-3">Sistem Pakar</span>
                            <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start w-100">
                                <li class="nav-item w-100"><a href="#" class="nav-link active"><i class="fas fa-book"></i> <span class="d-none d-sm-inline ms-1">Penyakit</span></a></li>
                                <li class="nav-item w-100"><a href="gejala.php" class="nav-link text-white"><i class="fas fa-virus"></i> <span class="d-none d-sm-inline ms-1">Gejala</span></a></li>
                                <li class="nav-item w-100"><a href="rule.php" class="nav-link text-white"><i class="fas fa-stethoscope"></i> <span class="d-none d-sm-inline ms-1">Basis Aturan</span></a></li>
                                <li class="nav-item w-100 mt-4"><a href="#" onclick="logout()" class="nav-link text-danger"><i class="fas fa-sign-out-alt"></i> <span class="d-none d-sm-inline ms-1">Logout</span></a></li>
                            </ul>
                        </div>
                    </div>
                    <!-- Side Bar End -->

                    <div class="col py-3 bg-light">
                        <div class="container-fluid">
                            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                                <h1 class="h2">Data Penyakit</h1>
                                <a href="tambah_penyakit.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Penyakit</a>
                            </div>

                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <table id="tablePenyakit" class="table table-striped" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Kode</th>
                                                <th>Nama Penyakit</th>
                                                <th>Keterangan</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($result->num_rows > 0) {
                                                while ($row = $result->fetch_assoc()) {
                                            ?>
                                                    <tr>
                                                        <td><?php echo $no++; ?></td>

                                                        <td><?php echo $row['kode_penyakit']; ?></td>

                                                        <td><?php echo $row['nama_penyakit']; ?></td>

                                                        <td><?php echo $row['keterangan']; ?></td>

                                                        <td>
                                                            <a href="edit_penyakit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning text-white">
                                                                <i class="fas fa-edit"></i>
                                                            </a>

                                                            <a href="hapus_penyakit.php?id=<?php echo $row['id']; ?>"
                                                                class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Yakin ingin menghapus data penyakit ini?')">
                                                                <i class="fas fa-trash"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                            <?php
                                                }
                                            } ?>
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
                    $('#tablePenyakit').DataTable();
                });
            </script>

</body>

</html>