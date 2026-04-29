<?php
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tugas Form Login & Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .form-container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
  </head>
  <body>

<div class="container">
    <div class="form-container">
        <h2 class="text-center mb-4">Form Registrasi & Login</h2>
        <form method="POST" action="get_data.php">
            
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="inputnama" class="form-control" placeholder="Masukkan nama" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="inputemail" class="form-control" placeholder="nama@email.com" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="inputpassword" class="form-control" placeholder="Password" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Daftar</label>
                <input type="date" name="inputdate" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Pilih Role</label>
                <select name="inputrole" class="form-select">
                    <option value="Mahasiswa">Mahasiswa</option>
                    <option value="Dosen">Dosen</option>
                    <option value="Umum">Umum</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="inputalamat" class="form-control" rows="3" placeholder="Masukkan alamat..."></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Sumber Data</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="inputradio" id="radio1" value="Pemerintah">
                    <label class="form-check-label" for="radio1">Pemerintah</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="inputradio" id="radio2" value="Kampus" checked>
                    <label class="form-check-label" for="radio2">Kampus</label>
                </div>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="inputcheck" class="form-check-input" id="check1" value="Setuju">
                <label class="form-check-label" for="check1">Saya setuju dengan syarat dan ketentuan</label>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg">Submit Data</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>