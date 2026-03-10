<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'];
$sql_get = "SELECT * FROM menu WHERE id = $id";
$query_get = mysqli_query($koneksi, $sql_get);

if (mysqli_num_rows($query_get) == 0) {
    header("Location: dashboard.php");
    exit;
}

$dataMenu = mysqli_fetch_assoc($query_get);
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_menu = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $harga = (int)$_POST['harga'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    $nama_gambar_baru = $dataMenu['gambar']; // Default pakai gambar lama

    // Jika upload gambar baru
    if (!empty($gambar)) {
        $ext = pathinfo($gambar, PATHINFO_EXTENSION);
        $nama_gambar_baru = time() . '_' . rand(100, 999) . '.' . $ext;
        $path = "../assets/uploads/" . $nama_gambar_baru;

        if (move_uploaded_file($tmp, $path)) {
            // Hapus gambar lama jika ada
            if (!empty($dataMenu['gambar']) && file_exists("../assets/uploads/" . $dataMenu['gambar'])) {
                unlink("../assets/uploads/" . $dataMenu['gambar']);
            }
        }
        else {
            $error = "Gagal mengupload gambar baru.";
        }
    }

    if (empty($error)) {
        $sql = "UPDATE menu SET 
                  nama_menu = '$nama_menu',
                  harga = $harga,
                  deskripsi = '$deskripsi',
                  gambar = '$nama_gambar_baru'
                WHERE id = $id";

        if (mysqli_query($koneksi, $sql)) {
            header("Location: dashboard.php");
            exit;
        }
        else {
            $error = "Gagal mengupdate data: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu - Dapur Selera</title>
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
            <h2 style="color:#4b6b4e; margin-bottom:20px;">Edit Menu</h2>
            
            <?php if ($error): ?>
                <p style="color:red; margin-bottom:15px;"><?php echo $error; ?></p>
            <?php
endif; ?>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Menu</label>
                    <input type="text" name="nama_menu" value="<?php echo htmlspecialchars($dataMenu['nama_menu']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" value="<?php echo $dataMenu['harga']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" rows="4" required><?php echo htmlspecialchars($dataMenu['deskripsi']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Gambar Menu Saat Ini:</label><br>
                    <?php
$img_src = '../assets/images/default.jpg';
if (!empty($dataMenu['gambar']) && file_exists("../assets/uploads/" . $dataMenu['gambar'])) {
    $img_src = "../assets/uploads/" . $dataMenu['gambar'];
}
?>
                    <img src="<?php echo $img_src; ?>" width="100" style="border-radius:5px; margin-bottom:10px;"><br>
                    <label>Ganti Gambar Baru (opsional)</label>
                    <input type="file" name="gambar" accept="image/*">
                </div>

                <div style="margin-top:20px;">
                    <button type="submit" class="btn" style="background-color:#5bc0de;">Update Menu</button>
                    <a href="dashboard.php" class="btn" style="background-color:#ccc; color:#333; margin-left:10px;">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
