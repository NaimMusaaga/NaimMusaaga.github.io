<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$rows = $conn->query("SELECT * FROM history WHERE user_id=$user_id ORDER BY searched_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Arama Geçmişi</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="page">
<div class="wave"></div><div class="wave"></div><div class="wave"></div>

<div class="box">

<h2>Arama Geçmişim</h2>

<table>
<tr>
    <th>İlaç Adı</th>
    <th>Zaman</th>
</tr>

<?php while ($row = $rows->fetch_assoc()): ?>
<tr>
    <td><?php echo $row["drug_name"]; ?></td>
    <td><?php echo $row["searched_at"]; ?></td>
</tr>
<?php endwhile; ?>

</table>

<a href="clear_history.php">
    <button style="background:#ff5555; margin-top:15px;">Geçmişi Temizle</button>
</a>

<a href="index.php">
    <button style="margin-top:15px;">Ana Sayfa</button>
</a>

<a href="logout.php">
    <button style="background:#d94141; margin-top:10px;">Çıkış Yap</button>
</a>

</div>
</div>

</body>
</html>
