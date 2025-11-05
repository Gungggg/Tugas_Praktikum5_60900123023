<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['status'] != 'login') {
    header("Location: login.php?error=login_dulu");
    exit;
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
    <header>
        <span>Dashboard</span>
        <span class="greeting">Hi, <?php echo htmlspecialchars($username); ?></span> </header>

    <div class="container">
        <aside class="sidebar">
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li> 
                    <li><a href="makananKhas.php">Makanan Khas</a></li>
                    <li><a href="logout.php">Keluar</a></li> </ul>
            </nav>
        </aside>

        <section class="content">
            <h1>Selamat Datang di Dashboard</h1>
            <p>Anda telah berhasil login</p> <p>Silakan gunakan menu di samping untuk navigasi.</p>
        </section>
    </div>

    <footer>
        FOOTER
    </footer>
</body>
</html>