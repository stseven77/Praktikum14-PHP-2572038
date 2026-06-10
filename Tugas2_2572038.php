<?php
// [2572038] - [Steven Evan Winardi]
$host = "localhost";
$db   = "latihan_login";
$user = "root";
$pass = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

session_start();

// Pesan sukses dari redirect register
$message = "";
if (isset($_GET['msg'])) {
    $message = "<div class='alert alert-success'>" . htmlspecialchars($_GET['msg']) . "</div>";
}

// 1. Proses Register (Sesuai Slide 24)
if (isset($_POST['register'])) {
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $sql = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':username' => $username, ':email' => $email, ':password' => $password]);
        
        // Redirect setelah register
        header("Location: Tugas2_2572038.php?msg=Registrasi Berhasil! Silakan Login.");
        exit;
    } catch(PDOException $e) {
        $message = "<div class='alert alert-danger'>Gagal: Username/Email sudah terdaftar.</div>";
    }
}

// 2. Proses Login
if (isset($_POST['login'])) {
    $user = $_POST['user'];
    $pass = $_POST['password'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :user OR email = :user");
    $stmt->execute([':user' => $user]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row && password_verify($pass, $row['password'])) {
        $_SESSION['user'] = $row['username'];
    } else {
        $message = "<div class='alert alert-danger'>Username atau Password salah!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Register - 2572038</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="container mt-5">

    <div class="card p-4 mx-auto" style="max-width: 400px;">
        <?php echo $message; ?>

        <?php if (!isset($_SESSION['user'])): ?>
            <?php $isRegister = isset($_GET['register']); ?>

            <div id="login-form" <?php echo $isRegister ? 'style="display:none;"' : ''; ?>>
                <h2>Login</h2>
                <form method="POST">
                    <div class="mb-3"><label>Email / Username</label><input type="text" name="user" class="form-control" required></div>
                    <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                    <button type="submit" name="login" class="btn btn-success w-100">Login</button>
                </form>
                <p class="mt-3">Belum punya akun? <a href="?register=true">Register</a></p>
            </div>

            <div id="reg-form" <?php echo $isRegister ? '' : 'style="display:none;"'; ?>>
                <h2>Register</h2>
                <form method="POST">
                    <div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" required></div>
                    <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                    <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
                </form>
                <p class="mt-3">Sudah punya akun? <a href="Tugas2_2572038.php">Login</a></p>
            </div>
        <?php else: ?>
            <div class="alert alert-info">Selamat datang, <b><?php echo $_SESSION['user']; ?></b></div>
            <a href="?logout=true" class="btn btn-danger">Logout</a>
            <?php if(isset($_GET['logout'])) { session_destroy(); header("Refresh:0"); } ?>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>