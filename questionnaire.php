<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sağlık Durumu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Sağlık Durumu Değerlendirmesi</h2>

    <form action="drug.php" method="POST">

        <label>Böbrek hastalığınız var mı?</label>
        <select name="kidney">
            <option value="no">Hayır</option>
            <option value="yes">Evet</option>
        </select>

        <label>Tansiyon hastası mısınız?</label>
        <select name="pressure">
            <option value="no">Hayır</option>
            <option value="yes">Evet</option>
        </select>

        <label>İlaçlara karşı alerjiniz var mı?</label>
        <select name="allergy">
            <option value="no">Hayır</option>
            <option value="yes">Evet</option>
        </select>

        <button type="submit">Devam Et →</button>

    </form>
</div>

</body>
</html>
