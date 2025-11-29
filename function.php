<?php 


// koneksi ke database
// var conn = fungsi koneksi("nama_host", "username", "password", "nama_db"); 
// cara cek username di db mysql dengan CMD --> select user();
$conn = mysqli_connect("localhost", "root", "", "sims");

// fungsi untuk menampilkan data dari database
function query($query){
    global $conn;

	$result = mysqli_query($conn, $query);
	$rows = [];
	while( $row = mysqli_fetch_assoc($result) ) {
		$rows[] = $row;
	}
	return $rows;
}

// fungsi untuk menambahkan data ke database
function tambah_data($data){
    global $conn;

    $judul = $data['judul'];
    $penulis = $data['penulis'];
    $penerbit = $data['penerbit'];
    $tahun_terbit = $data['tahun_terbit'];
    $id_kategori = $data['id_kategori'];
    $gambar = $data['gambar'];

    // upload gambar
    $gambar = upload_gambar($Judul);  // outputnya adalah nim_nama.eksentsi
    if( !$gambar ) {
        return false;
    }


    $query = "INSERT INTO buku (Judul, Penulis, Penerbit, Tahun_terbit, id_kategori, Gambar)
                  VALUES ('$Judul', '$Penulis', '$Penerbit', '$Tahun_terbit', '$id_kategori', '$gambar')";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}

// tambah data kategori
function tambah_data_kategori($data){
    global $conn;

    $id_kategori = $data['id_kategori'];
    $nama_kategori = $data['nama_kategori'];
    $deskripsi = $data['deskripsi'] ?? ''; 


  $query = "INSERT INTO kategori (id_kategori, nama_kategori, deskripsi)
              VALUES ('$id_kategori', '$nama_kategori', '$deskripsi')";

    mysqli_query($conn, $query);    
}
// fungsi untuk menambahkan data kategori
// function tambah_data_kategori($data){
   

// fungsi untuk menghapus data dari database
function hapus_data($id_buku){
    global $conn;

    $query = "DELETE FROM buku WHERE id_buku = $id_buku";

    $result = mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}

// fungsi untuk menghapus data kategori
// Di file function.php

function hapus_data_kategori($id){
    global $conn;
    
    // 1. (Opsional/Amannya): Hapus dulu semua data buku yang menggunakan ID kategori ini
    $query_buku = "DELETE FROM buku WHERE id_kategori = $id";
    mysqli_query($conn, $query_buku);
    
    // 2. Sekarang hapus kategorinya
    $query_kategori = "DELETE FROM kategori WHERE id_kategori = $id";
    mysqli_query($conn, $query_kategori);
    
    return mysqli_affected_rows($conn);
}

// fungsi untuk mengubah data dari database
function ubah_data($data){
    global $conn;

    $id_buku = $data['id_buku'];
    $Judul = $data['judul'];
    $Deskripsi = $data['penulis'];
    $Penerbit = $data['penerbit'];
    $Tahun_terbit = $data['tahun_terbit'];
    $id_kategori = $data['id_kategori'];
    $Stok = $data['stok'];

    // $gambar = $data['Gambar'];
   // DI FILE function.php

// DI FILE function.php

function upload() {
    $namaFile = $_FILES['gambar_buku']['name'];
    $ukuranFile = $_FILES['gambar_buku']['size'];
    $error = $_FILES['gambar_buku']['error'];
    $tmpName = $_FILES['gambar_buku']['tmp_name'];

    // 1. Cek apakah tidak ada gambar yang diupload (Error 4)
    if( $error === 4 ) {
        echo "<script>alert('Pilih gambar buku terlebih dahulu!');</script>";
        return false;
    }

    // 2. Cek apakah yang diupload adalah gambar yang valid
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png', 'gif', 'webp']; // Menambah ekstensi lain
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));

    // Cek apakah ekstensi valid
    if( !in_array($ekstensiGambar, $ekstensiGambarValid) ) {
        echo "<script>alert('Ekstensi file tidak didukung! Pilih JPG, JPEG, PNG, GIF, atau WEBP.');</script>";
        return false; // **INI KEMUNGKINAN BESAR SUMBER ERROR ANDA**
    }
    
    // Opsional: Cek tipe mime (lebih ketat, tapi bisa dihapus jika menyebabkan masalah)
    // $tipeMime = mime_content_type($tmpName);
    // if (!in_array($tipeMime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {
    //     echo "<script>alert('File yang diupload bukan tipe gambar yang valid!');</script>";
    //     return false;
    // }

    // 3. Cek ukuran file (Maksimal 5MB)
    if( $ukuranFile > 5000000 ) { 
        echo "<script>alert('Ukuran gambar terlalu besar! (Maks 5MB)');</script>";
        return false;
    }

    // 4. Lolos pengecekan, siap diupload
    // Generate nama gambar baru unik
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.' . $ekstensiGambar; // Tambahkan ekstensi

    // Pindahkan file
    // Pastikan folder 'img/' SUDAH ADA di root proyek Anda
    if (move_uploaded_file($tmpName, 'img/' . $namaFileBaru)) {
        return $namaFileBaru;
    } else {
        // Jika gagal pindah (misal: permission folder)
        echo "<script>alert('Gagal memindahkan file. Cek permission folder img/');</script>";
        return false;
    }
}

    $query = "UPDATE buku SET
                -- id_buku = '$id_buku',
                Judul = '$Judul',
                Deskripsi = '$Deskripsi',
                Penerbit = '$Penerbit',
                Penulis = '$Penulis',
                Harga = '$Harga',
                id_kategori = '$id_kategori',
                gambar = '$gambar'
              WHERE id_buku = $id_buku
             ";

     $result = mysqli_query($conn, $query);
     
     return mysqli_affected_rows($conn); 
}

// fungsi untuk mengubah data kategori
function ubah_data_kategori($data){
    global $conn;

    $id_kategori = $data['id_kategori'];
    $kategori = $data['kategori'];

  $query = "UPDATE kategori SET
            id_kategori = '$id_kategori',
            nama_kategori = '$nama_kategori'
          WHERE id_kategori = $id_kategori
         ";
     $result = mysqli_query($conn, $query);
     
     return mysqli_affected_rows($conn); 
}

// fungsi untuk mencari data
function search($keyword){
    global $conn;

    $query = "SELECT * FROM buku
			  WHERE
			  judul LIKE '%$keyword%' OR
			  penulis LIKE '%$keyword%' OR
			  penerbit LIKE '%$keyword%' OR
              tahun_terbit LIKE '%$keyword%' OR
			  id_kategori LIKE '%$keyword%'
			";
	return query($query);
}

// fungsi untuk mencari data kategori
// Di file function.php

function search_kategori($keyword){
    global $conn;

    // Bersihkan keyword untuk keamanan (PENTING!)
    $keyword = mysqli_real_escape_string($conn, $keyword);
    
    // Query untuk mencari di tabel kategori
    $query = "SELECT * FROM kategori
              WHERE 
                nama_kategori LIKE '%$keyword%' OR 
                deskripsi LIKE '%$keyword%'
            ";
    
    // Panggil fungsi query() Anda untuk menjalankan query dan mengembalikan array data
    return query($query);
}


function upload_gambar($Judul) {

    $namaFile   = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error      = $_FILES['gambar']['error'];
    $tmpName    = $_FILES['gambar']['tmp_name'];

    // Jika tidak ada gambar
    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    // Validasi ekstensi
    $ekstensiValid = ['jpg','jpeg','png'];
    $pecahNama = explode('.', $namaFile);
    $ekstensi = strtolower(end($pecahNama));

    if (!in_array($ekstensi, $ekstensiValid)) {
        echo "<script>alert('Yang anda upload bukan gambar!');</script>";
        return false;
    }

    // Validasi ukuran
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar terlalu besar!');</script>";
        return false;
    }

    // Buat nama file baru
    // Judul jadi aman (huruf kecil + ganti spasi dengan _)
    $slugJudul = strtolower(str_replace(' ', '_', $Judul));

    $namaFileBaru = $slugJudul . '_' . time() . '.' . $ekstensi;

    // Upload
    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    return $namaFileBaru;
}


// function register($data_register){
//     global $conn;


//     // kita tampung dulu data-data yang dikirimkan dari file register.php melalui $data_register ke dalam variabel
   
//     $username = strtolower($data_register['username']);
//     $email = $data_register['email'];
//     $password = mysqli_real_escape_string($conn, $data_register['password']);
//     $confirm_password = mysqli_real_escape_string($conn, $data_register['confirm_password']);


//     // cek username sudah ada atau belum
//     $query = mysqli_query($conn, "SELECT username FROM user WHERE username = '$username'");


//     $result = mysqli_fetch_assoc($query);


//     if($result != NULL){
//         return "Username sudah terdaftar di database!";
//     }


//     if($password !== $confirm_password){
//         return "Konfirmasi password tidak sesuai!";
//     }


//     // enkripsi password
//     $password = password_hash($password, PASSWORD_DEFAULT);


//     // tambahkan userbaru ke database
//     mysqli_query($conn, "INSERT INTO user (id, username, email, password) VALUES('', '$username', '$email', '$password')");
   
//     return true;

// }

function register($data_register){
    global $conn;

   // tampung data
    $username = $data_register['username'];
    $email    = $data_register['email'];
    $password = mysqli_real_escape_string($conn, $data_register['password']);

    // cek username sudah ada atau belum
    $query  = "SELECT * FROM user WHERE username = '$username' OR email = '$email'";
    $result = mysqli_query($conn, $query);

    // jika ada user dengan username atau email tersebut
    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);

        // cek username duplikat
        if($row['username'] == $username){
            return "Username sudah terdaftar!";
        }
        // cek email duplikat
        if($row['email'] == $email){
            return "Email sudah terdaftar. Gunakan email lain!";
        }
    }

    // cek panjang password
    if(strlen($password) < 8){
        return "Password harus lebih atau sama dengan 8!";
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO user (id, username, email, password) VALUES('', '$username', '$email', '$password')");

    return true;
}

function login($data){
    global $conn;


    $username = $data['username'];
    $password = $data['password'];


    // cek username sudah ada atau belum
    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);


    // var_dump($result);
    // die;


     // Cek user ada atau tidak
    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);


        // var_dump($row);
        // die;


        // Verify password
        if(password_verify($password, $row["password"])) {
            $_SESSION['login']= true;
            $_SESSION['username']= $row['username'];

            // echo "masuk sini";
            return true;
        } else {
            // echo "tidak masuk";
            return "Password salah!";
        }


    } else {
        return "Username tidak ditemukan!"; // username tidak ditemukan
    }
}







?>