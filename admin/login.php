<?php
session_start();
require '../config/koneksi.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);

    $sql = "SELECT id FROM admin WHERE username='$username' AND password='$password'";
    $query = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['admin_id'] = $data['id'];
        header("Location: dashboard.php");
        exit;
    }
    else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Dapur Selera</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .login-box {
            max-width: 400px;
            margin: 100px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .login-box h2 {
            text-align: center;
            color: #4b6b4e;
            margin-bottom: 20px;
        }
        .btn-block {
            width: 100%;
            display: block;
            text-align: center;
        }
    </style>
</head>
<body style="background-color: #e8ecd7;">

    <div class="login-box">
        <h2>Login Admin</h2>
        <?php if ($error): ?>
            <p style="color: red; text-align: center; margin-bottom: 15px;"><?php echo $error; ?></p>
        <?php
endif; ?>
        <form method="POST" action="">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-block">Login</button>
        </form>
        <div style="text-align:center; margin-top:15px;">
            <a href="../index.php" style="color:#79a37d; text-decoration:none; font-size:14px;">&larr; Kembali ke Website</a>
        </div>
    </div>

</body>
</html>
