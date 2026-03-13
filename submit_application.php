<?php
include 'config.php'; // MAMP bazasiga ulanish

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Formadan kelgan ma'lumotlarni olish
    $student_name = mysqli_real_escape_with_string($conn, $_POST['student_name']);
    $student_email = mysqli_real_escape_with_string($conn, $_POST['student_email']);
    $lang_score = mysqli_real_escape_with_string($conn, $_POST['lang_score']);
    $opp_id = $_POST['opportunity_id']; // Qaysi grantga topshirayotgani

    // Faylni yuklash jarayoni
    $target_dir = "uploads/";
    $file_name = time() . "_" . basename($_FILES["document"]["name"]); // Fayl nomi bir xil bo'lib qolmasligi uchun vaqt qo'shamiz
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["document"]["tmp_name"], $target_file)) {
        // Fayl muvaffaqiyatli yuklansa, bazaga yozamiz
        $sql = "INSERT INTO applications (opportunity_id, student_name, student_email, language_score, file_path, status) 
                VALUES ('$opp_id', '$student_name', '$student_email', '$lang_score', '$target_file', 'Yangi')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Arizangiz muvaffaqiyatli yuborildi!'); window.location.href='index.html';</script>";
        } else {
            echo "Xato: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Kechirasiz, faylni yuklashda xatolik yuz berdi.";
    }
}
$conn->close();
?>