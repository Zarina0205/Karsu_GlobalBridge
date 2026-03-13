<?php
session_start();
session_unset();  // Sessiya o'zgaruvchilarini tozalash
session_destroy(); // Sessiyani yo'q qilish
header("Location: login.php"); // Login sahifasiga qaytarish
exit();
?>