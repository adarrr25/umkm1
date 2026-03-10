<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_menu = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $harga = (int)$_POST['harga'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    // Gambar unik
    $nama_gambar_baru = '';
    if (!empty($gambar)) {
        $ext = pathinfo($gambar, PATHINFO_EXTENSION);
        $nama_gambar_baru = time() . '_' . rand(100, 999) . '.' . $ext;
        $path = "../assets/uploads/" . $nama_gambar_baru;

        if (!move_uploaded_file($tmp, $path)) {
            $error = "Gagal mengupload gambar.";
        }
    }

    if (empty($error)) {
        $sql = "INSERT INTO menu (nama_menu, harga, deskripsi, gambar) VALUES ('$nama_menu', $harga, '$deskripsi', '$nama_gambar_baru')";
        if (mysqli_query($koneksi, $sql)) {
            header("Location: dashboard.php");
            exit;
        }
        else {
            $error = "Gagal menambahkan data: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu - Dapur Selera</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body style="background-color: #fdfbf7;">

    <header>
        <h1>Admin Panel</h1>
        <nav>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="dashboard.php?logout=1" style="color:#ffcccc;">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <div class="form-container">
            <h2 style="color:#4b6b4e; margin-bottom:20px;">Tambah Menu Baru</h2>
            
            <?php if ($error): ?>
                <p style="color:red; margin-bottom:15px;"><?php echo $error; ?></p>
            <?php
endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Menu</label>
                    <input type="text" name="nama_menu" required>
                </div>
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label>Gambar Menu</label>
                    <input type="file" name="gambar" accept="image/*">
                </div>
                <div style="margin-top:20px;">
                    <button type="submit" class="btn">Simpan Menu</button>
                    <a href="dashboard.php" class="btn" style="background-color:#ccc; color:#333; margin-left:10px;">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
