<?php
// نبدأ الجلسة ونتصل بقاعدة البيانات
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require "db.php"; // ضروري جداً عشان نحفظ السجل
include 'navbar.php';

// ==========================
// 1. SYSTEM DICTIONARY (MAPPING ENGLISH -> TURKISH)
// ==========================
function translateToTurkish($text) {
    $upperText = strtoupper(trim($text));

    $dictionary = [
        "NAUSEA" => "Mide Bulantısı",
        "VOMITING" => "Kusma",
        "DIARRHOEA" => "İshal",
        "CONSTIPATION" => "Kabızlık",
        "ABDOMINAL PAIN" => "Karın Ağrısı",
        "ABDOMINAL TENDERNESS" => "Karın Hassasiyeti",
        "LOWER GASTROINTESTINAL HAEMORRHAGE" => "Bağırsak Kanaması",
        "DYSGEUSIA" => "Tat Alma Bozukluğu",
        "ORAL PAIN" => "Ağız Ağrısı",
        "ORAL MUCOSAL ERYTHEMA" => "Ağız İçi Kızarıklık",
        "INCREASED APPETITE" => "İştah Artışı",
        "DRY MOUTH" => "Ağız Kuruluğu",
        "PAIN" => "Ağrı",
        "HEADACHE" => "Baş Ağrısı",
        "BACK PAIN" => "Sırt Ağrısı",
        "CHEST PAIN" => "Göğüs Ağrısı",
        "ARTHRALGIA" => "Eklem Ağrısı",
        "MYALGIA" => "Kas Ağrısı",
        "FATIGUE" => "Yorgunluk",
        "ASTHENIA" => "Halsizlik",
        "MALAISE" => "Kırgınlık / Rahatsızlık Hissi",
        "PYREXIA" => "Ateş",
        "OEDEMA PERIPHERAL" => "Ödem (Ayak/El Şişmesi)",
        "FLUID RETENTION" => "Sıvı Tutulumu (Şişkinlik)",
        "DEHYDRATION" => "Sıvı Kaybı (Dehidrasyon)",
        "WEIGHT INCREASED" => "Kilo Artışı",
        "WEIGHT DECREASED" => "Kilo Kaybı",
        "NIGHT SWEATS" => "Gece Terlemeleri",
        "COLD SWEAT" => "Soğuk Terleme",
        "HYPERHIDROSIS" => "Aşırı Terleme",
        "INFLUENZA" => "Grip",
        "PNEUMONIA" => "Zatürre",
        "DEATH" => "Ölüm (Çok Nadir)",
        "HYPERTENSION" => "Yüksek Tansiyon",
        "BLOOD PRESSURE INCREASED" => "Tansiyon Yükselmesi",
        "PALPITATIONS" => "Çarpıntı",
        "HEART RATE INCREASED" => "Nabız Artışı",
        "CEREBROVASCULAR ACCIDENT" => "İnme / Felç",
        "HAEMOGLOBIN DECREASED" => "Hemoglobin Düşüklüğü (Kansızlık)",
        "PLATELET COUNT DECREASED" => "Trombosit Düşüklüğü",
        "BLOOD COUNT ABNORMAL" => "Kan Değerlerinde Anormallik",
        "INCREASED TENDENCY TO BRUISE" => "Kolay Morarma Eğilimi",
        "HYPERLIPIDAEMIA" => "Yüksek Kolesterol",
        "TRANSFUSION" => "Kan Nakli İhtiyacı",
        "DIZZINESS" => "Baş Dönmesi",
        "INSOMNIA" => "Uykusuzluk",
        "AMNESIA" => "Hafıza Kaybı",
        "PANIC ATTACK" => "Panik Atak",
        "ANXIETY" => "Kaygı / Endişe",
        "BIPOLAR DISORDER" => "Bipolar Bozukluk",
        "GRAND MAL CONVULSION" => "Şiddetli Nöbet (Epilepsi)",
        "DYSPNOEA" => "Nefes Darlığı",
        "COUGH" => "Öksürük",
        "NASOPHARYNGITIS" => "Üst Solunum Yolu Enfeksiyonu",
        "RASH" => "Deri Döküntüsü",
        "PRURITUS" => "Kaşıntı",
        "SKIN CANCER" => "Cilt Kanseri",
        "DRY EYE" => "Göz Kuruluğu",
        "BLINDNESS" => "Görme Kaybı / Körlük",
        "EPISTAXIS" => "Burun Kanaması",
        "ALOPECIA" => "Saç Dökülmesi",
        "TYPE 2 DIABETES MELLITUS" => "Tip 2 Diyabet (Şeker)",
        "RENAL FAILURE" => "Böbrek Yetmezliği",
        "INCONTINENCE" => "İdrar Kaçırma",
        "DRUG HYPERSENSITIVITY" => "İlaç Aşırı Duyarlılığı",
        "OFF LABEL USE" => "Endikasyon Dışı Kullanım",
        "WRONG TECHNIQUE IN PRODUCT USAGE PROCESS" => "Hatalı Kullanım Tekniği"
    ];

    if (array_key_exists($upperText, $dictionary)) {
        return $dictionary[$upperText];
    } 
    
    if (strpos($upperText, 'PAIN') !== false) return "Ağrı (Genel)";
    if (strpos($upperText, 'HEADACHE') !== false) return "Baş Ağrısı";
    if (strpos($upperText, 'INFECTION') !== false) return "Enfeksiyon";
    if (strpos($upperText, 'FRACTURE') !== false) return "Kemik Kırığı";
    if (strpos($upperText, 'HEMORRHAGE') !== false) return "Kanama";
    if (strpos($upperText, 'HYPERSENSITIVITY') !== false) return "Aşırı Duyarlılık";
    if (strpos($upperText, 'BLOOD PRESSURE') !== false) return "Tansiyon Değişimi";

    return ucfirst(strtolower($text)); 
}

// ==========================
// 2. GET USER INPUT
// ==========================
$drugs = $_POST["drugs"] ?? [];

// استقبال البيانات الصحية
$chronic   = $_POST["chronic"] ?? "hayir";
$allergy   = $_POST["allergy"] ?? "hayir";
$other_meds= $_POST["other_meds"] ?? "hayir";
$kidney    = $_POST["kidney"] ?? "hayir";
$pressure  = $_POST["pressure"] ?? "hayir";
$stomach   = $_POST["stomach"] ?? "hayir";
$pregnancy = $_POST["pregnancy"] ?? "hayir";
$elderly   = $_POST["elderly"] ?? "hayir";

// التحقق من وجود أدوية
if (!is_array($drugs) || count($drugs) == 0) {
    echo "<div class='box'>Hiç ilaç girilmedi! <br><a href='index.php'><button>Geri Dön</button></a></div>";
    exit;
}

$drugs = array_map("strtoupper", $drugs);

// ==========================
// 3. SAVE TO HISTORY (NEW FEATURE)
// ==========================
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    // تحويل المصفوفة لنص لحفظها في الداتابيز
    $drugsString = implode(", ", $drugs); 
    
    // استخدام Prepared Statement للحماية
    $stmt = $conn->prepare("INSERT INTO history (user_id, drug_name, searched_at) VALUES (?, ?, NOW())");
    if ($stmt) {
        $stmt->bind_param("is", $userId, $drugsString);
        $stmt->execute();
        $stmt->close();
    }
}

// ==========================
// 4. API FETCH & PROCESS
// ==========================
function getSideEffects($drug) {
    $url = "https://api.fda.gov/drug/event.json?search=patient.drug.medicinalproduct:$drug&limit=20";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["User-Agent: Mozilla/5.0"]);
    $response = curl_exec($ch);
    
    if(curl_errno($ch)){
        return ["Bağlantı Hatası"];
    }
    curl_close($ch);

    $data = json_decode($response, true);
    $effects = [];

    if (isset($data["results"])) {
        foreach ($data["results"] as $entry) {
            if (isset($entry["patient"]["reaction"])) {
                foreach ($entry["patient"]["reaction"] as $rx) {
                    if (isset($rx["reactionmeddrapt"])) {
                        $translated = translateToTurkish($rx["reactionmeddrapt"]);
                        $effects[] = $translated;
                    }
                }
            }
        }
    }
    return array_unique($effects);
}

$allEffects = [];
foreach ($drugs as $drug) {
    $rawEffects = getSideEffects($drug);
    $allEffects[$drug] = empty($rawEffects) ? ["Veri bulunamadı veya güvenli."] : $rawEffects;
}

$commonEffects = [];
if (count($allEffects) > 1) {
    $effectLists = array_values($allEffects);
    $commonEffects = call_user_func_array("array_intersect", $effectLists);
    $commonEffects = array_unique($commonEffects);
}

// ==========================
// 5. RISK ANALYSIS LOGIC
// ==========================
$messages = [];
$riskClass = "risk-low";
$riskLevel = "Düşük Risk ✅";

if ($pregnancy === "evet") {
    $riskClass = "risk-high";
    $riskLevel = "Yüksek Risk 🚨";
    $messages[] = "HAMİLELİK DURUMU: İlaç kullanımı bebek için riskli olabilir. Lütfen DOKTORUNUZA DANIŞMADAN kullanmayınız!";
}
elseif ($kidney === "evet") {
    $riskClass = "risk-high";
    $riskLevel = "Yüksek Risk 🚨";
    $messages[] = "Böbrek yetmezliği durumunda ilaçların atılımı zorlaşabilir ve zehirlenme riski artabilir.";
}
else {
    $issues = [];
    if ($chronic === "evet")    $issues[] = "Kronik Hastalık";
    if ($allergy === "evet")    $issues[] = "Alerji Geçmişi";
    if ($pressure === "evet")   $issues[] = "Yüksek Tansiyon";
    if ($stomach === "evet")    $issues[] = "Mide Hassasiyeti";
    if ($elderly === "evet")    $issues[] = "65 Yaş Üstü";
    if ($other_meds === "evet") $issues[] = "Diğer İlaç Kullanımı";

    $count = count($issues);

    if ($count == 0) {
        $messages[] = "Genel sağlık durumunuza göre önemli bir risk tespit edilmedi.";
    } elseif ($count <= 2) {
        $riskClass = "risk-med";
        $riskLevel = "Orta Risk ⚠️";
        if (in_array("Mide Hassasiyeti", $issues)) $messages[] = "Mide rahatsızlığınız için ilaçları tok karnına almanız önerilebilir.";
        if (in_array("Yüksek Tansiyon", $issues)) $messages[] = "Bazı ilaçlar tansiyonu yükseltebilir, düzenli ölçüm yapınız.";
        if (in_array("65 Yaş Üstü", $issues)) $messages[] = "Yaşlı hastalarda ilaç yan etkileri (baş dönmesi vb.) daha belirgin olabilir.";
        if (in_array("Alerji Geçmişi", $issues)) $messages[] = "Alerjik bünyeniz olduğu için ilk kullanımda dikkatli olun.";
    } else {
        $riskClass = "risk-high";
        $riskLevel = "Yüksek Risk 🚨";
        $messages[] = "Birden fazla risk faktörünüz var. İlaç etkileşimleri tehlikeli olabilir.";
        $messages[] = "Mutlaka uzman bir hekim kontrolünde kullanın.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Analiz Sonuçları</title>
<link rel="stylesheet" href="style.css">
<style>
    /* تنسيق خاص للطباعة فقط */
    @media print {
        body { background: #fff; color: #000; }
        .navbar, button, .results-grid { display: none; } /* إخفاء الأزرار عند الطباعة */
        .glass-card { 
            box-shadow: none; 
            border: 1px solid #ccc; 
            color: #000; 
            background: #fff !important; 
            page-break-inside: avoid;
        }
        h1, h2, h3 { color: #000 !important; text-shadow: none !important; }
        ul li { color: #000 !important; }
    }
</style>
</head>
<body>

<div class="wide-container">

    <h1 style="text-align:center; text-shadow:0 0 10px rgba(0,0,0,0.5);">Analiz Raporu</h1>

    <div class="glass-card <?= $riskClass ?>" style="margin-bottom: 30px; border-left-width: 8px;">
        <h2 style="margin-top:0;">Sağlık Analizi: <?= $riskLevel ?></h2>
        <?php foreach ($messages as $m): ?>
            <p style="font-size: 18px;">• <?= $m ?></p>
        <?php endforeach; ?>
    </div>

    <?php if (count($drugs) > 1): ?>
    <div class="glass-card" style="border-color: #ff9800; margin-bottom: 30px;">
        <h3 style="color: #ff9800;">⚡ İlaçlar Arası Ortak Yan Etkiler (Etkileşim Riski)</h3>
        <?php if (!empty($commonEffects)): ?>
            <p style="font-size:14px; color:#ccc;">(Bu etkiler girilen ilaçların hepsinde görülebilir)</p>
            <ul style="column-count: 2;">
                <?php foreach ($commonEffects as $ce): ?>
                    <li><?= $ce ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Ortak yan etki bulunamadı.</p>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="results-grid">
        <?php foreach ($allEffects as $drug => $effects): ?>
            <div class="glass-card">
                <h3>💊 <?= $drug ?></h3>
                <ul style="max-height: 250px; overflow-y: auto;">
                    <?php foreach ($effects as $e): ?>
                        <li><?= $e ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="text-align:center; margin-top:40px; display: flex; gap: 10px; justify-content: center;">
        <button onclick="window.print()" style="background: #28a745; width: auto; padding: 15px 30px;">
            📄 Raporu Yazdır / PDF
        </button>
        
        <a href="index.php"><button style="width: auto; padding: 15px 30px;">Yeni Sorgu Yap</button></a>
    </div>

</div>

</body>
</html>