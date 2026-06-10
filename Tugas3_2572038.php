<?php
// [2572038] - [Steven Evan Winardi]
$host = "localhost";
$db   = "db_webdasar"; 
$user = "root";
$pass = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $sql = "INSERT INTO buku_tamu (nama, asal, komentar) VALUES (:nama, :asal, :komentar)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':nama' => $_POST['nama'],
            ':asal' => $_POST['asal'],
            ':komentar' => $_POST['komentar']
        ]);
        $message = "<div class='alert alert-success'>Data berhasil disimpan!</div>";
    } catch(PDOException $e) {
        $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Tamu - 2572038</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="container mt-5">

    <h2>Buku Tamu</h2>
    <?php echo $message; ?>
    
    <form method="POST" class="mb-5 border p-3 rounded bg-light">
        <div class="mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
        <div class="mb-3"><label>Asal Kota</label><input type="text" name="asal" class="form-control" required></div>
        <div class="mb-3"><label>Komentar</label><textarea name="komentar" class="form-control" required></textarea></div>
        <button type="submit" class="btn btn-primary">Tulis</button>
    </form>

    <hr>

    <h3>Komentar Tamu</h3>
    
    <div class="mt-4">
        <?php
        try {
            $sql = "SELECT nama, asal, komentar FROM buku_tamu ORDER BY id DESC";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            if ($stmt->rowCount() > 0) {
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<div class='card mb-3'>
                            <div class='card-body'>
                                <h5 class='card-title'>" . htmlspecialchars($row['nama']) . "</h5>
                                <h6 class='card-subtitle mb-2 text-muted'>Asal: " . htmlspecialchars($row['asal']) . "</h6>
                                <p class='card-text'>" . htmlspecialchars($row['komentar']) . "</p>
                            </div>
                          </div>";
                }
            } else {
                echo "<p>Belum ada komentar.</p>";
            }
        } catch(PDOException $e) {
            echo "<p>Error: " . $e->getMessage() . "</p>";
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>