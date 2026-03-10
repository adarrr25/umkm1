<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Menghitung jumlah menu
$sql_count = "SELECT COUNT(*) as total FROM menu";
$query_count = mysqli_query($koneksi, $sql_count);
$data_count = mysqli_fetch_assoc($query_count);
$total_menu = $data_count['total'];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Dapur Selera</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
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
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h2 style="color:#4b6b4e;">Kelola Menu</h2>
            <p>Total Menu: <strong><?php echo $total_menu; ?></strong></p>
        </div>

        <div style="margin-bottom: 20px;">
            <a href="tambah_menu.php" class="btn">+ Tambah Menu Baru</a>
        </div>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th width="50">ID</th>
                        <th width="100">Gambar</th>
                        <th>Nama Menu</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
$sql = "SELECT * FROM menu ORDER BY id DESC";
$query = mysqli_query($koneksi, $sql);
while ($data = mysqli_fetch_array($query)):
    $img_src = '../assets/images/default.jpg';
    if (!empty($data['gambar']) && file_exists("../assets/uploads/" . $data['gambar'])) {
        $img_src = "../assets/uploads/" . $data['gambar'];
    }
?>
                    <tr>
                        <td><?php echo $data['id']; ?></td>
                        <td><img src="<?php echo $img_src; ?>" alt="Gambar" width="80" style="border-radius:4px;"></td>
                        <td><?php echo htmlspecialchars($data['nama_menu']); ?></td>
                        <td>Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo htmlspecialchars(substr($data['deskripsi'], 0, 50)) . '...'; ?></td>
                        <td>
                            <a href="edit_menu.php?id=<?php echo $data['id']; ?>" class="btn" style="background-color:#f0ad4e; padding:5px 10px; font-size:14px; margin-right:5px;">Edit</a>
                            <a href="hapus_menu.php?id=<?php echo $data['id']; ?>" class="btn" style="background-color:#d9534f; padding:5px 10px; font-size:14px;" onclick="return confirm('Yakin ingin menghapus menu ini?');">Hapus</a>
                        </td>
                    </tr>
                    <?php
endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
