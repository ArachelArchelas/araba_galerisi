<?php
session_start();

$jsonDosya = __DIR__ . "/arabalar.json";
$satisDosya = __DIR__ . "/satislar.txt";

// Satış işlemi
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["satildi"])) {

    if (!isset($_SESSION["kullanici_id"])) {
        header("Location: giris.php");
        exit;
    }

    $arabalar = json_decode(file_get_contents($jsonDosya), true) ?? [];
    $satilanId = (int)$_POST["satildi"];

    foreach ($arabalar as $anahtar => $araba) {

        if ((int)$araba["id"] === $satilanId) {

            $kayit = date("d.m.Y") . ";"
                . str_replace(";", " ", $araba["marka"]) . ";"
                . str_replace(";", " ", $araba["model"]) . ";"
                . $araba["fiyat"] . PHP_EOL;

            file_put_contents($satisDosya, $kayit, FILE_APPEND | LOCK_EX);

            unset($arabalar[$anahtar]);

            file_put_contents(
                $jsonDosya,
                json_encode(array_values($arabalar), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
                LOCK_EX
            );

            break;
        }
    }

    header("Location: index.php");
    exit;
}

// Arabaları JSON dosyasından oku
$arabalar = json_decode(file_get_contents($jsonDosya), true) ?? [];

// Marka listesini oluştur
$markalar = array_unique(array_column($arabalar, "marka"));
sort($markalar);

// Filtreler
$seciliMarka = trim($_GET["marka"] ?? "");
$seciliYil = trim($_GET["yil"] ?? "");
$seciliSiralama = $_GET["siralama"] ?? "artan";

// Marka filtresi
if ($seciliMarka !== "") {
    $arabalar = array_filter($arabalar, function ($araba) use ($seciliMarka) {
        return $araba["marka"] === $seciliMarka;
    });
}

// Yıl filtresi
if ($seciliYil !== "" && ctype_digit($seciliYil)) {
    $arabalar = array_filter($arabalar, function ($araba) use ($seciliYil) {
        return (int)$araba["yil"] === (int)$seciliYil;
    });
}

// Fiyat sıralama fonksiyonu
function kabarcik_sirala($arabalar, $yon = "artan") {

    $arabalar = array_values($arabalar);
    $adet = count($arabalar);

    for ($i = 0; $i < $adet - 1; $i++) {
        for ($j = 0; $j < $adet - $i - 1; $j++) {

            $fiyat1 = (float)$arabalar[$j]["fiyat"];
            $fiyat2 = (float)$arabalar[$j + 1]["fiyat"];

            $degistir = false;

            if ($yon === "artan" && $fiyat1 > $fiyat2) {
                $degistir = true;
            }

            if ($yon === "azalan" && $fiyat1 < $fiyat2) {
                $degistir = true;
            }

            if ($degistir) {
                $gecici = $arabalar[$j];
                $arabalar[$j] = $arabalar[$j + 1];
                $arabalar[$j + 1] = $gecici;
            }
        }
    }

    return $arabalar;
}

$arabalar = kabarcik_sirala($arabalar, $seciliSiralama);

// Toplam satış tutarını hesapla
$toplamSatis = 0;

if (file_exists($satisDosya)) {
    $satislar = file($satisDosya, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($satislar as $satis) {
        $bilgiler = explode(";", $satis);

        if (count($bilgiler) >= 4 && is_numeric($bilgiler[3])) {
            $toplamSatis += (float)$bilgiler[3];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Araba Galerisi</title>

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
        color: #713c59;
        text-align: center;
        padding: 45px 20px;
        border-bottom: 4px solid #e88db5;
    }

    header h1 {
        font-size: 38px;
        margin: 0 0 12px;
        letter-spacing: 1px;
    }

    header p {
        color: #86556f;
        font-size: 17px;
        margin: 0;
    }

    .galeri {
        max-width: 1200px;
        margin: 35px auto;
        padding: 0 20px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 25px;
    }

    .araba {
        background: #ffffff;
        padding: 20px;
        border-radius: 18px;
        box-shadow: 0 5px 20px #d98db51c;
        border: 1px solid #f6d7e6;
        transition: transform 0.25s, box-shadow 0.25s;
        overflow: hidden;
    }

    .araba:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 28px #d98db540;
    }

    .araba img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 12px;
    }

    .araba h2 {
        color: #bd5d8c;
        font-size: 22px;
        margin: 8px 0 15px;
    }

    .araba p {
        color: #725b69;
        line-height: 1.6;
        margin: 8px 0;
    }

    .fiyat {
        display: inline-block;
        background: #ffe5f0;
        color: #b53f79 !important;
        font-size: 20px;
        font-weight: bold;
        padding: 9px 12px;
        border-radius: 10px;
    }

    footer {
        background: #f7c9dd;
        color: #713c59;
        text-align: center;
        padding: 22px;
        margin-top: 45px;
    }

    @media (max-width: 600px) {
        header h1 {
            font-size: 29px;
        }

        .galeri {
            padding: 0 14px;
            gap: 16px;
        }
    }
    
.filtre-alani {
    max-width: 1160px;
    margin: 30px auto;
    padding: 25px;
    background: #ffffff;
    border: 1px solid #f6d7e6;
    border-radius: 18px;
    box-shadow: 0 5px 20px #d98db51c;
}

.filtre-alani h2 {
    color: #bd5d8c;
    text-align: center;
    margin-top: 0;
    margin-bottom: 22px;
}

.filtre-form {
    display: flex;
    flex-wrap: wrap;
    align-items: end;
    gap: 15px;
}

.filtre-grup {
    flex: 1;
    min-width: 180px;
}

.filtre-grup label {
    display: block;
    color: #86556f;
    font-weight: bold;
    margin-bottom: 8px;
}

.filtre-grup select,
.filtre-grup input {
    width: 100%;
    padding: 12px;
    border: 1px solid #edb8d1;
    border-radius: 10px;
    background: #fff7fb;
    color: #493642;
    font-size: 15px;
}

.filtre-buton,
.temizle-buton {
    padding: 13px 18px;
    border: none;
    border-radius: 10px;
    background: #d96b9f;
    color: white;
    font-weight: bold;
    font-size: 14px;
    text-decoration: none;
    cursor: pointer;
    text-align: center;
}

.filtre-buton:hover {
    background: #bd5d8c;
}

.temizle-buton {
    background: #ffe5f0;
    color: #a84576;
}

.temizle-buton:hover {
    background: #f7c9dd;
}

@media (max-width: 600px) {
    .filtre-alani {
        margin: 20px 14px;
        padding: 18px;
    }

    .filtre-form {
        flex-direction: column;
        align-items: stretch;
    }

    .filtre-grup {
        width: 100%;
    }
}

.kitty-footer {
    margin-top: 45px;
    padding: 30px 20px;
    text-align: center;
    background: linear-gradient(135deg, #ffe5f0, #fff5fa);
    border-top: 2px solid #f6d7e6;
}

.kitty-footer img {
    width: 130px;
    height: 130px;
    object-fit: contain;
}

.kitty-footer h2 {
    color: #bd5d8c;
    margin: 10px 0;
}

.kitty-footer p {
    color: #86556f;
}
.araba-link,
.araba-link:link,
.araba-link:visited,
.araba-link:hover,
.araba-link:active {
    display: block;
    color: inherit;
    text-decoration: none !important;
    cursor: pointer;
}

.araba-link h2,
.araba-link p {
    text-decoration: none !important;
}

.araba-link:hover {
    transform: translateY(-6px);
}

.araba-link img {
    display: block;
}

.hasar-yazi {
    margin-top: 15px !important;
    padding: 10px;
    border-radius: 10px;
    background: #ffe5f0;
    color: #b53f79 !important;
    text-align: center;
    font-weight: bold;
}

</style>

</head>

<body>

<header>
    <h1>Cute🎀Gallery</h1>
    <p>İçindeki HelloKitty'i burada bul!🐱</p>
    
<?php if (isset($_SESSION["kullanici_id"])): ?>

    <p>
        Merhaba,
        <?= htmlspecialchars($_SESSION["kullanici_adi"]) ?>! 🎀
    </p>

    <a href="araba_ekle.php" style="
        display:inline-block;
        margin:10px;
        padding:12px 22px;
        background:#d96b9f;
        color:white;
        border-radius:10px;
        text-decoration:none;
        font-weight:bold;
    ">
        ♡ Araba Ekle
    </a>

    <a href="cikis.php" style="
        display:inline-block;
        margin:10px;
        padding:12px 22px;
        background:#bd5d8c;
        color:white;
        border-radius:10px;
        text-decoration:none;
        font-weight:bold;
    ">
        Çıkış Yap
    </a>

<?php else: ?>

    <a href="kayit.php" style="
        display:inline-block;
        margin:10px;
        padding:12px 22px;
        background:#d96b9f;
        color:white;
        border-radius:10px;
        text-decoration:none;
        font-weight:bold;
    ">
        ♡ Kayıt Ol
    </a>

    <a href="giris.php" style="
        display:inline-block;
        margin:10px;
        padding:12px 22px;
        background:#bd5d8c;
        color:white;
        border-radius:10px;
        text-decoration:none;
        font-weight:bold;
    ">
        ♡ Giriş Yap
    </a>

<?php endif; ?>
  
</header>

<section class="filtre-alani">
    <h2>♡ Hayalindeki Arabayı Bul ♡</h2>

    <form method="GET" action="index.php" class="filtre-form">

        <div class="filtre-grup">
            <label for="marka">Araba Markası</label>

            <select name="marka" id="marka">
                <option value="">Tüm Markalar</option>

                <?php foreach ($markalar as $marka): ?>
                    <option
                        value="<?= htmlspecialchars($marka) ?>"
                        <?= $seciliMarka === $marka ? "selected" : "" ?>
                    >
                        <?= htmlspecialchars($marka) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filtre-grup">
            <label for="yil">Üretim Yılı</label>

            <input
                type="number"
                name="yil"
                id="yil"
                placeholder="Örn. 2022"
                min="1900"
                max="2100"
                value="<?= htmlspecialchars($seciliYil) ?>"
            >
        </div>

<div class="filtre-grup">
    <label for="siralama">Fiyata Göre Sırala</label>

    <select name="siralama" id="siralama">

        <option value="artan"
            <?= $seciliSiralama === "artan" ? "selected" : "" ?>>
            Ucuzdan Pahalıya
        </option>

        <option value="azalan"
            <?= $seciliSiralama === "azalan" ? "selected" : "" ?>>
            Pahalıdan Ucuza
        </option>

    </select>
</div>

        <button type="submit" class="filtre-buton">
            ♡ Arabaları Filtrele
        </button>

        <a href="index.php" class="temizle-buton">
            Temizle
        </a>

    </form>
</section>

<div class="galeri">

    <?php if (count($arabalar) > 0): ?>

        <?php foreach ($arabalar as $araba): ?>

            <div class="araba">

                <h2>
                    <?= htmlspecialchars($araba["marka"]) ?>
                    <?= htmlspecialchars($araba["model"]) ?>
                </h2>

                <?php if (!empty($araba["resim"])): ?>
                    <img
                        src="resimler/<?= htmlspecialchars($araba["resim"]) ?>"
                        alt="<?= htmlspecialchars($araba["marka"] . " " . $araba["model"]) ?>"
                    >
                <?php endif; ?>

                <p><strong>Yıl:</strong>
                    <?= htmlspecialchars((string)$araba["yil"]) ?>
                </p>

                <p class="fiyat">
                    <?= number_format((float)$araba["fiyat"], 0, ',', '.') ?> TL
                </p>

                <p><strong>Renk:</strong>
                    <?= htmlspecialchars($araba["renk"]) ?>
                </p>

                <p><strong>Kilometre:</strong>
                    <?= number_format((float)$araba["kilometre"], 0, ',', '.') ?> km
                </p>

                <a href="hasar.php?id=<?= (int)$araba["id"] ?>"
                   class="hasar-yazi">
                    ♡ Hasar kaydını görüntüle
                </a>

                <?php if (isset($_SESSION["kullanici_id"])): ?>
                    <form method="POST" onsubmit="return confirm('Bu arabayı satıldı olarak işaretlemek istiyor musun?');">
                        <button
                            type="submit"
                            name="satildi"
                            value="<?= (int)$araba["id"] ?>"
                            style="
                                width:100%;
                                margin-top:15px;
                                padding:12px;
                                border:0;
                                border-radius:10px;
                                background:#d96b9f;
                                color:white;
                                font-weight:bold;
                                cursor:pointer;
                            ">
                            ♡ Satıldı
                        </button>
                    </form>
                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>Henüz araba eklenmemiş.</p>

    <?php endif; ?>

</div>
    

</div>

<div style="
    max-width:1160px;
    margin:30px auto;
    padding:25px;
    background:#ffe5f0;
    border-radius:18px;
    text-align:center;
    color:#a84576;
">
    <h2>♡ Toplam Satış Tutarı ♡</h2>

    <p style="font-size:25px;font-weight:bold;">
        <?= number_format($toplamSatis, 0, ',', '.') ?> TL
    </p>
</div>

<footer class="kitty-footer">
    <img src="resimler/hellokitty.jpg" alt="Hello Kitty">

    <h2>♡ Thanks for visiting! ♡</h2>
    <p>Tatlı arabalar, tatlı bir dünya 🎀</p>
</footer>

</body>
</html>
