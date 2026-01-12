<?php
session_start();
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $pass  = $_POST["password"];

    $query = $conn->query("SELECT * FROM users WHERE email='$email'");
    
    if ($query->num_rows == 1) {
        $user = $query->fetch_assoc();

        if (password_verify($pass, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["email"] = $user["email"];
            header("Location: index.php");
            exit;
        }
    }

    $error = "Hatalı giriş!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Giriş Yap</title>
    <link rel="stylesheet" href="style.css?<?php echo time(); ?>">
</head>
<body>

<div class="page">

<div class="wave"></div><div class="wave"></div><div class="wave"></div>

<div class="box">

<h2>Giriş Yap</h2>

<form method="POST">
    <input type="email" name="email" class="drug-input" placeholder="E-posta" required>
    <input type="password" name="password" class="drug-input" placeholder="Şifre" required>
    <button type="submit">Giriş Yap</button>
</form>

<?php if ($error): ?>
<p style="color:#ff7777; text-align:center;"><?php echo $error; ?></p>
<?php endif; ?>

<a href="register.php"><button style="background:#444;">Kayıt Ol</button></a>

</div>
</div>

</body>
</html>
