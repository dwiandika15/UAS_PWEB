<?php
session_start();
require_once "koneksi.php";

// Proteksi halaman login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['submit'])) {
    $nama_p      = $_POST['nama_p'];
    $harga_beli  = $_POST['harga_beli'];
    $harga_jual  = $_POST['harga_jual'];
    $stok        = $_POST['stok'];
    $status      = $_POST['status'];

    // Query INSERT data produk baru ke tabel products
    $query = "INSERT INTO products (nama_p, harga_beli, harga_jual, stok, status) 
              VALUES ('$nama_p', '$harga_beli', '$harga_jual', '$stok', '$status')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data produk berhasil ditambahkan!');
                window.location='dashboard.php'; 
              </script>";
        exit();
    } else {
        die("Gagal menyimpan data produk! Error: " . mysqli_error($conn));
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Project UAS | Tambah Produk</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <div class="content-wrapper" style="margin-left: 0px; padding: 20px;">
    <section class="content">
      <div class="container-fluid">
        <div class="row justify-content-center">
          <div class="col-md-6">
            <div class="card card-success">
              <div class="card-header">
                <h3 class="card-title">Tambah Data Produk Baru</h3>
              </div>
              
              <form role="form" action="" method="post">
                <div class="card-body">
                  <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_p" class="form-control" placeholder="Contoh: Ultra Milk" required>
                  </div>
                  <div class="form-group">
                    <label>Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control" required>
                  </div>
                  <div class="form-group">
                    <label>Harga Jual</label>
                    <input type="number" name="harga_jual" class="form-control" required>
                  </div>
                  <div class="form-group">
                    <label>Stok Awal</label>
                    <input type="number" name="stok" class="form-control" required>
                  </div>
                  <div class="form-group">
                    <label>Status Ketersediaan</label>
                    <select name="status" class="form-control">
                      <option value="1">Tersedia</option>
                      <option value="0">Habis</option>
                    </select>
                  </div>
                </div>

                <div class="card-footer">
                  <button type="submit" name="submit" class="btn btn-success">Simpan Produk</button>
                  <a href="dashboard.php" class="btn btn-default">Batal</a>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</div>
</body>
</html>