<?php
require 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah Makan UMKM - Galeri</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Dapur Selera</h1>
        <nav>
            <ul>
                <li><a href="index.php">Beranda</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="galeri.php">Galeri</a></li>
                <li><a href="kontak.php">Kontak</a></li>
                <li><a href="cart.php">Pesanan</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2 style="text-align:center;color:#4b6b4e;margin-bottom:30px;">Galeri Kami</h2>

        <div class="grid-container">
            <?php
// Menampilkan gambar dari menu sebagai galeri
$sql = "SELECT nama_menu, gambar FROM menu WHERE gambar != '' ORDER BY id DESC";
$query = mysqli_query($koneksi, $sql);
while ($data = mysqli_fetch_array($query)):
    $img_src = 'assets/images/default.jpg';
    if (!empty($data['gambar']) && file_exists("assets/uploads/" . $data['gambar'])) {
        $img_src = "assets/uploads/" . $data['gambar'];
    }
?>
            <div class="card" style="box-shadow:none; background:transparent;">
                <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($data['nama_menu']); ?>" style="border-radius:8px;">
                <p style="margin-top:10px; font-weight:bold; color:#555;"><?php echo htmlspecialchars($data['nama_menu']); ?></p>
            </div>
            <?php
endwhile; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Dapur Selera Rumah Makan UMKM. All rights reserved.</p>
    </footer>
</body>
</html>
