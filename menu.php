<?php
session_start();
require 'config/koneksi.php';

// Menambahkan ke keranjang
if (isset($_GET['add'])) {
    $id = $_GET['add'];
    $sql = "SELECT * FROM menu WHERE id = $id";
    $query = mysqli_query($koneksi, $sql);
    $menu = mysqli_fetch_assoc($query);

    if ($menu) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $item_exists = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $id) {
                $item['qty']++;
                $item_exists = true;
                break;
            }
        }

        if (!$item_exists) {
            $_SESSION['cart'][] = [
                'id' => $menu['id'],
                'nama' => $menu['nama_menu'],
                'harga' => $menu['harga'],
                'qty' => 1
            ];
        }

        header("Location: menu.php?success=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah Makan UMKM - Menu</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .alert {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }
    </style>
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
        <h2 style="text-align:center;color:#4b6b4e;margin-bottom:30px;">Daftar Menu Kami</h2>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert">Item berhasil ditambahkan ke pesanan! <a href="cart.php">Lihat Pesanan</a></div>
        <?php
endif; ?>

        <div class="grid-container">
            <?php
$sql = "SELECT * FROM menu ORDER BY id DESC";
$query = mysqli_query($koneksi, $sql);
while ($data = mysqli_fetch_array($query)):
?>
            <div class="card">
                <?php
    $img_src = 'assets/images/default.jpg';
    if (!empty($data['gambar']) && file_exists("assets/uploads/" . $data['gambar'])) {
        $img_src = "assets/uploads/" . $data['gambar'];
    }
?>
                <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($data['nama_menu']); ?>">
                <div class="card-body">
                    <h3 class="card-title"><?php echo htmlspecialchars($data['nama_menu']); ?></h3>
                    <p class="card-price">Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></p>
                    <p style="font-size:14px; color:#666; margin-bottom:15px;"><?php echo htmlspecialchars($data['deskripsi']); ?></p>
                    <a href="menu.php?add=<?php echo $data['id']; ?>" class="btn">Pesan</a>
                </div>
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
