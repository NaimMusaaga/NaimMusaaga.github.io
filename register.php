<?php
session_start();
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $pass  = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $error = "Bu e-posta zaten kayıtlı!";
    } else {
        $conn->query("INSERT INTO users (email, password) VALUES ('$email', '$pass')");
        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol</title>
    <link rel="stylesheet" href="style.css?<?php echo time(); ?>">
</head>
<body>

<div class="page">
<div class="wave"></div><div class="wave"></div><div class="wave"></div>

<div class="box">

<h2>Kayıt Ol</h2>

<form method="POST">
    <input type="email" name="email" class="drug-input" placeholder="E-posta" required>
    <input type="password" name="password" class="drug-input" placeholder="Şifre" required>
    <button type="submit">Hesap Oluştur</button>
</form>

<?php if ($error): ?>
<p style="color:#ff7777; text-align:center;"><?php echo $error; ?></p>
<?php endif; ?>

<a href="login.php"><button style="background:#444;">Giriş Sayfası</button></a>

</div>
</div>

</body>
</html>
