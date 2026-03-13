<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }
include 'languages.php'; 
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang']; ?>">
<head>
    <meta charset="UTF-8">
    <title>Katalog | Karsu_GlobalBridge</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Montserrat:wght@300;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --gold: #ffbc02; --dark: #0a0a0a; }
        body { background: #0f172a; color: #fff; font-family: 'Montserrat', sans-serif; padding: 50px 0; }
        
        .section-title { color: var(--gold); font-family: 'Cinzel', serif; letter-spacing: 3px; }
        
        /* Bento Grid Card */
        .bento-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 188, 2, 0.2);
            border-radius: 30px;
            padding: 40px;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-align: center;
        }
        .bento-card:hover {
            border-color: var(--gold);
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        .icon-wrap { width: 80px; height: 80px; margin: 0 auto 20px; background: rgba(255,188,2,0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        
        .btn-modern {
            background: var(--gold); color: #000; font-weight: 700; padding: 12px 30px;
            border-radius: 50px; text-decoration: none; display: inline-block; transition: 0.3s;
        }
        .btn-modern:hover { transform: scale(1.05); background: #fff; }
    </style>
</head>
<body>

<div class="container">
    <div class="row align-items-center mb-5">
        <div class="col-md-4"><a href="index.php" class="text-white"><i class="fa fa-arrow-left"></i> Bosh sahifa</a></div>
        <div class="col-md-4 text-center"><h2 class="section-title">KATALOG</h2></div>
        <div class="col-md-4 text-end"><a href="logout.php" class="btn btn-outline-danger">Chiqish</a></div>
    </div>

    <div class="row g-4">
        <?php
        $dasturlar = [
            ['id' => 'work-travel', 'nomi' => 'Work & Travel', 'ikonka' => 'fa-plane-up'],
            ['id' => 'grants', 'nomi' => 'Grantlar', 'ikonka' => 'fa-graduation-cap'],
            ['id' => 'erasmus', 'nomi' => 'Erasmus+', 'ikonka' => 'fa-earth-europe'],
            ['id' => 'double-degree', 'nomi' => 'Qospa Diplom', 'ikonka' => 'fa-file-contract'],
            ['id' => 'language-courses', 'nomi' => 'Til kursları', 'ikonka' => 'fa-language'],
            ['id' => 'research', 'nomi' => 'Ilimiy izertlew', 'ikonka' => 'fa-microscope']
        ];

        foreach ($dasturlar as $d) {
            echo '
            <div class="col-md-4 col-lg-4">
                <div class="bento-card">
                    <div class="icon-wrap"><i class="fa-solid '.$d['ikonka'].' fa-2x" style="color: var(--gold);"></i></div>
                    <h3 class="mt-3">'.$d['nomi'].'</h3>
                    <a href="program_detail.php?id='.$d['id'].'" class="btn-modern mt-3">Batafsil</a>
                </div>
            </div>';
        }
        ?>
    </div>
</div>

</body>
</html>