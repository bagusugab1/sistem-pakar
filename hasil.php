<?php
include 'koneksi.php';

if (!isset($_POST['gejala'])) {
   
    echo "
    <div style='text-align:center; margin-top:50px;'>
        <h3>Akses Ditolak!</h3>
        <p>Anda belum memilih gejala apapun.</p>
        <a href='diagnosa.php'>Kembali ke Diagnosa</a>
    </div>
    ";
    exit;
}

$gejala_selected = $_POST['gejala'];
$kondisi_user    = $_POST['kondisi'];

$penyakit_cf = []; 
$info_penyakit = []; 


if(empty($gejala_selected)){
    echo "<script>alert('Pilih minimal satu gejala!'); window.location='diagnosa.php';</script>";
    exit;
}

foreach($gejala_selected as $id_gejala) {
    
    $cf_user = isset($kondisi_user[$id_gejala]) ? $kondisi_user[$id_gejala] : 0;

    $sql = "SELECT id_penyakit, cf_pakar FROM aturan WHERE id_gejala = '$id_gejala'";
    $result = $conn->query($sql);

    while($row = $result->fetch_assoc()) {
        $id_penyakit = $row['id_penyakit'];
        $cf_pakar    = $row['cf_pakar'];

        $cf_gejala = $cf_user * $cf_pakar;

        if(isset($penyakit_cf[$id_penyakit])) {
            $cf_old = $penyakit_cf[$id_penyakit];
            $cf_new = $cf_gejala;
            
            $cf_combine = $cf_old + ($cf_new * (1 - $cf_old));

            $penyakit_cf[$id_penyakit] = $cf_combine;

        } else {
            $penyakit_cf[$id_penyakit] = $cf_gejala;
        }
    }
}

arsort($penyakit_cf); 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Diagnosa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Hasil Analisa Diagnosa</h3>
        <a href="diagnosa.php" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            
            <?php if(count($penyakit_cf) > 0): ?>
                <table class="table table-hover table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Penyakit</th>
                            <th>Nilai CF</th>
                            <th>Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach($penyakit_cf as $id_penyakit => $nilai_cf) {
                            $q = $conn->query("SELECT * FROM penyakit WHERE id='$id_penyakit'");
                            $d = $q->fetch_assoc();
                            $persen = $nilai_cf * 100;
                        ?>
                        <tr>
                            <td>
                                <strong><?php echo $d['nama_penyakit']; ?></strong><br>
                                <small class="text-muted"><?php echo $d['kode_penyakit']; ?></small>
                            </td>
                            <td><?php echo number_format($nilai_cf, 4); ?></td>
                            <td><?php echo number_format($persen, 2); ?>%</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <?php
                // KESIMPULAN
                $id_tertinggi = array_key_first($penyakit_cf);
                $nilai_tertinggi = $penyakit_cf[$id_tertinggi];
                
                $q_top = $conn->query("SELECT * FROM penyakit WHERE id='$id_tertinggi'");
                $d_top = $q_top->fetch_assoc();
                ?>
                
                <div class="alert alert-success mt-4">
                    <h4 class="alert-heading"><i class="fas fa-check-circle"></i> Hasil Diagnosa Tertinggi</h4>
                    <hr>
                    <p class="mb-0">
                        Berdasarkan gejala yang Anda pilih, sistem mendeteksi kemungkinan terbesar Anda mengalami:
                    </p>
                    <h2 class="display-6 fw-bold mt-2 text-success"><?php echo $d_top['nama_penyakit']; ?></h2>
                    <p class="fs-5">Tingkat Kepercayaan: <strong><?php echo number_format($nilai_tertinggi * 100, 2); ?>%</strong></p>
                    <hr>
                    <p><strong>Saran/Solusi:</strong><br> <?php echo $d_top['keterangan']; ?></p>
                </div>

            <?php else: ?>
                <div class="alert alert-warning">
                    Tidak ada penyakit yang cocok dengan kombinasi gejala yang Anda pilih.
                </div>
            <?php endif; ?>

            <div class="mt-4 text-center">
                <a href="diagnosa.php" class="btn btn-primary btn-lg">Diagnosa Ulang</a>
            </div>

        </div>
    </div>
</div>

</body>
</html>