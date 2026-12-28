
<?php
session_start();

$hata = "";
$kullaniciAdi = "";

$jsonDosya = __DIR__ . "/uyeler.json";

// Zaten giriş yapılmışsa ana sayfaya git
if (isset($_SESSION["kullanici_id"])) {
    header("Location: index.php");
    exit;
}

// Form gönderildiğinde
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $kullaniciAdi = trim($_POST["kullanici_adi"] ?? "");
    $sifre = $_POST["sifre"] ?? "";

    if ($kullaniciAdi === "" || $sifre === "") {

        $hata = "Bütün alanları doldurunuz.";

    } else {

        // JSON dosyasındaki üyeleri oku
        $uyeler = [];

        if (file_exists($jsonDosya)) {
            $uyeler = json_decode(file_get_contents($jsonDosya), true);

            if (!is_array($uyeler)) {
                $uyeler = [];
            }
        }

        $kullanici = null;

        // Kullanıcı adını bul
        foreach ($uyeler as $uye) {

            if (
                strtolower($uye["kullanici_adi"]) === strtolower($kullaniciAdi)
            ) {
                $kullanici = $uye;
                break;
            }
        }

        // Şifreyi doğrula
        if (
            $kullanici &&
            password_verify($sifre, $kullanici["sifre"])
        ) {

            session_regenerate_id(true);

            $_SESSION["kullanici_id"] = $kullanici["id"];
            $_SESSION["kullanici_adi"] = $kullanici["kullanici_adi"];

            header("Location: index.php");
            exit;

        } else {

            $hata = "Kullanıcı adı veya şifre hatalı.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cute Gallery - Giriş Yap</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #fff5fa;
            color: #493642;
        }

        header {
            background: linear-gradient(135deg, #f7b8d2, #fce4ef);
            text-align: center;
            padding: 35px;
            color: #713c59;
        }

        .giris-kutu {
            max-width: 420px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border: 1px solid #f6d7e6;
            border-radius: 18px;
            box-shadow: 0 5px 20px #d98db51c;
        }

        h2 {
            color: #bd5d8c;
            text-align: center;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            color: #86556f;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            box-sizing: border-box;
            border: 1px solid #edb8d1;
            border-radius: 10px;
            background: #fff7fb;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 22px;
            border: none;
            border-radius: 10px;
            background: #d96b9f;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .hata {
            padding: 12px;
            background: #ffe5e5;
            color: #a52a2a;
            border-radius: 10px;
        }

        .geri {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #bd5d8c;
            text-decoration: none;
        }
    </style>
</head>

<body>

<header>
    <h1>Cute🎀Gallery</h1>
    <p>Tekrar hoş geldin! ♡</p>
</header>

<div class="giris-kutu">

    <h2>♡ Giriş Yap ♡</h2>

    <?php if ($hata !== ""): ?>
        <div class="hata">
            <?= htmlspecialchars($hata) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="giris.php">

        <label for="kullanici_adi">Kullanıcı Adı</label>

        <input
            type="text"
            id="kullanici_adi"
            name="kullanici_adi"
            value="<?= htmlspecialchars($kullaniciAdi) ?>"
            required
        >

        <label for="sifre">Şifre</label>

        <input
            type="password"
            id="sifre"
            name="sifre"
            required
        >

        <button type="submit">♡ Giriş Yap</button>

    </form>

    <a href="index.php" class="geri">
        ← Galeriye Geri Dön
    </a>

</div>

</body>
</html>
