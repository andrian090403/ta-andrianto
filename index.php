<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        .container-fluid {
            height: 100vh;
            display: flex;
            flex-wrap: wrap;
        }

        .left-side {
            flex: 2;
            background-color: #f4f4f4;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: inset -5px 0 15px rgba(0, 0, 0, 0.1);
        }

        .left-side img {
            max-width: 70%;
            height: auto;
        }

        .right-side {
            flex: 1;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: -5px 0 15px rgba(0, 0, 0, 0.2);
        }

        .login-box {
            width: 100%;
            max-width: 550px;
            padding: 60px;
        }

        .login-box h4 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .form-control {
            background-color: #eaf1ff;
            border: none;
            border-radius: 8px;
            padding: 15px;
            font-size: 1.1rem;
        }

        .input-group-text {
            background-color: #eaf1ff;
            border: none;
            border-radius: 8px 0 0 8px;
        }

        .btn-login {
            background-color: #28a745;
            color: white;
            border: none;
            width: 100%;
            padding: 16px;
            font-size: 1.2rem;
            margin-top: 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .btn-login:hover {
            background-color: #218838;
        }

        .alert {
            text-align: center;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .left-side {
                flex: 1 1 100%;
                box-shadow: none;
            }
            .right-side {
                flex: 1 1 100%;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <!-- KIRI: Logo -->
        <div class="left-side">
            <img src="img/LOGOAB1.png" alt="Logo">
        </div>

        <!-- KANAN: Form Login -->
        <div class="right-side">
            <div class="login-box">
                <h4>PORTAL ADMINISTRASI<br>UANG GEDUNG DAN SPP BULANAN</h4>

                <!-- Notifikasi Error -->
                <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal') : ?>
                    <div class="alert alert-danger">
                        Username atau password salah!
                    </div>
                <?php endif; ?>

                <form action="ceklogin.php" method="post">
                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                            </div>
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                            </div>
                            <input type="password" name="password" class="form-control" placeholder="Password" id="password" required>
                            <div class="input-group-append">
                                <span class="input-group-text" onclick="togglePassword()" style="cursor: pointer;">
                                    <i class="fas fa-eye" id="eye-icon"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-login">MASUK</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            } else {
                passwordField.type = "password";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            }
        }
    </script>

</body>
</html>