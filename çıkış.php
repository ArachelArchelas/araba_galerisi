
<?php

session_start();

// Oturumdaki tüm bilgileri temizle
$_SESSION = [];

// Oturumu tamamen kapat
session_destroy();

// Kullanıcıyı ana sayfaya yönlendir
header("Location: index.php");
exit;

?>
