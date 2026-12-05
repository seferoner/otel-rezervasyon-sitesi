<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Kullanıcıdan gelen verileri al
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Veritabanında kullanıcıyı kontrol et
    $sql = "SELECT * FROM users WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Kullanıcı var mı ve şifre doğru mu?
    if ($user && password_verify($password, $user['password'])) {
        // Başarılı giriş, oturum başlat
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: anasayfa.html"); // Giriş başarılıysa hoş geldiniz sayfasına yönlendir
        exit;
    } else {
        echo "Geçersiz kullanıcı adı veya şifre.";
    }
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
        <h2>Giriş Yap</h2>
        
        <!-- Başarıyla kayıt olduktan sonra gösterilecek mesaj -->
        <?php if (isset($_GET['success'])): ?>
            <p style="color: green;">Kayıt başarılı! Şimdi giriş yapabilirsiniz.</p>
        <?php endif; ?>

        <form method="POST">
            <input type="text" id="username" name="username" placeholder="Kullanıcı Adı" required>
            <input type="password" id="password" name="password" placeholder="Şifre" required>
            <button type="submit">Giriş Yap</button>
        </form>
        
        <p>Hesabınız yok mu? <a href="register.php">Kayıt Ol</a></p>
    </div>
            


</body>
</html>
