<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İlaç Yan Etki Analizi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="box">
    <h1 style="margin-bottom: 10px;">Hoş Geldiniz</h1>
    <p style="color: #ccc; margin-bottom: 30px;">
        Yapay zeka destekli sistemimizle ilaçların yan etkilerini ve sağlık durumunuza risklerini anında öğrenin.
    </p>

    <form action="search.php" method="POST">
        <h2 style="border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom:10px;">İlaçlarınızı Ekleyin</h2>

        <div id="drugList">
            <input type="text" name="drugs[]" placeholder="1. İlaç Adı (örn: Parol)" required>
        </div>

        <button type="button" onclick="addDrug()" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.4);">
            + Başka İlaç Ekle
        </button>
        
        <button type="submit">ANALİZE BAŞLA →</button>
    </form>
</div>

<script>
function addDrug() {
    let div = document.createElement("div");
    let input = document.createElement("input");
    input.type = "text";
    input.name = "drugs[]";
    input.placeholder = "Diğer İlaç Adı";
    input.required = true;
    
    // حركة بسيطة عند الإضافة
    input.style.animation = "fadeSlide 0.5s";
    
    div.appendChild(input);
    document.getElementById("drugList").appendChild(div);
}
</script>

<style>
@keyframes fadeSlide {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

</body>
</html>