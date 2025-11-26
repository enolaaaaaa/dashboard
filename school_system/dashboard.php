 <?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Sekolah - Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Dashboard Sistem Sekolah</h1>
            <nav>
                <a href="dashboard.php" class="nav-link active">Dashboard</a>
                <a href="logout.php" class="nav-link">Logout</a>
            </nav>
        </header>
        
        <div class="main-content">
            <div class="welcome-card">
                <h2>Selamat datang, <?php echo $_SESSION['nama']; ?>!</h2>
                <p>Anda login sebagai: <strong><?php echo ucfirst($_SESSION['role']); ?></strong></p>
            </div>
            
            <div class="dashboard-cards">
                <div class="card">
                    <h3>Profil Anda</h3>
                    <p>Lihat dan edit informasi profil Anda</p>
                </div>
                
                <div class="card">
                    <h3>Data <?php echo $_SESSION['role'] == 'guru' ? 'Siswa' : 'Guru'; ?></h3>
                    <p>Lihat daftar <?php echo $_SESSION['role'] == 'guru' ? 'siswa' : 'guru'; ?></p>
                </div>
                
                <div class="card">
                    <h3>Pengaturan</h3>
                    <p>Ubah pengaturan akun Anda</p>
                </div>
            </div>
        </div>
        
        <footer>
            <p>&copy; 2023 Sistem Sekolah. Semua hak dilindungi.</p>
        </footer>
    </div>
</body>
</html>
