
<?php
session_start();

// Kullanıcı giriş yapmamışsa giriş sayfasına gönder
if (!isset($_SESSION["kullanici_id"])) {
    header("Location: giris.php");
    exit;
}

$kullaniciAdi = $_SESSION["kullanici_adi"];

$jsonDosya = __DIR__ . "/arabalar.json";
$resimKlasoru = __DIR__ . "/resimler/";

$mesaj = "";
$hata = "";

// Form gönderildiğinde
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $marka = trim($_POST["marka"] ?? "");
    $model = trim($_POST["model"] ?? "");
    $yil = $_POST["yil"] ?? "";
    $fiyat = $_POST["fiyat"] ?? "";
    $renk = trim($_POST["renk"] ?? "");
    $kilometre = $_POST["kilometre"] ?? "";

    if (
        $marka === "" || $model === "" || $renk === "" ||
        !ctype_digit($yil) || !is_numeric($fiyat) ||
        !ctype_digit($kilometre) || (float)$fiyat <= 0
    ) {
        $hata = "Lütfen bütün alanları doğru şekilde doldur.";
    }
    elseif (
        !isset($_FILES["resim"]) ||
        $_FILES["resim"]["error"] !== UPLOAD_ERR_OK
    ) {
        $hata = "Lütfen bir araba fotoğrafı seç.";
    }
    elseif ($_FILES["resim"]["size"] > 5 * 1024 * 1024) {
        $hata = "Fotoğraf en fazla 5 MB olabilir.";
    }
    else {

        $uzanti = strtolower(
            pathinfo($_FILES["resim"]["name"], PATHINFO_EXTENSION)
        );

        $izinliUzantilar = ["jpg", "jpeg", "png", "webp"];

        $resimBilgisi = getimagesize($_FILES["resim"]["tmp_name"]);

        if (!in_array($uzanti, $izinliUzantilar) || $resimBilgisi === false) {
            $hata = "Yalnızca JPG, JPEG, PNG veya WEBP fotoğraf yükleyebilirsin.";
        }
        else {

            $arabalar = json_decode(file_get_contents($jsonDosya), true);

            if (!is_array($arabalar)) {
                $hata = "Arabalar JSON dosyası okunamadı.";
            }
            else {

                // Yeni araba için benzersiz ID oluştur
                $enBuyukId = 0;

                foreach ($arabalar as $araba) {
                    $enBuyukId = max($enBuyukId, (int)$araba["id"]);
                }

                $yeniId = $enBuyukId + 1;

                // Fotoğrafı resimler klasörüne kaydet
                $resimAdi = uniqid("araba_") . "." . $uzanti;

                if (!is_dir($resimKlasoru)) {
                    mkdir($resimKlasoru, 0755, true);
                }

                $resimYolu = $resimKlasoru . $resimAdi;

                if (move_uploaded_file($_FILES["resim"]["tmp_name"], $resimYolu)) {

                    // Yeni araba bilgilerini oluştur
                    $yeniAraba = [
                        "id" => $yeniId,
                        "marka" => $marka,
                        "model" => $model,
                        "yil" => (int)$yil,
                        "fiyat" => (float)$fiyat,
                        "renk" => $renk,
                        "kilometre" => (int)$kilometre,
                        "resim" => $resimAdi
                    ];

                    // Arabayı JSON listesine ekle
                    $arabalar[] = $yeniAraba;

                    $json = json_encode(
                        $arabalar,
                        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
                    );

                    if (file_put_contents($jsonDosya, $json, LOCK_EX) !== false) {
                        $mesaj = "Araban başarıyla galeriye eklendi! 🎀";
                    }
                    else {
                        unlink($resimYolu);
                        $hata = "Araba JSON dosyasına kaydedilemedi.";
                    }
                }
                else {
                    $hata = "Fotoğraf yüklenirken bir hata oluştu.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cute Gallery - Araba Ekle</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff5fa;
            color: #493642;
            text-align: center;
        }

        header {
            background: linear-gradient(135deg, #f7b8d2, #fce4ef);
            padding: 35px 20px;
            color: #713c59;
        }

        .kutu {
            max-width: 550px;
            margin: 40px auto;
            padding: 35px 25px;
            background: white;
            border: 1px solid #f6d7e6;
            border-radius: 18px;
            box-shadow: 0 5px 20px #d98db51c;
        }

        h2 {
            color: #bd5d8c;
        }

        label {
            display: block;
            text-align: left;
            margin-top: 15px;
            color: #86556f;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #edb8d1;
            border-radius: 10px;
            background: #fff7fb;
            box-sizing: border-box;
        }

        button, a {
            display: inline-block;
            margin: 12px 5px;
            padding: 12px 22px;
            background: #d96b9f;
            color: white;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover, a:hover {
            background: #bd5d8c;
        }

        .mesaj {
            color: #24834b;
            font-weight: bold;
        }

        .hata {
            color: #bd315d;
            font-weight: bold;
        }
    </style>
</head>

<body>

<header>
    <h1>Cute🎀Gallery</h1>
    <p>Araba ekleme sayfası ♡</p>
</header>

<div class="kutu">

    <h2>Merhaba, <?= htmlspecialchars($kullaniciAdi) ?>! 🎀</h2>

    <h3>♡ Yeni Araba Ekle ♡</h3>

    <?php if ($mesaj !== ""): ?>
        <p class="mesaj"><?= htmlspecialchars($mesaj) ?></p>
    <?php endif; ?>

    <?php if ($hata !== ""): ?>
        <p class="hata"><?= htmlspecialchars($hata) ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Marka</label>
        <input type="text" name="marka" required>

        <label>Model</label>
        <input type="text" name="model" required>

        <label>Üretim Yılı</label>
        <input type="number" name="yil" min="1900" max="2100" required>

        <label>Fiyat (TL)</label>
        <input type="number" name="fiyat" min="1" step="0.01" required>

        <label>Renk</label>
        <input type="text" name="renk" required>

        <label>Kilometre</label>
        <input type="number" name="kilometre" min="0" required>

        <label>Araba Fotoğrafı</label>
        <input type="file" name="resim" accept=".jpg,.jpeg,.png,.webp" required>

        <button type="submit">♡ Arabayı Galeriye Ekle</button>

    </form>

    <a href="index.php">Galeriye Dön</a>
    <a href="cikis.php">Çıkış Yap</a>

</div>

</body>
</html>
