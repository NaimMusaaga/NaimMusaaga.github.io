<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sağlık Soruları</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS الخاص بالقسم المخفي */
        #extraQuestions {
            display: none; 
            border-top: 1px solid rgba(255,255,255,0.2);
            margin-top: 20px;
            padding-top: 20px;
            animation: fadeIn 0.5s;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .toggle-btn {
            background: transparent;
            border: 1px dashed rgba(255,255,255,0.5);
            color: #00d4ff;
            font-size: 14px;
            margin-top: 15px;
            padding: 10px;
        }
        .toggle-btn:hover {
            background: rgba(255,255,255,0.1);
            border-color: #fff;
        }

        /* -------------------------------------
           شاشة التحميل (Loading Spinner) - جديد 
           ------------------------------------- */
        #loaderOverlay {
            display: none; /* مخفي افتراضياً */
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.85); /* خلفية معتمة */
            z-index: 9999;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            color: white;
            backdrop-filter: blur(5px);
        }
        .spinner {
            width: 60px;
            height: 60px;
            border: 5px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: #00d4ff; /* لون الدوران */
            animation: spin 1s ease-in-out infinite;
            margin-bottom: 20px;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<div id="loaderOverlay">
    <div class="spinner"></div>
    <h3>Veriler Yapay Zeka ile Analiz Ediliyor...</h3>
    <p style="color:#aaa; font-size:14px;">Lütfen bekleyiniz (API Bağlantısı Sağlanıyor)</p>
</div>

<?php include 'navbar.php'; ?>

<div class="box">
    <h2>Sağlık Profiliniz</h2>
    <p style="color:#bbb; font-size:14px;">Daha doğru sonuçlar için lütfen sağlık durumunuzu belirtiniz.</p>

    <form id="analysisForm" action="result.php" method="POST">

        <?php 
        if (isset($_POST["drugs"])) {
            foreach ($_POST["drugs"] as $d) {
                echo '<input type="hidden" name="drugs[]" value="'. htmlspecialchars($d) .'">';
            }
        }
        ?>

        <div style="text-align: left; margin-top: 20px;">
            <h3 style="font-size:16px; color:#ddd; margin-bottom:10px;">Temel Bilgiler</h3>
            
            <label>Kronik bir hastalığınız var mı? (Genel)</label>
            <select name="chronic">
                <option value="hayir">Hayır</option>
                <option value="evet">Evet</option>
            </select>

            <label>Şu an başka ilaç kullanıyor musunuz?</label>
            <select name="other_meds">
                <option value="hayir">Hayır</option>
                <option value="evet">Evet</option>
            </select>

            <label>Alerjik bir bünyeniz var mı?</label>
            <select name="allergy">
                <option value="hayir">Hayır</option>
                <option value="evet">Evet</option>
            </select>

            <button type="button" class="toggle-btn" onclick="toggleExtra()">
                ▼ Daha detaylı analiz için tıklayın (Opsiyonel)
            </button>

            <div id="extraQuestions">
                <h3 style="font-size:16px; color:#00d4ff; margin-bottom:10px;">Detaylı Sağlık Durumu</h3>

                <label>Böbrek yetmezliği veya sorunu?</label>
                <select name="kidney">
                    <option value="hayir">Hayır</option>
                    <option value="evet">Evet</option>
                </select>

                <label>Yüksek tansiyon?</label>
                <select name="pressure">
                    <option value="hayir">Hayır</option>
                    <option value="evet">Evet</option>
                </select>

                <label>Mide rahatsızlığı (Ülser/Reflü)?</label>
                <select name="stomach">
                    <option value="hayir">Hayır</option>
                    <option value="evet">Evet</option>
                </select>

                <label>Hamilelik veya emzirme durumu?</label>
                <select name="pregnancy">
                    <option value="hayir">Hayır</option>
                    <option value="evet">Evet</option>
                </select>

                <label>Yaşınız 65'in üzerinde mi?</label>
                <select name="elderly">
                    <option value="hayir">Hayır</option>
                    <option value="evet">Evet</option>
                </select>
            </div>

        </div>

        <button type="submit" style="margin-top: 30px;">ANALİZ ET 🔍</button>

    </form>
</div>

<script>
function toggleExtra() {
    var x = document.getElementById("extraQuestions");
    if (x.style.display === "none" || x.style.display === "") {
        x.style.display = "block";
    } else {
        x.style.display = "none";
    }
}

// كود تشغيل شاشة التحميل عند الضغط على زر التحليل
document.getElementById('analysisForm').addEventListener('submit', function() {
    // إظهار شاشة التحميل
    document.getElementById('loaderOverlay').style.display = 'flex';
    // (اختياري) يمكن تغيير نص الزر
    document.querySelector('button[type="submit"]').innerHTML = "İşleniyor...";
});
</script>

</body>
</html>