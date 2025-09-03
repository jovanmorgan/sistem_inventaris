<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
    <!-- Link untuk Font Awesome -->
    <link href="../Font-Awesome/css/all.min.css" rel="stylesheet">
    <link rel="shortcut icon" href="../assets/img/logo_dukcapil.png" type="" />
    <link rel="stylesheet" href="../bootstrap/dist/css/bootstrap.min.css" type="" />
    <link rel="stylesheet" href="../assets/css/login.css?v=<?= time(); ?>">

    <style>
        .register-link {
            margin-top: 15px;
            font-size: 14px;
            color: #555;
            text-align: center;
        }

        .register-link a {
            color: #007bff;
            text-decoration: none;
            font-weight: 600;
            position: relative;
            transition: color 0.3s ease;
        }

        .register-link a::after {
            content: '';
            position: absolute;
            width: 0%;
            height: 2px;
            bottom: -3px;
            left: 0;
            background-color: #007bff;
            transition: width 0.3s ease;
        }

        .register-link a:hover {
            color: #0056b3;
        }

        .register-link a:hover::after {
            width: 100%;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="text-center mb-2 name">Selamat Datang</div>
        <div class="logo">
            <img src="../assets/img/logo_dukcapil.png" alt="Logo Kantor Desa">
        </div>

        <form class="p-3 mt-3" id="login">
            <div class="form-field d-flex align-items-center">
                <span class="far fa-user m-2"></span>
                <input type="text" name="username" id="userName" placeholder="Username">
            </div>
            <div class="form-field d-flex align-items-center">
                <span class="fas fa-key m-2"></span>
                <input type="password" name="password" id="password" placeholder="Password">
                <span class="fas fa-eye toggle-password m-3 text-secondary"
                    onclick="togglePasswordVisibility('password')" style="cursor: pointer;"></span>
            </div>

            <button type="submit" class="btn">Login</button>

            <!-- Link Register -->
            <div class="register-link">
                Belum punya akun? <br> <a href="register.php"><i class="fas fa-user-plus"></i> Daftar Sekarang</a>
            </div>
        </form>
    </div>

    <script src="../assets/js/sweetalert2.all.min.js"></script>
    <script src="../assets/js/login.js?v=<?= time(); ?>"></script>
</body>

</html>