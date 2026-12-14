-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 23 Eki 2026, 18:24:37
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `araba_galerisi/222603016`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `hasar_kayitlari`
--

CREATE TABLE `hasar_kayitlari` (
  `id` int(11) NOT NULL,
  `araba_id` int(11) NOT NULL,
  `Satıcı İsmi:` varchar(100) NOT NULL,
  `Açıklama:` text DEFAULT NULL,
  `Hasar_Durumu:` text DEFAULT NULL,
  `Boyanan-Değişen_Parcalar:` text DEFAULT NULL,
  `Orjinel` varchar(255) DEFAULT NULL,
  `hasar2` varchar(255) DEFAULT NULL,
  `hasar3` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_turkish_ci;

--
-- Tablo döküm verisi `hasar_kayitlari`
--

INSERT INTO `hasar_kayitlari` (`id`, `araba_id`, `Satıcı İsmi:`, `Açıklama:`, `Hasar_Durumu:`, `Boyanan-Değişen_Parcalar:`, `Orjinel`, `hasar2`, `hasar3`) VALUES
(1, 2, 'Berkin Karımdakarım', 'EVLENDİĞİM İÇİN SATILIK.\r\nYengeniz istemiyor, gidip Egea 1.5 alacağız.\r\n:(', 'Sol arka tampon kısmında göçükler mevcut, araç park halindeyken arkadan çarpmışlar. Yine sol arka kapının orda çizikler var lokal boya yaptırmaya fırsatım olmadı, alacak olan kişiyle anlaşırsak fiyatta düşerim.', 'Değişeni yoktur. Araçta yer yer lokal boya mevcuttur.', 'Ford.jpg', 'hasarlı_ford2.png', 'hasar_ford.png'),
(3, 4, 'Efe Pembe', 'PATRON GOTİK OLMAYA KARAR VERDİĞİ İÇİN ACİL SATILIKTIR.\r\nPatronun şahsi zevklerine uymadığı için satmak durumundayım😢 yoksa beni kovacağını söyledi. Oysa ben cutecore 🎀insanıyım, ne yapacağımı bilmiyorum,😭çok üzgünüm. Aracımı almak ya da psikolog önermek için beni arayabilirsiniz😿', 'Sol farlar geçen gün fabrikamızın binasına çarptığım ✨için ayvayı yemiştir. Belki patronum beni bu yüzden kovmak istiyordur🌸', 'Fren sistemi yenilenmiştir✨. Boya mevcuttur🌷', 'Mitsubishi.jpg', 'hasarlı_kamyon.png', ''),
(5, 5, 'Paddock Kİtty', 'Pilotumuz pistte arabayı toparlanmayacak kadar dağıttığı için satılıktır. Parçalar üç part halinde yerel kargo ile yollanacaktır. Parçaların eksik çıkması ve alev alması halinde sorumluluk kabul etmiyoruz, pilotumuza ulaşabilirsiniz.(fotoğraflar öncesi sonrasıdır)', 'Lego yapmayı seviyorsanız uygun bir tercihtir. Eğer siz toparlayabileceğinizi düşünüyorsanız lütfen bize ulaşın.', 'yok...', 'Formula.jpg', 'f1.png', ''),
(6, 1, 'Elif Kedimleben', 'Kedime mama alacağım için ACİL SATILIKTIR.\r\nKazası falan yoktur sadece garaja girerken duvara sürttürdüğüm için fotoğrafta belli olmayan bir çiziği vardır. Evet fotoğraftaki kedim🐱.', 'yok. Çizik var.', 'Yok. Sadece kedim kustuğu için arka koltukları değiştirdim.', 'Ferrari.jpg', 'ferrari.png', ''),
(7, 6, '甜美的女子', '我想把车卖掉；我打算在土耳其开启新的生活。这辆车没有任何问题，希望能尽快卖出去。我很认可这个网站；希望它的创作者能拿到高分。他们投入了大量心血，确实打造出了一个非常出色的项目。除了他们，恐怕没人能想出这么有趣、这么好玩的内容了。老师，请给他一个好成绩。', '不。', '不。', 'Hongri.jpg', 'içi.jpg', ''),
(8, 3, 'A.Rainbowdash (ünlü yarış pilotu)', 'Emekli olduğum için satıyorum. En iyi kalite yarış aracıdır, zamanında pistlerin tozunu attırmıştır ve daha da attırır.\r\nSık sık motor bakımını yapmayı ve düzenli yağ kontrolünü yapmayı unutmayın.\r\n\r\nNot: kask araca dahil değil, o benim. \r\nNot2: forma da.\r\nNot3: aracı satmaktan vazgeçtim.', 'Yok. Zaten yarış araçlarına hasar sormak garip...', 'bundan emin değilim. Pit alanı sayılır mı?', 'Acura.jpg', 'acura2.jpg', '');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `hasar_kayitlari`
--
ALTER TABLE `hasar_kayitlari`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `hasar_kayitlari`
--
ALTER TABLE `hasar_kayitlari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
.