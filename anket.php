

<?php
    $bg_color = "#07c123";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"] ?? "", ENT_QUOTES, "UTF-8");
    echo "Sitemiz ile ilgili yapmış olduğunuz yorum:<br> <br><div style='font-weight: bold;'>$name</div> ";
    echo "<div style='color: black; text-align: center; font-weight: bold;'>DEĞERLENDİRMENİZ BAŞARILI.</div>";


}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Arka Plan Rengini Değiştirme</title>
    <style>
        body {
            background-color: <?php echo $bg_color; ?>;
        }

    </style>
</head>
<body>