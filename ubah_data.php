<?php 

session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }

    require("function.php");

    $id_buku = $_GET['id'];

    $query = query("SELECT * FROM buku WHERE id_buku = $id_buku")[0];
    $buku = $query;

     $query = query('SELECT * FROM kategori');
    $kategori = $query;

    
    if(isset($_POST['tombol_submit'])){
        
        // jika query hapus data yang ada di fungsi hapus_data() di function.php bernilai true (berhasil dihapus)
        // maka tampilkan alert bahwa data berhasil dihapus
        if(ubah_data($_POST) > 0){
            echo "
                <script>
                    alert('Data berhasil diubah di database!');
                    document.location.href = 'index.php';
                </script>
            ";
        }else{
            echo "
                <script>
                    alert('Data gagal diubah di database!');
                    document.location.href = 'index.php';
                </script>
            ";
        }

    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>

   <!-- NAVBAR SECTION START  -->
    <nav class="navbar navbar-expand-lg navbar-light white bg-danger">
        <div class="container">
            <a class="navbar-brand text-white" href="#">Daftar Data Buku</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                <a class="nav-link active text-white" aria-current="page" href="#">Data Buku</a>
                </li>
                <li class="nav-item">
                <a class="nav-link text-white" href="#">Link</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>
<!-- NAVBAR SECTION END  -->
   
   
    <div class="p-4 container">
        <div class="row">
            <h1 class="mb-2">Ubah Data Buku</h1>
            <a href="index.php" class="mb-2">Kembali</a>
            <div class="col-md-6">
                <form action="" method="POST" enctype="multipart/form-data">
                <!-- <form action="" method="POST"> -->
                    <!-- input text bayangan -->
                    <input type="hidden" class="form-control" name="id_buku" id="id_buku" value="<?= $buku['id_buku'] ?>" autocomplete="off">
                    
                     <div class="mb-3">
                        <label class="form-label fw-bold">Judul</label>
                        <input type="text" class="form-control" name="judul" id="judul" value="<?= $buku['judul'] ?>" placeholder="Judul Buku" autocomplete="off" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Penerbit</label>
                        <input type="text" class="form-control" name="penerbit" id="penerbit" value="<?= $buku['penerbit'] ?>" placeholder="Penerbit" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Penulis</label>
                        <input type="text" class="form-control" name="penulis" id="penulis" value="<?= $buku['penulis'] ?>" placeholder="Penulis" autocomplete="off" required>
                    </div>
                     <div class="mb-3">
                        <label class="form-label fw-bold">Stok</label>
                        <input type="text" class="form-control" name="stok" id="stok"value="<?= $buku['stok'] ?>" placeholder="Harga" autocomplete="off" required>
                    </div>
                   <div class="mb-3">
                <label class="form-label fw-bold">Kategori</label>
                <select class="form-control" name="id_kategori" id="id_kategori"value="<?= $buku['id_kategori'] ?>" required>
                    <option value="" disabled selected>-- Pilih Kategori --</option>
                     <?php foreach ($kategori as $ktgr): ?>
            <option value="<?= $ktgr['id_kategori'];?>"><?= $ktgr['nama_kategori'];?> </option>
        <?php endforeach ?>
                </select>
            </div>
                        <div class="mb-3">
                        <label class="form-label fw-bold">Gambar</label>
                        <input type="hidden"  name="gambarLama"  value="<?= $buku['gambar_buku'] ?>">
                        <input type="file" class="form-control" name="gambar_buku" id="gambar_buku" value="<?= $buku['gambar_buku'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <button type="submit" name="tombol_submit" class="btn-sm btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>