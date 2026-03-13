<?php 
session_start();
$error_message = "";
if(isset($_POST['login'])) {
    if($_POST['username'] == 'Zarina' && $_POST['password'] == '2005') {
        $_SESSION['admin'] = true;
        header("Location: index.php");
        exit();
    } else {
        $error_message = "Login yoki parol xato!";
    }
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Global Bridge | Portal Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Montserrat', sans-serif; }
        
        body {
            height: 100vh;
            background: url('flag.png') no-repeat center center;
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* Orqa fonni bir oz xira qilish uchun qatlam */
        body::after {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.2); /* Rasm juda qorong'u bo'lmasligi uchun */
            z-index: 1;
        }

        .glass-box {
            position: relative;
            z-index: 10;
            width: 450px;
            background: rgba(255, 255, 255, 0.15); /* Shaffof oq fon */
            backdrop-filter: blur(20px); /* Orqa fonni xiralashtirish */
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 30px;
            padding: 50px 40px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .glass-box h1 {
            color: #fff;
            font-size: 2.2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 5px;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
        }

        .glass-box p {
            color: rgba(255,255,255,0.9);
            font-size: 0.9rem;
            margin-bottom: 35px;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #555;
            font-size: 1.1rem;
        }

        .input-group input {
            width: 100%;
            padding: 16px 20px 16px 55px;
            border-radius: 50px; /* Yumaloq shakl rasmda kabi */
            border: none;
            background: rgba(255, 255, 255, 0.9); /* Kirish maydoni oqroq */
            font-size: 1rem;
            outline: none;
            color: #333;
        }

        .btn-kirish {
            width: 100%;
            padding: 16px;
            border-radius: 50px;
            border: none;
            background: linear-gradient(to right, #1e3a8a, #3b82f6); /* Moviy gradyent */
            color: white;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
            box-shadow: 0 5px 15px rgba(30, 58, 138, 0.4);
        }

        .btn-kirish:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 20px rgba(30, 58, 138, 0.6);
        }

        .error {
            color: #ff4d4d;
            margin-top: 15px;
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        .copyright {
            margin-top: 30px;
            font-size: 0.7rem;
            color: rgba(255,255,255,0.6);
        }
    </style>
</head>
<body>

    <div class="glass-box">
        <h1>GLOBAL BRIDGE</h1>
        <p>Admin Portal</p>

        <form method="POST">
            <div class="input-group">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="username" placeholder="Foydalanuvchi nomi" required>
            </div>

            <div class="input-group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder="Parol" required>
            </div>

            <button type="submit" name="login" class="btn-kirish">Kirish</button>

            <?php if($error_message != ""): ?>
                <div class="error"><?php echo $error_message; ?></div>
            <?php endif; ?>
        </form>

        <div class="copyright">
            Global Bridge | © 2026 - Barcha huquqlar himoyalangan
        </div>
    </div>

</body>
</html>