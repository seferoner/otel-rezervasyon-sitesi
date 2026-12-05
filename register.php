<?php
session_start(); // Oturumu başlatıyoruz
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Kullanıcıdan gelen verileri al
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Şifreyi hash'leyerek güvenli hale getir
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Kullanıcıyı veritabanına ekle
    $sql = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['username' => $username, 'email' => $email, 'password' => $hashed_password]);

    // Kayıt başarılı olduktan sonra, giriş sayfasına yönlendir
    header("Location: login.php?success=1"); // Giriş sayfasına yönlendiriyoruz
    exit;
}
?>

<!-- HTML ve Form Yapısı -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" 
    integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title> İNTERMAR HOTELS</title>
    <link rel="stylesheet" href="ANASAYFA.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
</head>
<body>
    
   
    <div class="container">
         <div class="navbar">
            <div class="logo">
                <a href="ANASAYFA.html"><img src="otel.png" alt=""></a>
              </div>
              <ul>
                <li><i class='bx bxs-log-in' ></i><a href="login.php">Giriş Yap</a></li>
                 <li><a href="" class="active">ANA SAYFA</a></li>
                 <li><a href="hakkımızda.html">HAKKIMIZDA</a></li>
                 
                 <li><a href="ODA.html">ODALAR</a></li>
                 <li><a href="İLETİŞİM.HTML">İLETİŞİM</a></li>
                 
             </ul>
         </div>
         
         <div class="center">
            <h1> İNTERMAR HOTEL</h1>
            <h2>REZERVASYON</h2>
            
            <div class="buttons">
                <button><a href="ODA.html">Daha Fazla...</a></button>
                <button><a href="İLETİŞİM.HTML">Takip...</a></button>

            </div>
         </div>

         

           <div class="reklam">
            <div class="sosyal">
                
                <a href="https://www.dogus.edu.tr/"><i class='bx bxl-instagram-alt bx-tada' ></i></a>
                <a href="https://www.dogus.edu.tr/"><i class='bx bxs-info-circle bx-tada' ></i></a>
                <a href="İLETİŞİM.HTML" ><i class='bx bxs-phone bx-tada' ></i></a>
                <p>0895 569 12 65</p>
            </div>
           </div>

           
    </div>
    <a href="degerlendirme.html"><button class="hareketli-buton">DEĞERLENDİRME</button></a>
    

   
        
 
</body>
</html>

    <div class="containerr">
        <h2>Kayıt Ol</h2>
        <form method="POST">
            <input type="text" id="username" name="username" placeholder="Kullanıcı Adı" required>
            <input type="email" id="email" name="email" placeholder="E-posta" required>
            <input type="password" id="password" name="password" placeholder="Şifre" required>
            <button type="submit">Kayıt Ol</button>
        </form>
        <p>Zaten hesabınız var mı? <a href="login.php">Giriş Yap</a></p>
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
