<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit;
}

$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
    <header>
        <span>HEADER</span>
    </header>

    <div class="container">
        <section class="content">
            <div class="login-form-container">
                <h2>Login</h2>
                <?php
                if ($error == 'username') {
                    echo '<p class="error-message">Username tidak terdaftar</p>'; 
                } elseif ($error == 'password') {
                    echo '<p class="error-message">Password yang dimasukkan salah</p>'; 
                } elseif ($error == 'login_dulu') {
                    echo '<p class="error-message">Silahkan login untuk mengakses halaman</p>'; 
                }
                ?>
                
                <form action="auth.php" method="POST">
                    <div>
                        <label for="username">Username</label>
                        <input type="text" name="username" id="username" required>
                    </div>
                    <div>
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" required>
                    </div>
                    <button type="submit">Login</button>
                </form>
            </div>
        </section>
    </div>

    <footer>
        FOOTER
    </footer>
</body>
</html>