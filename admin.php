
<?php 
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'db.php'; 

// Yangilikni bazaga saqlash logikasi
if(isset($_POST['submit'])) {
    $sql = "INSERT INTO news (title_uz, title_qq, title_en, title_ru, content_uz, content_qq, content_en, content_ru, image_url, category) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        $_POST['title_uz'], $_POST['title_qq'], $_POST['title_en'], $_POST['title_ru'],
        $_POST['content_uz'], $_POST['content_qq'], $_POST['content_en'], $_POST['content_ru'],
        $_POST['image_url'], $_POST['category']
    ]);
    echo "<div class='alert alert-success'>Yangilik muvaffaqiyatli saqlandi!</div>";
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <title>Admin Panel | Yangilik qo'shish</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #0e0e0e; color: #d4c5a9; font-family: 'Lora', serif; }
        .admin-box { background: #1a1a1a; padding: 30px; border: 1px solid #c5a059; border-radius: 15px; }
    </style>
</head>
<body class="container py-5">
    <div class="admin-box">
        <h2 class="text-warning mb-4">Yangi xabar qo'shish</h2>
        <form method="POST">
            <div class="row mb-3">
                <div class="col-md-6"><input type="text" name="title_uz" class="form-control" placeholder="Sarlavha (UZ)" required></div>
                <div class="col-md-6"><input type="text" name="title_qq" class="form-control" placeholder="Sarlavha (QQ)" required></div>
                <div class="col-md-6 mt-2"><input type="text" name="title_en" class="form-control" placeholder="Sarlavha (EN)" required></div>
                <div class="col-md-6 mt-2"><input type="text" name="title_ru" class="form-control" placeholder="Sarlavha (RU)" required></div>
            </div>
            <textarea name="content_uz" class="form-control mb-3" placeholder="Matn (UZ)" rows="3"></textarea>
            <textarea name="content_qq" class="form-control mb-3" placeholder="Matn (QQ)" rows="3"></textarea>
            
            <input type="text" name="image_url" class="form-control mb-3" placeholder="Rasm havolasi (https://...)" required>
            
            <select name="category" class="form-select mb-4">
                <option value="Work & Travel">Work & Travel</option>
                <option value="Erasmus+">Erasmus+</option>
                <option value="Grantlar">Grantlar</option>
            </select>
            
            <button type="submit" name="submit" class="btn btn-warning w-100 fw-bold">SAQLASH</button>
        </form>
    </div>
</body>
</html>