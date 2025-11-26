 <?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Sekolah - Beranda</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Sistem Manajemen Sekolah</h1>
            <p>Selamat datang di sistem manajemen guru dan siswa</p>
        </header>
        
        <div class="main-content">
            <div class="welcome-section">
                <h2>Apa yang ingin Anda lakukan?</h2>
                <div class="button-group">
                    <a href="login.php" class="btn btn-primary">Login</a>
                    <a href="register.php" class="btn btn-secondary">Register</a>
                </div>
            </div>
        </div>
        
        <footer>
            <p>&copy; 2023 Sistem Sekolah. Semua hak dilindungi.</p>
        </footer>
    </div>
</body>
</html>
