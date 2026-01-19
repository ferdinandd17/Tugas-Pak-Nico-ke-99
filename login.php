<?php
include 'config.php';

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $cek = mysqli_query($koneksi,
        "SELECT * FROM admin WHERE username='$user' AND password='$pass'");

    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['login'] = true;
        header("Location: index.php");
    } else {
        echo "Login gagal";
    }
}
?>

<form method="POST">
    <h2>Login Admin (Andi)</h2>
    Username <br>
    <input type="text" name="username"><br>
    Password <br>
    <input type="password" name="password"><br><br>
    <button name="login">Login</button>
</form>
