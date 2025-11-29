<?php
    require("function.php");


    $error = "";
    $success = "";


    if(isset($_POST['tombol_register'])){


        // var_dump($_POST);
        if(register($_POST) === true){ 
            $success = "Register berhasil! Silakan login.";
            // echo $success;
        }else{
            $error = register($_POST);
            // echo $error;
        }
    }
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Page</title>


        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


    <style>
        /* ======================================= */
        /* == PERUBAHAN TEMA HUTAN HIJAU SOFT == */
        /* ======================================= */
        body {
            /* Latar belakang: Gradasi hijau hutan yang tenang dan lembut, memenuhi seluruh layar */
            background-color: #A9D18E; /* Warna dasar Hijau Mint Soft */
            background: radial-gradient(circle, #D9EAD3 0%, #A9D18E 70%, #548B54 100%); 
            background-size: cover;
            background-repeat: no-repeat;
            min-height: 100vh; /* Pastikan mengisi full layar vertikal */
            display: flex; /* Untuk memposisikan card di tengah */
            align-items: center; /* Vertically center */
            justify-content: center; /* Horizontally center */
        }
        .login-card { /* Diganti namanya agar lebih spesifik untuk register card */
            /* margin-top: 25%; // Dihapus karena sudah pakai flexbox di body */
            padding: 30px;
            border-radius: 15px; /* Lebih lembut */
            
            /* Warna card: Hijau tua yang soft, seperti lumut atau batang pohon */
            background: rgba(50, 75, 50, 0.9); /* Dark Moss Green dengan sedikit transparansi */
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

        /* Mengatur warna teks di dalam card menjadi putih lembut */
        .login-card,
        .login-card label,
        .login-card h3,
        .login-card p {
            color: #F0FFF0 !important; /* Honeydew (Putih sangat soft/krem) */
        }

        /* Mengatur warna placeholder input */
        .form-control::placeholder { /* Menggunakan kelas Bootstrap form-control */
            color: #B0C4DE !important; /* Light Steel Blue */
        }

        /* Mengatur warna tombol Register (Aksen Hijau Daun) */
        .btn-primary {
            background-color: #3CB371; /* Medium Sea Green */
            border-color: #3CB371;
        }

        .btn-primary:hover {
            background-color: #2E8B57; /* Sea Green (Satu tingkat lebih gelap saat di-hover) */
            border-color: #2E8B57;
        }

        /* Mengubah warna link Login */
        .login-card a {
            color: #98FB98; /* Pale Green */
            text-decoration: none;
        }

    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">


            <div class="login-card">


                <h3 class="text-center mb-4">Register</h3>

                <?php if($error) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>


                <?php if($success) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $success ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>



                <form action="" method="POST">


                    <!-- Nama Lengkap -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username..." autocomplete="off" required>
                    </div>


                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Masukkan email..." autocomplete="off" required>
                    </div>


                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password..." autocomplete="off" required>
                    </div>


                    <!-- Confirm Password
                    <div class="mb-3">
                        <label class="form-label fw-bold">Konfirmasi Password</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password..." autocomplete="off" required>
                    </div> -->


                    <!-- Tombol Register -->
                    <button type="submit" name="tombol_register" class="btn btn-primary w-100">Register</button>
                    <p class="mt-2">Sudah punnya akun? <a href="login.php">Login</a></p>
                </form>


            </div>


        </div>
    </div>
</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>