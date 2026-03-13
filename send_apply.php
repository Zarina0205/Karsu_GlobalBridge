<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Ma'lumotlarni xavfsiz qabul qilib olamiz
    $name = htmlspecialchars($_POST['user_name']);
    $phone = htmlspecialchars($_POST['user_phone']);
    $program = htmlspecialchars($_POST['program_name']);

    // 2. Sizning Telegram Bot sozlamalaringiz
    $apiToken = "8728602390:AAGFEROAary011jTgz4duykqonNYv-UMJDU"; // BotFather'dan olingan
    $chatId = "5185812612";      // @userinfobot'dan olingan

    // 3. Telegramga yuboriladigan xabar matni
    $message = "🌐 *KARSU_GLOBALBRIDGE // JAŃA ARZA*\n\n" .
               "🎓 *Programma:* " . $program . "\n" .
               "👤 *Student:* " . $name . "\n" .
               "📞 *Telefon:* " . $phone . "\n" .
               "📅 *Waqıt:* " . date("d.m.Y H:i");

    // 4. Telegram API orqali yuborish
    $url = "https://api.telegram.org/bot$apiToken/sendMessage?chat_id=$chatId&text=" . urlencode($message) . "&parse_mode=Markdown";
    
    // So'rov yuborish
    $response = file_get_contents($url);

    // 5. Foydalanuvchiga chiroyli javob sahifasi
    if ($response) {
        echo '
        <!DOCTYPE html>
        <html lang="uz">
        <head>
            <title>Arza qabıllandı | Karsu_GlobalBridge</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body { background: #050505; color: #fff; display: flex; align-items: center; justify-content: center; height: 100vh; font-family: sans-serif; }
                .success-card { text-align: center; padding: 50px; border: 1px solid #ffbc02; border-radius: 30px; background: rgba(255,255,255,0.05); }
                .text-gold { color: #ffbc02; }
            </style>
        </head>
        <body>
            <div class="success-card">
                <i class="fa-solid fa-circle-check fa-4x text-gold mb-4"></i>
                <h1>Rahmat, <span class="text-gold">'.$name.'</span>!</h1>
                <p><b>'.$program.'</b> dasturi uchun arizangiz muvaffaqiyatli qabul qilindi.</p>
                <p>Tez orada <b>'.$phone.'</b> raqamingiz orqali operatorlarimiz aloqaga chiqishadi.</p>
                <br>
                <a href="catalog.php" class="btn btn-outline-warning rounded-pill px-4">Katalogga qaytish</a>
            </div>
        </body>
        </html>';
    } else {
        echo "Xatolik yuz berdi. Iltimos, keyinroq urinib ko'ring.";
    }
} else {
    header("Location: catalog.php");
    exit();
}
?>