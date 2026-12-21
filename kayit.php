<?php
require_once "baglanti.php";
$kullaniciAdi = "";
$email = "";
$hatalar = [];
$basarili = false;
$maskeliEmail = "";
$puan = 0;
$guclukDurumu = "Zayıf";

// Şifre gücünü hesaplayan fonksiyon
function sifre_puani($s) {
    $puan = 0;

    if (strlen($s) >= 8) {
        $puan++;
    }

    if (preg_match('/[A-Z]/', $s)) {
        $puan++;
    }

    if (preg_match('/[a-z]/', $s)) {
        $puan++;
    }

    if (preg_match('/[0-9]/', $s)) {
        $puan++;
    }

    if (preg_match('/[^a-zA-Z0-9]/', $s)) {
        $puan++;
    }

    return $puan;
}

// Şifre puanına göre durum belirleme
function sifre_durumu($puan) {
    if ($puan <= 2) {
        return "Zayıf";
    } elseif ($puan == 3) {
        return "Orta";
    } else {
        return "Güçlü";
    }
}

// E-posta adresini maskeleme
function email_maskele($email) {
    $parcalar = explode("@", $email);

    $isim = $parcalar[0];
    $alanAdi = $parcalar[1];

    return substr($isim, 0, 1)
        . str_repeat("*", max(3, strlen($isim) - 1))
        . "@"
        . $alanAdi;
}

// Form gönderildiğinde
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Kullanıcı adı temizleme
    $kullaniciAdi = trim($_POST["kullanici_adi"] ?? "");

    // E-posta temizleme
    $email = trim($_POST["email"] ?? "");

    // Şifre
    $sifre = $_POST["sifre"] ?? "";

    // Kullanıcı adı kontrolü
if ($kullaniciAdi === "") {

    $hatalar[] = "Kullanıcı adı boş bırakılamaz.";

} else {

    // Kullanıcı adı veritabanında var mı?
    $sorgu = $baglanti->prepare(
        "SELECT id FROM kullanicilar WHERE kullanici_adi = ?"
    );

    $sorgu->execute([$kullaniciAdi]);

    if ($sorgu->fetch()) {
        $hatalar[] = "Bu kullanıcı adı zaten alınmış. Lütfen başka bir kullanıcı adı seçiniz.";
    }
}
    }

    // E-posta kontrolü
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $hatalar[] = "Geçerli bir e-posta adresi giriniz.";
    }

    // Şifre puanı
    $puan = sifre_puani($sifre);
    $guclukDurumu = sifre_durumu($puan);

    // Güçlü şifre kontrolü
    if ($puan < 4) {
        $hatalar[] = "Şifreniz yeterince güçlü değil. En az 4 kriteri karşılamalıdır.";
    }

    // Bütün kontroller başarılıysa
if (empty($hatalar)) {

    $sifreHash = password_hash($sifre, PASSWORD_DEFAULT);

    $ekle = $baglanti->prepare(
        "INSERT INTO kullanicilar (kullanici_adi, email, sifre)
         VALUES (?, ?, ?)"
    );

    $ekle->execute([
        $kullaniciAdi,
        $email,
        $sifreHash
    ]);

    $basarili = true;
    $maskeliEmail = email_maskele($email);
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cute Gallery - Kayıt Ol</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff5fa;
            color: #493642;
        }

        header {
            background: linear-gradient(135deg, #f7b8d2, #fce4ef);
            text-align: center;
            padding: 35px 20px;
            color: #713c59;
        }

        header h1 {
            margin: 0 0 10px;
        }

        .kayit-kutu {
            max-width: 480px;
            margin: 45px auto;
            padding: 30px;
            background: white;
            border: 1px solid #f6d7e6;
            border-radius: 18px;
            box-shadow: 0 5px 20px #d98db51c;
        }

        .kayit-kutu h2 {
            color: #bd5d8c;
            text-align: center;
        }

        .form-grup {
            margin-bottom: 20px;
        }

        .form-grup label {
            display: block;
            margin-bottom: 8px;
            color: #86556f;
            font-weight: bold;
        }

        .form-grup input {
            width: 100%;
            padding: 13px;
            border: 1px solid #edb8d1;
            border-radius: 10px;
            background: #fff7fb;
            font-size: 15px;
        }

        .kayit-buton {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #d96b9f;
            color: white;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
        }

        .kayit-buton:hover {
            background: #bd5d8c;
        }

        .sifre-bilgi {
            margin-top: 10px;
            font-size: 14px;
            color: #86556f;
            line-height: 1.7;
        }

        .sifre-durum {
            margin-top: 12px;
            padding: 10px;
            border-radius: 8px;
            background: #ffe5f0;
            color: #b53f79;
            font-weight: bold;
        }

        .hata {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 10px;
            background: #ffe5e5;
            color: #a52a2a;
        }

        .basari {
            padding: 18px;
            border-radius: 12px;
            background: #ffe5f0;
            color: #a84576;
            text-align: center;
            line-height: 1.8;
        }

        .geri {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #bd5d8c;
            text-decoration: none;
            font-weight: bold;
        }

        footer {
            margin-top: 50px;
            padding: 22px;
            background: #f7c9dd;
            text-align: center;
            color: #713c59;
        }
    </style>
</head>

<body>

<header>
    <h1>Cute🎀Gallery</h1>
    <p>Aramıza katıl! ♡</p>
</header>

<div class="kayit-kutu">

    <h2>♡ Kayıt Ol ♡</h2>

    <?php if ($basarili): ?>

        <div class="basari">
            <h3>Hoş geldin, <?= htmlspecialchars($kullaniciAdi) ?>! 🎀</h3>

            <p>Kayıt formun başarıyla doğrulandı.</p>

            <p>E-posta adresin: 
                <strong><?= htmlspecialchars($maskeliEmail) ?></strong>
            </p>
        </div>

    <?php else: ?>

        <?php foreach ($hatalar as $hata): ?>
            <div class="hata">
                <?= htmlspecialchars($hata) ?>
            </div>
        <?php endforeach; ?>

        <form method="POST" action="kayit.php">

            <div class="form-grup">
                <label for="kullanici_adi">Kullanıcı Adı</label>

                <input
                    type="text"
                    id="kullanici_adi"
                    name="kullanici_adi"
                    placeholder="Kullanıcı adınızı giriniz"
                    value="<?= htmlspecialchars($kullaniciAdi) ?>"
                    required
                >
            </div>

            <div class="form-grup">
                <label for="email">E-posta Adresi</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="ornek@mail.com"
                    value="<?= htmlspecialchars($email) ?>"
                    required
                >
            </div>

            <div class="form-grup">
                <label for="sifre">Şifre</label>

                <input
                    type="password"
                    id="sifre"
                    name="sifre"
                    placeholder="Güçlü bir şifre oluşturunuz"
                    required
                >

                <div class="sifre-bilgi">
                    Şifreniz şu kriterleri karşılamalıdır:

                    <ul>
                        <li>En az 8 karakter</li>
                        <li>En az bir büyük harf</li>
                        <li>En az bir küçük harf</li>
                        <li>En az bir rakam</li>
                        <li>En az bir özel karakter</li>
                    </ul>
                </div>

                <div class="sifre-durum" id="sifreDurum">
                    Şifre Gücü: Zayıf (0/5)
                </div>
            </div>

            <button type="submit" class="kayit-buton">
                ♡ Kayıt Ol
            </button>

        </form>

    <?php endif; ?>

    <a href="index.php" class="geri">
        ← Galeriye Geri Dön
    </a>

</div>

<footer>
    ♡ Cute Gallery - Tatlı arabalar, tatlı bir dünya 🎀
</footer>

<script>
    const sifreKutusu = document.getElementById("sifre");
    const sifreDurum = document.getElementById("sifreDurum");

    if (sifreKutusu && sifreDurum) {

        sifreKutusu.addEventListener("input", function() {

            const sifre = sifreKutusu.value;
            let puan = 0;

            if (sifre.length >= 8) puan++;
            if (/[A-Z]/.test(sifre)) puan++;
            if (/[a-z]/.test(sifre)) puan++;
            if (/[0-9]/.test(sifre)) puan++;
            if (/[^a-zA-Z0-9]/.test(sifre)) puan++;

            let durum;

            if (puan <= 2) {
                durum = "Zayıf";
            } else if (puan === 3) {
                durum = "Orta";
            } else {
                durum = "Güçlü";
            }

            sifreDurum.textContent =
                "Şifre Gücü: " + durum + " (" + puan + "/5)";
        });
    }
</script>

</body>
</html>.
