<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil info gambar untuk dihapus dari folder
    $sql = "SELECT gambar FROM menu WHERE id = $id";
    $query = mysqli_query($koneksi, $sql);
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $gambar_lama = $data['gambar'];

        // Hapus file dari folder
        if (!empty($gambar_lama) && file_exists("../assets/uploads/" . $gambar_lama)) {
            unlink("../assets/uploads/" . $gambar_lama);
        }

        // Hapus dari database
        $sql_delete = "DELETE FROM menu WHERE id = $id";
        mysqli_query($koneksi, $sql_delete);
    }
}

header("Location: dashboard.php");
exit;
?>
