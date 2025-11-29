<?php
session_start();
    if( isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }

    require("function.php");

    $error = "";
    $success = "";



    if(isset($_POST['tombol_login'])){
   
        // echo login($_POST);  
        if(login($_POST) == 1){


            header("Location: index.php");
            exit;
        }else{
            $error = login($_POST);
       
        }
    }


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Page</title>


        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


    <style>
        /* ======================================= */
        /* == PERUBAHAN TEMA HUTAN HIJAU SOFT == */
        /* ======================================= */
        body {
            /* Latar belakang: Gradasi hijau hutan yang tenang dan lembut */
            background-color: #A9D18E; /* Warna dasar Hijau Mint Soft */
            background: radial-gradient(circle, #D9EAD3 0%, #A9D18E 70%, #548B54 100%); 
            background-size: cover;
            min-height: 100vh;
            display: flex; /* Untuk memposisikan card di tengah */
            align-items: center; 
        }
        .login-card {
            margin-top: 5%; /* Disesuaikan agar lebih terpusat */
            padding: 30px;
            border-radius: 15px; /* Lebih lembut */
            
            /* Warna card: Hijau tua yang soft, seperti lumut atau batang pohon */
            background: rgba(50, 75, 50, 0.9); /* Dark Moss Green dengan sedikit transparansi */
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

.login-card,
.login-card label,
.login-card h3,
.login-card p {
    color: #F0FFF0 !important; /* Honeydew (Putih sangat soft/krem) */
}

.login-card input::placeholder {
    color: #B0C4DE !important; /* Light Steel Blue */
}

/* Mengatur warna tombol (Aksen Hijau Daun) */
.btn-primary {
    background-color: #3CB371; /* Medium Sea Green */
    border-color: #3CB371;
}

.btn-primary:hover {
    background-color: #2E8B57; /* Sea Green (Satu tingkat lebih gelap saat di-hover) */
    border-color: #2E8B57;
}

/* Mengubah warna link Register */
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


                <h3 class="text-center mb-4">Login</h3>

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


                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password..." autocomplete="off" required>
                    </div>


                    <!-- Tombol Register -->
                    <button type="submit" name="tombol_login" class="btn btn-primary w-100">Login</button>
                    <p class="mt-2">Sudah punya akun? <a href="register.php">Register</a></p>
                </form>


            </div>


        </div>
    </div>
</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>