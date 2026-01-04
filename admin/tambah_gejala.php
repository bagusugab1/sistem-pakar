<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $kode = $_POST['kode_gejala'];
    $nama = $_POST['nama_gejala'];

    $sql = "INSERT INTO gejala (kode_gejala, nama_gejala) VALUES ('$kode', '$nama')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data Gejala berhasil disimpan!'); window.location='gejala.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Gejala</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Tambah Data Gejala</h4>
                </div>
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Kode Gejala</label>
                            <input type="text" name="kode_gejala" class="form-control" placeholder="Contoh: G01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Gejala</label>
                            <input type="text" name="nama_gejala" class="form-control" placeholder="Contoh: Demam Tinggi" required>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="gejala.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>