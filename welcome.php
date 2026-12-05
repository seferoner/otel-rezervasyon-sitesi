<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Eğer kullanıcı giriş yapmamışsa, login sayfasına yönlendir
    exit;
}
?>

<!-- HTML ve Form Yapısı -->
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hoş Geldiniz</title>
    <link rel="stylesheet" href="styles.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
<div class="menu">
        <div class="menu-item">ÜRÜNLER
            <div class="submenu">
                <a href="anasayfa.php">Bilgisayar</a>
                <a href="telefonlar.html">Telefonlar</a>
                <a href="monitör.html   ">Monitörler</a>
                
            </div>
        </div>
    </div>
      </div>
    <div class="container">
        
        <div class="panel">
            
            <div class="logo">
                <a href="anasayfa.html  ">LOGO</a>
            
                
              
           
                
            </div>
            


            <ul>
                
                <li><p id="message" class="msj"></p> </li>
                <li><p id="timer"></p></li>
             <li><button id="resetButton" class="reset-button">Tıklama Sayısını Sıfırla</button></li>
            


             
            <li>PUAN:<a href="" id="totalScoreAndToplam"></a></li>
             
             <li><a href="oyunlar.html" id="limitedLink" class="button-link" target="_blank"><i class='bx bxs-gift bx-tada' ></i></a></li>
             
             <li><a href="login.php"><i class='bx bxs-user'><?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></i></a></li>
             <li><a href="cart.html">   
                <i class='bx bxs-cart' ></i>
                
            </a></li>
             
            </ul>
         </div>
    <div class="containerr">
        <h2>Hoş Geldiniz, <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?>!</h2>
        <p>Başarıyla giriş yaptınız.</p>
        <a href="anasayfa.php">Anasayfa </a>
        <a href="logout.php">Çıkış Yap</a>
    </div>
    <script>
                window.onload = function() {
            // Sayfa yüklendiğinde toplam puanı göster
            displayTotalScore();

            // localStorage'dan toplam puanı al
            let totalScore = parseInt(localStorage.getItem("totalScore") || 0);

            // Yeni toplam puan hesapla
            let toplamPuan = parseInt(localStorage.getItem('toplam') || 0);
            let totalScore2 = parseInt(localStorage.getItem('totalScore2') || 0);

            // Eğer toplam puan yoksa (ilk kez açıldığında), 0 olarak ayarla
            if (isNaN(toplamPuan)) {
                toplamPuan = 0;
            }

            // Toplam puan sadece ilk sayfa yüklendiğinde hesaplanacak ve kaydedilecek
            if (toplamPuan === 0) {
                // İlk yüklemede toplam puanı localStorage'a kaydet
                localStorage.setItem('toplam', totalScore);
            }

            // İki puanı toplayarak ekranda göster
            let toplam = totalScore + toplamPuan;
            let toplamlar = toplam + totalScore2;
            document.getElementById("totalScoreAndToplam").textContent = toplamlar;

            // Sıfırlama butonuna tıklama olayı
            document.getElementById("resetButton2").addEventListener("click", function() {
                // LocalStorage'daki puanları sıfırla
                localStorage.setItem("totalScore", "0");
                localStorage.setItem("totalScore2", "0");
                localStorage.setItem("toplam", "0");

                // Ekranda toplamları sıfırla
                document.getElementById("totalScoreAndToplam").textContent = "0";
            });
        }

        // displayTotalScore fonksiyonu sadece totalScore'u gösteriyor
        function displayTotalScore() {
            // localStorage'dan totalScore2 değerini al
        }
            </script>
</body>
</html>
