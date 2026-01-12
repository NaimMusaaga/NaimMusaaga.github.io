<?php
$kidney   = $_POST['kidney'];
$pressure = $_POST['pressure'];
$allergy  = $_POST['allergy'];
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İlaç Arama</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>İlaç İsmi Giriniz</h2>

    <form action="result.php" method="POST">
        <input type="text" name="drug" placeholder="İlaç adı yazınız..." required>

        <!-- إرسال الحالة الصحية -->
        <input type="hidden" name="kidney" value="<?php echo $kidney; ?>">
        <input type="hidden" name="pressure" value="<?php echo $pressure; ?>">
        <input type="hidden" name="allergy" value="<?php echo $allergy; ?>">

        <button type="submit">Ara</button>
    </form>

</div>

</body>
</html>
