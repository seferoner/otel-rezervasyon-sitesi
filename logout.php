<?php
session_start();
session_unset();
session_destroy();
header("Location: anasayfa.php"); // Çıkış yaptıktan sonra giriş sayfasına yönlendir
exit;
