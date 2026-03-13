<?php
session_start();
$programmalar = include 'data_catalog.php';
$id = $_GET['id'] ?? null;

if (!$id || !isset($programmalar[$id])) {
    die("Dastur topilmadi!");
}
$prog = $programmalar[$id];
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $prog['nomi']; ?> | Luxury Portal</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@700&family=Montserrat:wght@300;500;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --sky: #00d2ff; --gold: #ffb400; --deep: #050505; }
        body { background: var(--deep); color: #fff; font-family: 'Montserrat', sans-serif; overflow-x: hidden; }

        .bg-glow { position: fixed; width: 600px; height: 600px; background: radial-gradient(circle, rgba(0, 210, 255, 0.1) 0%, transparent 70%); top: -200px; right: -200px; z-index: -1; filter: blur(80px); }

        .glass-header { height: 100vh; display: flex; align-items: center; justify-content: center; position: relative; background: url('<?php echo $prog['img']; ?>') no-repeat center center; background-size: cover; background-attachment: fixed; }
        .header-overlay { position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(5,5,5,0.4), var(--deep)); }

        .main-hero-text { position: relative; z-index: 10; text-align: center; }
        .main-hero-text h1 { font-family: 'Syncopate', sans-serif; font-size: clamp(3rem, 10vw, 6rem); margin: 0; letter-spacing: -5px; line-height: 0.8; background: linear-gradient(to bottom, #fff 50%, var(--gold) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        .content-section { padding: 100px 0; margin-top: -100px; position: relative; z-index: 20; }
        .bento-box { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 40px; padding: 40px; height: 100%; transition: 0.5s; }
        .bento-box:hover { border-color: var(--sky); background: rgba(255, 255, 255, 0.05); transform: translateY(-10px); }

        .luxury-form-wrap { background: linear-gradient(145deg, #111, #000); border-radius: 50px; padding: 60px; border: 1px solid var(--gold); position: relative; overflow: hidden; }
        
        .form-input-elite { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 20px; padding: 20px 25px; color: white; width: 100%; margin-bottom: 20px; transition: 0.3s; }
        .form-input-elite:focus { outline: none; border-color: var(--sky); box-shadow: 0 0 20px rgba(0, 210, 255, 0.2); }

        /* Tugma animatsiyasi */
        .btn-shimmer { background: linear-gradient(90deg, var(--gold), #ffeb3b, var(--gold)); background-size: 200% auto; color: #000; font-weight: 900; padding: 22px; border-radius: 20px; width: 100%; border: none; letter-spacing: 2px; transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); cursor: pointer; }
        .btn-shimmer:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(255, 180, 0, 0.4); background-position: right center; }
        .btn-shimmer:active { transform: scale(0.95); background: #fff; color: #000; box-shadow: 0 0 40px #fff; }

        .back-nav { position: fixed; top: 40px; left: 40px; z-index: 100; font-family: 'Syncopate', sans-serif; color: var(--sky); text-decoration: none; font-size: 0.7rem; letter-spacing: 5px; border: 1px solid var(--sky); padding: 10px 20px; border-radius: 50px; background: rgba(0,0,0,0.5); backdrop-filter: blur(10px); }
    </style>
</head>
<body>

<div class="bg-glow"></div>
<a href="catalog.php" class="back-nav">ESC // EXIT</a>

<div class="glass-header">
    <div class="header-overlay"></div>
    <div class="main-hero-text">
        <span class="text-uppercase" style="letter-spacing: 15px; font-size: 0.8rem; color: var(--sky);">Premium Access</span>
        <h1><?php echo $prog['nomi']; ?></h1>
    </div>
</div>

<div class="container content-section">
    <div class="row g-4">
        <div class="col-lg-8 animate-box">
            <div class="bento-box">
                <h2 class="fw-black mb-4" style="font-size: 3rem;">OVERVIEW</h2>
                <p class="lead" style="color: var(--sky);"><?php echo $prog['desc']; ?></p>
                <div class="mt-4 opacity-70"><?php echo $prog['full']; ?></div>
            </div>
        </div>
        <div class="col-lg-4 animate-box">
            <div class="bento-box text-center d-flex flex-column justify-content-center">
                <i class="fa-solid fa-earth-asia mb-3 fs-1 text-warning"></i>
                <h3 class="fw-bold"><?php echo $prog['davlat']; ?></h3>
                <hr class="my-4 opacity-10">
                <i class="fa-solid fa-clock mb-3 fs-1 text-info"></i>
                <h3 class="fw-bold"><?php echo $prog['muddat']; ?></h3>
            </div>
        </div>
        <div class="col-lg-12 mt-5 animate-box">
            <div class="luxury-form-wrap">
                <div class="row align-items-center">
                    <div class="col-md-5">
                        <h2 class="display-4 fw-black">APPLY <br><span style="color: var(--gold);">NOW</span></h2>
                    </div>
                    <div class="col-md-7">
                        <form action="send_apply.php" method="POST">
                            <input type="hidden" name="program_name" value="<?php echo $prog['nomi']; ?>">
                            <input type="text" name="user_name" class="form-input-elite" placeholder="NAME" required>
                            <input type="tel" name="user_phone" class="form-input-elite" placeholder="PHONE" required>
                            <button type="submit" class="btn-shimmer">CONFIRM REGISTRATION</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
    gsap.from(".main-hero-text h1", { duration: 1.5, y: 100, opacity: 0, ease: "power4.out" });
    gsap.from(".animate-box", { duration: 1, y: 50, opacity: 0, stagger: 0.2 });

    const btn = document.querySelector('.btn-shimmer');
    btn.addEventListener('click', () => {
        btn.innerHTML = 'PROCESSING...';
    });
</script>

</body>
</html>