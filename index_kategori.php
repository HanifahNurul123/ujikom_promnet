<?php
     require("function.php");
    // $buku = query("SELECT * FROM buku");

  
// INI YANG DI PAKE BUAT KATEGORI
//     $query = query(
//         "SELECT
//         buku.*,
//         kategori.kategori
//         FROM buku
//         INNER JOIN kategori ON buku.id_kategori = kategori.id_kategori
//         ORDER BY produk.tanggal_input DESC
//         ");

    $query = query("SELECT * FROM kategori");
    $kategori = $query;

        // untuk search
   // Di kategori.php

if (isset($_POST['tombol_search'])) {
    // Fungsi ini yang HARUS didefinisikan di function.php
    $kategori = search_kategori($_POST['keyword']); 
} else {
    // Logika default untuk menampilkan semua kategori
    $kategori = query("SELECT * FROM kategori");
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sims</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>

 <!-- NAVBAR SECTION START  -->
    <nav class="navbar navbar-expand-lg navbar-light white bg-danger">
        <div class="container">
            <a class="navbar-brand text-white" href="#">Daftar Kategori Buku</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                <a class="nav-link text-white" href="index.php">Daftar Buku</a>
                </li>
                <li class="nav-item">
                <a class="nav-link text-white" href="logout.php">LOGOUT</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>
<!-- NAVBAR SECTION END  -->

<!-- CONTENT SECTION START -->

<section class="p-3">
    <div class="container">


  <h1>Kategori Buku</h1>

            <div class="d-flex justify-content-between align-items-center">
                <a href="tambah_data_kategori.php">
                    <button class="mb-2 btn-sm btn-primary">Tambah Data</button>
                </a>

  <form action="" method="POST">
    <div class="input-group">
        <input type="text" name="keyword" placeholder="Cari kategori..." autocomplete="off">
        <button type="submit" name="tombol_search">Cari</button>
    </div>
</form>
            </div>

            <table class="table table-striped table-hover">
    <tr>
        <th>No</th>
        <th>Id Kategori</th>
        <th>Nama_Kategori</th>
        <th>Deskripsi</th>
        <th>Tanggal</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>
    <?php foreach ($kategori as $data): ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $data['id_kategori']; ?></td>
        <td><?= $data['nama_kategori']; ?></td>
        <td><?= $data['deskripsi']; ?></td>
        <td><?= $data['tanggal']; ?></td>
        <td>
        <a href="ubah_data_kategori.php?id=<?= $data['id_kategori'] ?>">
         <button class="btn-sm btn-success">Edit</button>
        </a>
                            
        <a href="hapus_data_kategori.php?id=<?= $data['id_kategori'] ?>">
          <button class="btn-sm btn-danger">Hapus</button>
        </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>



        </div>
    </section>
     <!-- CONTENT SECTION END -->

    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>