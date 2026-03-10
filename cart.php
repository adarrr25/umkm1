<?php
session_start();

// Hapus item dari keranjang
if (isset($_GET['remove'])) {
    $id_remove = $_GET['remove'];
    foreach ($_SESSION['cart'] as $k => $item) {
        if ($item['id'] == $id_remove) {
            unset($_SESSION['cart'][$k]);
            break;
        }
    }
    // Reindex array
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

// Clear cart setelah pesan
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: menu.php");
    exit;
}

// WhatsApp Config - Ganti dengan nomor WhatsApp pemilik (Gunakan format 628...)
$whatsapp_number = "6281345959570";
$whatsapp_link = "#";

if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
    $pesan = "Halo Dapur Selera, saya ingin memesan:\n";
    $pesan .= "Nama: [NAMA]\n";
    $pesan .= "Tanggal Pesanan: [TANGGAL]\n\n";
    $pesan .= "Detail Pesanan:\n";

    $total_all = 0;
    foreach ($_SESSION['cart'] as $item) {
        $subtotal = $item['harga'] * $item['qty'];
        $pesan .= "- " . $item['nama'] . " (" . $item['qty'] . "x) : Rp " . number_format($subtotal, 0, ',', '.') . "\n";
        $total_all += $subtotal;
    }

    $pesan .= "\n*Total: Rp " . number_format($total_all, 0, ',', '.') . "*\n\nMohon informasi ongkir dan waktu pengiriman. Terima kasih!";

    // Encode string dasar
    $pesan_encoded = urlencode($pesan);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumah Makan UMKM - Pesanan</title>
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
        <h2 style="color:#4b6b4e; margin-bottom:20px;">Daftar Pesanan Anda</h2>

        <?php if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0): ?>
            <p>Keranjang pesanan masih kosong. <a href="menu.php" style="color:#79a37d;font-weight:bold;">Silakan pilih menu.</a></p>
        <?php
else: ?>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Menu</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
    $total = 0;
    foreach ($_SESSION['cart'] as $item):
        $sub = $item['harga'] * $item['qty'];
        $total += $sub;
?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['nama']); ?></td>
                            <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                            <td><?php echo $item['qty']; ?></td>
                            <td>Rp <?php echo number_format($sub, 0, ',', '.'); ?></td>
                            <td>
                                <a href="cart.php?remove=<?php echo $item['id']; ?>" style="color:red; text-decoration:none;">Hapus</a>
                            </td>
                        </tr>
                        <?php
    endforeach; ?>
                        <tr>
                            <td colspan="3" style="text-align:right; font-weight:bold;">Total Seluruhnya:</td>
                            <td colspan="2" style="font-weight:bold; color:#d15c5c;">Rp <?php echo number_format($total, 0, ',', '.'); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div style="margin-top:20px; background:#f9f9f9; padding:15px; border-radius:8px; text-align:left;">
                <h3 style="margin-bottom:10px; color:#4b6b4e;">Lengkapi Data Pesanan</h3>
                <div class="form-group">
                    <label>Nama Pemesan:</label>
                    <input type="text" id="namaPesanan" placeholder="Masukkan nama Anda..." required>
                </div>
                <div class="form-group">
                    <label>Tanggal Pesanan:</label>
                    <input type="date" id="tanggalPesanan" required>
                </div>
            </div>

            <div style="margin-top:20px; text-align:right;">
                <a href="menu.php" class="btn" style="background-color:#ccc; color:#333;">Tambah Menu Lain</a>
                <button type="button" class="btn" style="background-color:#25d366; border:none; cursor:pointer;" onclick="kirimWhatsApp()">Kirim Pesanan via WhatsApp</button>
            </div>
            <p style="font-size:12px; color:#888; text-align:right; margin-top:10px;">*Mengklik tombol akan otomatis membuka WhatsApp dan mengosongkan keranjang di sini.</p>

            <script>
            function kirimWhatsApp() {
                var nama = document.getElementById('namaPesanan').value;
                var tanggal = document.getElementById('tanggalPesanan').value;

                if (!nama || !tanggal) {
                    alert("Mohon lengkapi Nama dan Tanggal Pesanan terlebih dahulu.");
                    return;
                }

                // Ambil template pesan yang sudah diencode dari PHP
                var templatePesan = "<?php echo $pesan_encoded; ?>";
                
                // Decode agar bisa direplace tag teksnya, lalu encode lagi untuk URL
                var pesanAsli = decodeURIComponent(templatePesan.replace(/\+/g, '%20'));
                
                pesanAsli = pesanAsli.replace('[NAMA]', nama);
                pesanAsli = pesanAsli.replace('[TANGGAL]', tanggal);

                var pesanFinal = encodeURIComponent(pesanAsli);
                var waLink = "https://wa.me/<?php echo $whatsapp_number; ?>?text=" + pesanFinal;

                // Buka WhatsApp di tab baru
                window.open(waLink, '_blank');
                
                // Hapus session keranjang
                setTimeout(function(){
                    window.location = 'cart.php?clear=1';
                }, 1000);
            }
            </script>
        <?php
endif; ?>
    </div>

    <footer>
        <p>&copy; 2026 Dapur Selera Rumah Makan UMKM. All rights reserved.</p>
    </footer>
</body>
</html>
