<?php
include 'koneksi.php'
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnosa Penyakit - User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Sistem Pakar CF</a>
            <div class="ms-auto">
                <span class="text-white me-3">Halo, Pengguna</span>
                <button onclick="logout()" class="btn btn-sm btn-light text-primary">Logout</button>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Pilih Gejala yang Anda Rasakan</h5>
                    </div>
                    <div class="card-body">
                        <form action="hasil.php" method="POST">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th width="50">Pilih</th>
                                        <th>Nama Gejala</th>
                                        <th>Tingkat Keyakinan (Kondisi)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT * FROM gejala";
                                    $result = $conn->query($sql);
                                    while ($row = $result->fetch_assoc()) {
                                    ?>
                                        <tr>
                                            <td class="text-center">
                                                <input type="checkbox" name="gejala[]" value="<?php echo $row['id']; ?>">
                                            </td>
                                            <td><?php echo $row['nama_gejala']; ?></td>
                                            <td>
                                                <select name="kondisi[<?php echo $row['id']; ?>]" class="form-select form-select-sm">
                                                    <option value="0.2">Sedikit Yakin (0.2)</option>
                                                    <option value="0.4">Cukup Yakin (0.4)</option>
                                                    <option value="0.6">Yakin (0.6)</option>
                                                    <option value="0.8">Sangat Yakin (0.8)</option>
                                                    <option value="1.0">Pasti (1.0)</option>
                                                </select>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                            <button type="submit" class="btn btn-success w-100">Proses Diagnosa</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function logout() {
            localStorage.removeItem('role');
            window.location.href = 'index.html';
        }

        function hitungCF() {

            let cf_total = 0;
            let kombinasi = [];

            const inputs = document.querySelectorAll('tbody tr');

            inputs.forEach(row => {
                const checkbox = row.querySelector('.gejala-check');
                const select = row.querySelector('.cf-user');

                if (checkbox.checked) {
                    let cf_user = parseFloat(select.value);

                    let cf_pakar = 0;
                    if (checkbox.value == 'G001') cf_pakar = 0.8;
                    if (checkbox.value == 'G002') cf_pakar = 0.6;
                    if (checkbox.value == 'G003') cf_pakar = 0.9;

                    let cf_gejala = cf_user * cf_pakar;

                    kombinasi.push(cf_gejala);
                }
            });

            if (kombinasi.length === 0) {
                alert("Pilih minimal satu gejala!");
                return;
            }

            let cf_gabungan = 0;

            if (kombinasi.length > 0) cf_gabungan = kombinasi[0];

            for (let i = 1; i < kombinasi.length; i++) {
                let cf_baru = kombinasi[i];
                cf_gabungan = cf_gabungan + (cf_baru * (1 - cf_gabungan));
            }

            const persentase = (cf_gabungan * 100).toFixed(2);

            document.getElementById('hasilOutput').innerHTML = `
            <div class="alert alert-success">
                <h5 class="alert-heading">Demam Berdarah</h5>
                <p class="display-4 fw-bold">${persentase}%</p>
                <p>Tingkat Keyakinan: ${cf_gabungan.toFixed(4)}</p>
            </div>
            <p class="small text-muted">Berdasarkan gejala yang dipilih.</p>
        `;
        }
    </script>

</body>

</html>