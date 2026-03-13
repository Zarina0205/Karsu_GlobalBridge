
<?php
// Ma'lumotlar bazasiga ulanish (config.php faylini alohida qilish tavsiya etiladi)
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'qdu_portal';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Ulanishda xato: " . $conn->connect_error);
}

// Tanlangan tilni aniqlash (Default: qoraqalpoq tili)
$lang = isset($_GET['lang']) ? $_GET['lang'] : 'qr';

// Ma'lumotlarni bazadan olish (Yangiliklar va Grantlar)
$sql = "SELECT * FROM opportunities WHERE lang_code = '$lang' ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QDU - Student Opportunities Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50">

    <header class="bg-blue-900 text-white shadow-xl sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <img src="qdu_logo.png" alt="QDU" class="h-12">
                <span class="text-xl font-bold tracking-tight">QDU GLOBAL</span>
            </div>
            
            <div class="flex items-center space-x-4">
                <form action="" method="GET" id="langForm">
                    <select name="lang" onchange="this.form.submit()" class="bg-blue-800 text-white border-none rounded-lg p-2 text-sm outline-none cursor-pointer hover:bg-blue-700 transition">
                        <option value="qr" <?php if($lang == 'qr') echo 'selected'; ?>>Qaraqalpoqsha</option>
                        <option value="uz" <?php if($lang == 'uz') echo 'selected'; ?>>O'zbekcha</option>
                        <option value="ru" <?php if($lang == 'ru') echo 'selected'; ?>>Русский</option>
                        <option value="en" <?php if($lang == 'en') echo 'selected'; ?>>English</option>
                    </select>
                </form>
            </div>
        </div>
    </header>

    <section class="bg-blue-800 py-16 text-white text-center">
        <h2 class="text-4xl font-extrabold mb-4">
            <?php 
                if($lang == 'qr') echo "Siziń keleshegińiz usı jerden baslanadı";
                elseif($lang == 'uz') echo "Sizning kelajagingiz shu yerdan boshlanadi";
                elseif($lang == 'ru') echo "Ваше будущее начинается здесь";
                else echo "Your future starts here";
            ?>
        </h2>
        <p class="text-blue-100 text-lg">Hackathons | Grants | Exchange Programs | Work & Travel</p>
    </section>

    <main class="container mx-auto px-4 py-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded-full uppercase">
                                    <?php echo $row['category']; ?>
                                </span>
                                <span class="text-slate-400 text-xs"><?php echo date('d.m.Y', strtotime($row['created_at'])); ?></span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-800 mb-3"><?php echo $row['title']; ?></h3>
                            <p class="text-slate-600 text-sm mb-6 leading-relaxed">
                                <?php echo substr($row['description'], 0, 150) . '...'; ?>
                            </p>
                            <button onclick="openApplyModal('<?php echo $row['title']; ?>', '<?php echo $row['id']; ?>')" 
                                    class="w-full bg-blue-600 text-white font-semibold py-3 rounded-xl hover:bg-blue-700 transition flex items-center justify-center space-x-2">
                                <i class="fas fa-paper-plane"></i>
                                <span><?php echo ($lang == 'en') ? 'Apply Now' : (($lang == 'ru') ? 'Подать заявку' : 'Topshirish'); ?></span>
                            </button>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center col-span-full text-slate-500">Hozircha ma'lumotlar mavjud emas.</p>
            <?php endif; ?>

        </div>
    </main>

    <div id="applyModal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden">
            <div class="p-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-slate-800" id="modalTitle">Ariza topshirish</h2>
                    <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 text-2xl">&times;</button>
                </div>

                <form action="submit_application.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="opportunity_id" id="opp_id">
                    
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">F.I.SH. / Full Name</label>
                        <input type="text" name="student_name" required class="w-full border border-slate-200 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Kurs / Course</label>
                            <select name="course" class="w-full border border-slate-200 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 outline-none">
                                <option>1</option><option>2</option><option>3</option><option>4</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">IELTS/Language</label>
                            <input type="text" name="lang_score" placeholder="6.5 / B2" class="w-full border border-slate-200 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Passport & Transkript (PDF)</label>
                        <input type="file" name="documents[]" multiple required class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>

                    <button type="submit" class="w-full bg-green-600 text-white font-bold py-4 rounded-2xl hover:bg-green-700 transition shadow-lg shadow-green-200">
                        Admin panelga yuborish
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openApplyModal(title, id) {
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('opp_id').value = id;
            document.getElementById('applyModal').classList.remove('hidden');
        }
        function closeModal() {
            document.getElementById('applyModal').classList.add('hidden');
        }
    </script>
</body>
</html>