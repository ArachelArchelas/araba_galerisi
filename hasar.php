<?php
$host = "localhost";
$dbname = "araba_galerisi/222603016";
$username = "root";
$password = "";

$arabaId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$arabaId || $arabaId < 1) {
    die("Geçersiz araba numarası.");
}

try {
    $baglanti = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $baglanti->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // Seçilen arabayı bul
    $sorgu = $baglanti->prepare(
        "SELECT id, marka, model, yil
         FROM `cute arabalar`
         WHERE id = :id"
    );

    $sorgu->execute([":id" => $arabaId]);
    $araba = $sorgu->fetch(PDO::FETCH_ASSOC);

    if (!$araba) {
        die("Araba bulunamadı.");
    }

    // Arabaya ait hasar kayıtlarını bul
    $hasarSorgu = $baglanti->prepare(
        "SELECT
            `Satıcı İsmi:` AS satici_ismi,
            `Açıklama:` AS aciklama,
            `Hasar_Durumu:` AS hasar_durumu,
            `Boyanan-Değişen_Parcalar:` AS parcalar_aciklama,
            `Orjinel` AS orjinel,
            `hasar2` AS hasar2,
            `hasar3` AS hasar3
         FROM hasar_kayitlari
         WHERE araba_id = :araba_id"
    );

    $hasarSorgu->execute([
        ":araba_id" => $arabaId
    ]);

    $hasarlar = $hasarSorgu->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die(
        "Veritabanı hatası: " .
        htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8")
    );
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Araba Hasar Kaydı</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            background: #fff0f6;
            color: #66334d;
            font-family: Arial, sans-serif;
        }

        .kutu {
            width: 100%;
            max-width: 1000px;
            margin: auto;
            padding: 25px;
            background: white;
            border: 2px solid #ffc2dc;
            border-radius: 18px;
            box-shadow: 0 5px 18px #e8a9c355;
        }

        h1, h2 {
            color: #d63384;
            text-align: center;
        }

        .bilgi {
            padding: 15px;
            margin: 15px 0;
            background: #fff5fa;
            border-radius: 12px;
            overflow-wrap: anywhere;
            line-height: 1.7;
        }

        .bilgi p {
            margin: 12px 0;
        }

        .hasar-fotograflari {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(min(100%, 260px), 1fr));
            gap: 20px;
            align-items: start;
        }

        .foto-karti {
            min-width: 0;
            padding: 10px;
            background: #fff5fa;
            border: 2px solid #ffc2dc;
            border-radius: 12px;
            overflow-wrap: anywhere;
        }

        .foto-karti img {
            display: block;
            width: 100%;
            height: 320px;
            object-fit: contain;
            background: white;
            border-radius: 8px;
        }

        .foto-adi {
            margin: 8px 0 0;
            text-align: center;
            font-size: 14px;
        }

        .foto-uyari {
            color: #a11b50;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .geri {
            display: block;
            width: fit-content;
            margin: 25px auto 0;
            padding: 12px 20px;
            background: #d63384;
            color: white;
            text-decoration: none;
            border-radius: 20px;
        }

        .geri:hover {
            background: #ad2168;
        }

        @media (max-width: 500px) {
            .kutu {
                padding: 15px;
            }

            .foto-karti img {
                height: 250px;
            }
        }
    </style>
</head>

<body>

<div class="kutu">

    <h1>♡ Araba Hasar Kaydı ♡</h1>

    <div class="bilgi">

        <h2>
            <?= htmlspecialchars(
                $araba["marka"],
                ENT_QUOTES,
                "UTF-8"
            ) ?>

            <?= htmlspecialchars(
                $araba["model"],
                ENT_QUOTES,
                "UTF-8"
            ) ?>
        </h2>

        <p>
            <strong>Model yılı:</strong>
            <?= htmlspecialchars(
                (string)$araba["yil"],
                ENT_QUOTES,
                "UTF-8"
            ) ?>
        </p>

    </div>

    <?php if (empty($hasarlar)): ?>

        <p>Bu araba için henüz hasar kaydı girilmemiş.</p>

    <?php else: ?>

        <?php foreach ($hasarlar as $hasar): ?>

            <div class="bilgi">

                <p>
                    <strong>Satıcı adı:</strong><br>
                    <?= htmlspecialchars(
                        $hasar["satici_ismi"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </p>

                <p>
                    <strong>Açıklama:</strong><br>
                    <?= nl2br(htmlspecialchars(
                        $hasar["aciklama"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    )) ?>
                </p>

                <p>
                    <strong>Hasar durumu:</strong><br>
                    <?= nl2br(htmlspecialchars(
                        $hasar["hasar_durumu"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    )) ?>
                </p>

                <p>
                    <strong>Boyanan/Değişen Parçalar:</strong><br>
                    <?= nl2br(htmlspecialchars(
                        $hasar["parcalar_aciklama"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    )) ?>
                </p>

                <h2>♡ Fotoğraflar ♡</h2>

                <div class="hasar-fotograflari">

                    <?php
                    $resimSutunlari = [
                        "orjinel" => "Orijinal fotoğraf",
                        "hasar2" => "İkinci fotoğraf",
                        "hasar3" => "Üçüncü fotoğraf"
                    ];

                    $fotoVar = false;

                    foreach ($resimSutunlari as $sutun => $baslik):

                        $dosya = basename(
                            trim((string)($hasar[$sutun] ?? ""))
                        );

                        if ($dosya === "") {
                            continue;
                        }

                        $fotoVar = true;

                        $dosyaYolu = __DIR__
                            . DIRECTORY_SEPARATOR
                            . "resimler"
                            . DIRECTORY_SEPARATOR
                            . $dosya;

                        if (!is_file($dosyaYolu)):
                    ?>

                        <div class="foto-karti">
                            <p class="foto-uyari">
                                Fotoğraf dosyası bulunamadı:
                                <?= htmlspecialchars(
                                    $dosya,
                                    ENT_QUOTES,
                                    "UTF-8"
                                ) ?>
                            </p>
                        </div>

                    <?php
                            continue;
                        endif;

                        $fotoUzanti = strtolower(
                            pathinfo($dosya, PATHINFO_EXTENSION)
                        );

                        if (!in_array(
                            $fotoUzanti,
                            ["jpg", "jpeg", "png", "webp", "gif"],
                            true
                        )):
                    ?>

                        <div class="foto-karti">
                            <p class="foto-uyari">
                                Desteklenmeyen fotoğraf biçimi:
                                <?= htmlspecialchars(
                                    $dosya,
                                    ENT_QUOTES,
                                    "UTF-8"
                                ) ?>
                            </p>
                        </div>

                    <?php
                            continue;
                        endif;
                    ?>

                        <div class="foto-karti">

                            <img
                                src="resimler/<?= rawurlencode($dosya) ?>"
                                alt="<?= htmlspecialchars(
                                    $baslik,
                                    ENT_QUOTES,
                                    "UTF-8"
                                ) ?>"
                            >

                        </div>

                    <?php endforeach; ?>

                    <?php if (!$fotoVar): ?>
                        <p>Bu kayıt için fotoğraf eklenmemiş.</p>
                    <?php endif; ?>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <a class="geri" href="index.php">
        ♡ Galeriye Geri Dön ♡
    </a>

</div>

</body>
</html>