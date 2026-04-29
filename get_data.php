<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Data Input</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .result-container { max-width: 700px; margin: 50px auto; }
    </style>
  </head>
  <body>

<div class="container result-container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Konfirmasi Data Input</h4>
        </div>
        <div class="card-body">
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $nama=htmlspecialchars($_POST['inputnama']);
                $email=htmlspecialchars($_POST['inputemail']);
                $password=htmlspecialchars($_POST['inputpassword']);
                $date=htmlspecialchars($_POST['inputdate']);
                $role=htmlspecialchars($_POST['inputrole']);
                $alamat=htmlspecialchars($_POST['inputalamat']);
                $radio=htmlspecialchars($_POST['inputradio']);
                $check=isset($_POST['inputcheck']) ? $_POST['inputcheck'] : "Tidak Centang";

                echo '<table class="table table-striped table-bordered mt-3">';
                echo '<tbody>';
                echo "<tr><th width='30%'>Nama Lengkap</th><td>$nama</td></tr>";
                echo "<tr><th>Email</th><td>$email</td></tr>";
                echo "<tr><th>Password</th><td><span class='badge bg-secondary'>Tersimpan Aman</span></td></tr>";
                echo "<tr><th>Tanggal Daftar</th><td>$date</td></tr>";
                echo "<tr><th>Role</th><td><span class='badge bg-info text-dark'>$role</span></td></tr>";
                echo "<tr><th>Alamat</th><td>" . nl2br($alamat) . "</td></tr>";
                echo "<tr><th>Sumber Data</th><td>$radio</td></tr>";
                echo "<tr><th>Status Persetujuan</th><td>" . ($check == 'Setuju' ? '<span class="text-success">Setuju</span>' : '<span class="text-danger">Tidak Setuju</span>') . "</td></tr>";
                echo '</tbody>';
                echo '</table>';
            } else {
                echo '<div class="alert alert-warning">Tidak ada data yang dikirim.</div>';
            }
            ?>
        </div>
        <div class="card-footer text-center">
            <a href="login_register.php" class="btn btn-outline-primary btn-sm">Kembali ke Form</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>