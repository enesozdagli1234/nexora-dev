<?php
// Doğrudan URL ile erişimi engelle, sadece POST kabul et
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// 1. Güvenlik Filtresi (XSS ve boşluk temizliği)
function temizle($veri) {
    return htmlspecialchars(strip_tags(trim($veri)), ENT_QUOTES, 'UTF-8');
}

$fullName    = temizle($_POST["full_name"] ?? "");
$email       = temizle($_POST["email"] ?? "");
$projectType = temizle($_POST["project_type"] ?? "other");
$message     = temizle($_POST["message"] ?? "");

// Sunucu tarafı temel doğrulama
$hatalar = [];
if (mb_strlen($fullName) < 3) {
    $hatalar[] = "Ad Soyad alanı en az 3 karakter olmalıdır.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $hatalar[] = "Geçerli bir e-posta adresi giriniz.";
}
if (mb_strlen($message) < 10) {
    $hatalar[] = "Proje detayları en az 10 karakter olmalıdır.";
}

// 2. Proje Türüne Göre Otomatik Hesaplama (Süre & Tahmini Bütçe)
$hesaplamaTablosu = [
    "web"      => ["ad" => "Full-Stack Web Development", "sure" => "2 - 4 Hafta", "butce" => "15.000 TL - 30.000 TL"],
    "database" => ["ad" => "Database Architecture (SQL / MSSQL)", "sure" => "1 - 2 Hafta", "butce" => "10.000 TL - 20.000 TL"],
    "compute"  => ["ad" => "Python / CUDA Compute Solution", "sure" => "2 - 3 Hafta", "butce" => "20.000 TL - 35.000 TL"],
    "other"    => ["ad" => "General Collaboration", "sure" => "Görüşme Sonrası Belirlenir", "butce" => "Proje Bazlı"]
];

$secilenProje = $hesaplamaTablosu[$projectType] ?? $hesaplamaTablosu["other"];
$tarih = date("d.m.Y H:i:s");

// 3. Hata yoksa kayitlar.txt dosyasına otomatik kaydet
$kayitBasarili = false;
if (empty($hatalar)) {
    $kayitSatiri = "========================================\n"
                 . "Tarih       : $tarih\n"
                 . "Ad Soyad    : $fullName\n"
                 . "E-Posta     : $email\n"
                 . "Proje Turu  : {$secilenProje['ad']}\n"
                 . "Tahmini Sure: {$secilenProje['sure']}\n"
                 . "Mesaj       : $message\n"
                 . "========================================\n\n";

    if (file_put_contents("kayitlar.txt", $kayitSatiri, FILE_APPEND | LOCK_EX) !== false) {
        $kayitBasarili = true;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Başvuru Durumu | Nexora Dev</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body class="d-flex align-items-center min-vh-100 py-5">
  <main class="container">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <article class="contact-form-card p-4 p-lg-5">
          <?php if (!empty($hatalar)): ?>
            <span class="section-tag text-danger">HATA / DOĞRULAMA</span>
            <h1 class="section-heading mt-2 mb-3">Başvurunuz Gönderilemedi</h1>
            <ul class="text-muted-slate mb-4">
              <?php foreach ($hatalar as $hata): ?>
                <li><?= $hata ?></li>
              <?php endforeach; ?>
            </ul>
            <a href="index.html#contact" class="btn btn-outline-slate">← Forma Geri Dön</a>
          <?php else: ?>
            <span class="section-tag text-emerald">✓ BAŞVURU ALINDI</span>
            <h1 class="section-heading mt-2 mb-3">Teşekkürler, <?= $fullName ?>!</h1>
            <p class="text-muted-slate mb-4">
              Proje talebiniz başarıyla alındı ve sistem kayıtlarına (<code>kayitlar.txt</code>) eklendi. En kısa sürede <strong><?= $email ?></strong> adresinden dönüş yapacağız.
            </p>

            <div class="p-3 mb-4" style="background-color: #0f172a; border-radius: 8px; border: 1px solid rgba(148,163,184,0.16);">
              <p class="mono-tagline text-cyan mb-2">// Otomatik Ön Değerlendirme Özeti</p>
              <ul class="list-unstyled text-muted-slate mb-0 small">
                <li class="mb-1"><strong>Hizmet Türü:</strong> <?= $secilenProje["ad"] ?></li>
                <li class="mb-1"><strong>Tahmini Teslim Süresi:</strong> <?= $secilenProje["sure"] ?></li>
                <li class="mb-1"><strong>Tahmini Bütçe Aralığı:</strong> <?= $secilenProje["butce"] ?></li>
                <li><strong>Kayıt Zamanı:</strong> <?= $tarih ?></li>
              </ul>
            </div>

            <a href="index.html" class="btn btn-emerald px-4">Ana Sayfaya Dön</a>
          <?php endif; ?>
        </article>
      </div>
    </div>
  </main>
</body>
</html>