include 'db.php'; 
<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'qdu_international';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Xatolik: " . $conn->connect_error);
}
?>