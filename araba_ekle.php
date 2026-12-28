
<?php

session_start();

// Kullanıcı giriş yapmamışsa giriş sayfasına gönder
if (!isset($_SESSION["kullanici_id"])) {
    header("Location: giris.php");
    exit;
}

// Giriş yapmış kullanıcıyı karşıla
$kullaniciAdi = $_SESSION["kullanici_adi"];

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
            padding: 40px 20px;
            color: #713c59;
        }

        .kutu {
            max-width: 550px;
            margin: 70px auto;
            padding: 40px 20px;
            background: white;
            border: 1px solid #f6d7e6;
            border-radius: 18px;
            box-shadow: 0 5px 20px #d98db51c;
        }

        h2 {
            color: #bd5d8c;
        }

        a {
            display: inline-block;
            margin: 12px;
            padding: 12px 22px;
            background: #d96b9f;
            color: white;
            border-radius: 10px;
            text-decoration: none;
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

    <h2>
        Merhaba, <?= htmlspecialchars($kullaniciAdi) ?>! 🎀
    </h2>

    <p>Araba ekleme sayfasına başarıyla giriş yaptın.</p>

    <a href="index.php">Galeriye Dön</a>

    <a href="cikis.php">Çıkış Yap</a>

</div>

</body>
</html>
