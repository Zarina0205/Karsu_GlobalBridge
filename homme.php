<?php 
include 'config.php';
// Haqiqiy tizimda bu yerda session_start() va login tekshiruvi bo'ladi
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Talaba Kabineti - QDU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-center">
                    <img src="https://via.placeholder.com/100" class="rounded-circle mb-3" alt="User">
                    <h5>Talaba Ismi</h5>
                    <p class="text-muted small">Qoraqalpoq Davlat Universiteti</p>
                </div>
                <hr>
                <ul class="nav flex-column p-0">
                    <li class="nav-item mb-2">
                        <a href="home.php" class="nav-link active bg-primary text-white rounded">
                            <i class="bi bi-house-door me-2"></i> Mening arizalarim
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="apply.php" class="nav-link text-dark">
                            <i class="bi bi-plus-circle me-2"></i> Yangi ariza
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card border-0 shadow-sm p-4">
                <h4 class="mb-4">Mening ariza holatlarim</h4>
                
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Dastur nomi</th>
                            <th>Topshirilgan sana</th>
                            <th>Holati (Status)</th>
                            <th>Xabar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Erasmus+ (Polsha)</strong></td>
                            <td>20.05.2024</td>
                            <td><span class="badge bg-info text-dark">Ko‘rib chiqilmoqda</span></td>
                            <td>Hujjatlaringiz qabul qilindi, suhbatni kuting.</td>
                        </tr>
                        <tr>
                            <td><strong>Orhun (Turkiya)</strong></td>
                            <td>10.04.2024</td>
                            <td><span class="badge bg-success">Tasdiqlandi</span></td>
                            <td>Tabriklaymiz! Siz muvaffaqiyatli o'tdingiz.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>