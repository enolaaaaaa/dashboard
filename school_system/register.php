 <?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

include 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $role = $_POST['role'];
    
    // Cek apakah username sudah ada
    $check_query = "SELECT id FROM users WHERE username = '$username'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        // Insert ke tabel users
        $query = "INSERT INTO users (nama, username, password, jenis_kelamin, role) 
                  VALUES ('$nama', '$username', '$password', '$jenis_kelamin', '$role')";
        
        if (mysqli_query($conn, $query)) {
            $user_id = mysqli_insert_id($conn);
            
            // Insert ke tabel sesuai role
            if ($role == 'guru') {
                $insert_role = "INSERT INTO guru (user_id, nama, username, password, jenis_kelamin) 
                                VALUES ($user_id, '$nama', '$username', '$password', '$jenis_kelamin')";
            } else {
                $insert_role = "INSERT INTO siswa (user_id, nama, username, password, jenis_kelamin) 
                                VALUES ($user_id, '$nama', '$username', '$password', '$jenis_kelamin')";
            }
            
            if (mysqli_query($conn, $insert_role)) {
                $success = "Registrasi berhasil! Silakan login.";
                echo "<script>
                        setTimeout(function() {
                            window.location.href = 'login.php';
                        }, 1500);
                      </script>";
            } else {
                $error = "Terjadi kesalahan saat registrasi: " . mysqli_error($conn);
            }
        } else {
            $error = "Terjadi kesalahan saat registrasi: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Sekolah - Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <h2>Register</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nama">Nama Lengkap:</label>
                    <input type="text" id="nama" name="nama" required>
                </div>
                
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin:</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="role">Role:</label>
                    <select id="role" name="role" required>
                        <option value="">Pilih Role</option>
                        <option value="guru">Guru</option>
                        <option value="siswa">Siswa</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">Register</button>
            </form>
            
            <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
            <p><a href="index.php">Kembali ke Beranda</a></p>
        </div>
    </div>
    
    <script src="js/script.js"></script>
</body>
</html>
