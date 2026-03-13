
<?php
$host = 'localhost';
$db_name = 'qdu_portal';
$username = 'root';
$password = ''; // Agar XAMPP bo'lsa bo'sh tursin, agar MAMP bo'lsa 'root' yozing.

try {
    $db = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Xatolikni ekran o'rtasida chiroyli ko'rsatish
    die("<div style='text-align:center; padding:50px; font-family:sans-serif;'>
            <h3>⚠️ Bazaga ulanishda xatolik!</h3>
            <p>Iltimos, XAMPP/MAMP ni tekshiring va db.php dagi parol qismini qayta ko'rib chiqing.</p>
         </div>");
}
?>