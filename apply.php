<?php include 'languages.php'; ?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Application Form | QDU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --primary: #00264d; --accent: #d4af37; }
        body { background: #00264d; font-family: 'Inter', sans-serif; display: flex; align-items: center; min-height: 100vh; }
        .form-container { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(252, 248, 248, 0.98); }
        .form-left { background: var(--accent); color: var(--primary); padding: 50px; }
        .form-right { padding: 50px; }
        .form-control { border-radius: 10px; padding: 12px; border: 1px solid #eee; }
        .form-control:focus { box-shadow: none; border-color: var(--accent); }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9 form-container animate__animated animate__zoomIn">
            <div class="row">
                <div class="col-md-5 d-none d-md-block form-left">
                    <h2 class="fw-bold">Xalqaro Imkoniyatlar eshigi</h2>
                    <p class="mt-4 opacity-75 small">Hujjatlaringizni onlayn yuklang va dunyoning nufuzli universitetlarida o'qish imkoniyatiga ega bo'ling.</p>
                    <div class="mt-5">
                        <div class="d-flex mb-3"><i class="fa-solid fa-check me-3"></i> <span>Tezkor ro'yxatdan o'tish</span></div>
                        <div class="d-flex mb-3"><i class="fa-solid fa-check me-3"></i> <span>Shaffof saralash</span></div>
                    </div>
                </div>
                <div class="col-md-7 form-right">
                    <h4 class="fw-bold mb-4">Onlayn Ariza</h4>
                    <form action="save.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label small text-muted">To'liq ismingiz</label>
                            <input type="text" name="name" class="form-control" placeholder="Masalan: Azizov Aziz" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Tanlangan Dastur</label>
                            <select class="form-select form-control" name="program">
                                <option>Erasmus+</option>
                                <option>Orhun Dasturi</option>
                                <option>Qo'shma Diplom (Joint Degree)</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small text-muted">Pasport nusxasi (PDF)</label>
                            <input type="file" name="passport" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill" style="background:var(--primary)">Arizani yuborish</button>
                        <a href="index.php" class="btn btn-link w-100 mt-2 text-muted text-decoration-none">Orqaga qaytish</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>