<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $kode = $_POST['kode_penyakit'];
    $nama = $_POST['nama_penyakit'];
    $ket  = $_POST['keterangan'];

    $sql = "INSERT INTO penyakit (kode_penyakit, nama_penyakit, keterangan) VALUES ('$kode', '$nama', '$ket')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data berhasil disimpan!'); window.location='penyakit.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan: " . $conn->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Penyakit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Tambah Data Penyakit</h4>
                </div>
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Kode Penyakit</label>
                            <input type="text" name="kode_penyakit" class="form-control" placeholder="Contoh: P01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Penyakit</label>
                            <input type="text" name="nama_penyakit" class="form-control" placeholder="Contoh: Influenza" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keterangan / Solusi</label>
                            <textarea name="keterangan" class="form-control" rows="4" placeholder="Masukkan deskripsi penyakit dan solusi penanganannya..." required></textarea>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="penyakit.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" name="simpan" class="btn btn-success">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>