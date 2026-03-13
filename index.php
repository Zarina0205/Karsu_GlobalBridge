<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }
include 'languages.php'; 
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang']; ?>">
<head>
    <meta charset="UTF-8">
    <title>Karsu_GlobalBridge Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { 
            --wb-purple: #00020aff; 
            --light-gray: #161657ff; 
            --dark-gray: #faf8f8ff; 
            --border-color: #0a0000ff; 
            --blue-primary: #1151b8ff;
        }
        body { background: var(--light-gray); margin: 0; font-family: sans-serif; }
        
        /* HEADER */
        .wb-header { background: #70789cff; padding: 10px 20px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; position: fixed; width: 100%; top: 0; left: 0; z-index: 1000; box-shadow: 0 2px 5px rgba(1, 0, 7, 1); }
        .logo { font-weight: 800; font-size: 24px; color: var(--wb-purple); text-decoration: none; margin-right: 20px; }
        .search-bar-container { flex-grow: 1; margin: 0 30px; position: relative; }
        .search-bar { width: 100%; background: var(--light-gray); border-radius: 8px; padding: 10px 20px; border: none; font-size: 1rem; }
        .search-bar:focus { outline: none; box-shadow: 0 0 0 2px;color: #faf8f8ff; }
        .search-icon { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: var(--dark-gray); }

        .nav-icons { display: flex; align-items: center; gap: 20px; margin-left: auto; }
        .nav-icons a { color: var(--dark-gray); text-decoration: none; font-size: 0.9rem; display: flex; flex-direction: column; align-items: center; }
        .nav-icons a i { font-size: 1.2rem; margin-bottom: 3px; }
        .nav-icons a:hover { color: var(--wb-purple); }

        /* Til tanlash */
        .lang-dropdown { position: relative; }
        .lang-button { background: none; border: none; color: var(--dark-gray); cursor: pointer; display: flex; align-items: center; font-size: 0.9rem; }
        .lang-button img { width: 25px; height: 18px; margin-right: 5px; border: 1px solid var(--border-color); border-radius: 2px; }
        .lang-options { display: none; position: absolute; top: 100%; right: 0; background: #0611a57a; border: 1px solid var(--border-color); border-radius: 5px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); z-index: 10; min-width: 120px; }
        .lang-dropdown:hover .lang-options { display: block; }
        .lang-options a { display: flex; align-items: center; padding: 8px 15px; text-decoration: none; color: var(--dark-gray); }
        .lang-options a img { width: 20px; height: 14px; margin-right: 10px; }

        /* Asosiy Kontent */
        .main-content { 
            padding: 110px 20px 40px 20px; 
            background: linear-gradient(rgba(127, 127, 156, 1), rgba(4, 9, 73, 1)); 
            background-size: cover; background-attachment: fixed; min-height: 100vh; 
        }

        .promo-banner {
            background: linear-gradient(135deg, var(--wb-purple) 0%, #0e0c8dff 100%);
            min-height: 250px; border-radius: 20px; display: flex; align-items: center;
            padding: 40px; color: white; margin-bottom: 40px; text-align: left;
        }

        .wb-card {
            background: #ffffffff; border-radius: 12px; overflow: hidden;
            border: 1px solid var(--border-color); transition: 0.3s; height: 100%; text-align: left;
        }
        .wb-card:hover { transform: translateY(-8px); box-shadow: 0 12px 25px rgba(156, 22, 22, 0.1); }
        .card-img-wrapper { position: relative; height: 160px; }
        .card-img-wrapper img { width: 100%; height: 100%; object-fit: cover; }
        .badge-tag {
            position: absolute; top: 10px; left: 10px; background: var(--wb-purple);
            color: white; padding: 3px 10px; border-radius: 15px; font-size: 0.7rem; font-weight: 700;
        }
        .read-more-btn { background: var(--wb-purple); color: white; border: none; padding: 5px 15px; border-radius: 5px; text-decoration: none; font-size: 0.85rem; }
        
        .color-purple { color: var(--wb-purple); }
        .rounded-4 { border-radius: 1rem !important; }

        @media (max-width: 768px) {
            .wb-header { flex-wrap: wrap; }
            .search-bar-container { order: 3; width: 100%; margin: 10px 0; }
            .main-content { padding-top: 180px; }
        }
        
    </style>
</head>
<body>

    <header class="wb-header">
        <a href="index.php" class="logo">Karsu_GlobalBridge</a>
       <div class="search-bar-container">
    <input type="text" id="mainSearch" class="search-bar" placeholder="Programmalardı izlew...">
    <i class="fa-solid fa-search search-icon"></i>
</div>
        <div class="nav-icons">
            <a href="catalog.php"><i class="fa-solid fa-list"></i> Katalog</a>
            <a href="news.php"><i class="fa-solid fa-newspaper"></i> Jańalıqlar</a>
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Shıǵıw</a>
            <div class="lang-dropdown">
                <button class="lang-button">
                    <img src="flags/<?php echo $_SESSION['lang']; ?>.png" alt="Til"> <?php echo strtoupper($_SESSION['lang']); ?> <i class="fa-solid fa-chevron-down ms-1" style="font-size: 0.7rem;"></i>
                </button>
                <div class="lang-options">
                    <a href="?lang=uz"><img src="flags/uz.png"> O'zbek</a>
                    <a href="?lang=qq"><img src="flags/qq.png"> Qaraqalpaq</a>
                    <a href="?lang=en"><img src="flags/en.png"> English</a>
                    <a href="?lang=ru"><img src="flags/ru.png"> Русский</a>
                </div>
            </div>
        </div>
    </header>

    <div class="main-content">
        <div class="container text-center">
            
            <div class="promo-banner shadow-sm">
                <div>
                    <h1 class="display-5 fw-bold">Xalıq aralıq imkaniyatlar - 2026</h1>
                    <p class="lead">Studentler ushın jańa shekler hám global birge islesiwler.</p>
                    <a href="catalog.php" class="btn btn-light btn-lg px-5 fw-bold shadow-sm" style="border-radius: 30px; color: var(--wb-purple);">Katalogga o'tish</a>
                </div>
            </div>

            <h2 class="mb-5 fw-bold">Sońǵı jańalıqlar hám xabarlandırıwlar</h2>
            
            <div class="row g-4 justify-content-center">
                <?php 
                $Jańalıqlar = [
                    ["tag" => "Grant", "sáne" => "09.03.2026", "bas bet" => "Jańa grantlar járiyalandı", "tekst" => "Evropa universitetlerine 2026-jılǵı qabıllaw baslandı.", "link" => "#", "img" => "https://images.unsplash.com/photo-1523050853063-bd8012fec21b?w=400"],
                    ["tag" => "Seminar", "sáne" => "08.03.2026", "bas bet" => "Xalıq aralıq seminar", "tekst" => "Bólimimizde xalıqaralıq almasıw baǵdarlamaları boyınsha seminar.", "link" => "#", "img" => "https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?w=400"],
                    ["tag" => "Mobillik", "sáne" => "07.03.2026", "bas bet" => "Work & Travel", "tekst" => "AQShta jazǵı dem alıstı ótkeriw imkaniyatı!", "link" => "#", "img" => "https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=400"]
                ];
                
                foreach($Jańalıqlar as $y) {
                    echo '
                    <div class="col-xl-4 col-lg-4 col-md-6 text-start">
                        <div class="wb-card">
                            <div class="card-img-wrapper">
                                <img src="'.$y['img'].'" alt="news">
                                <span class="badge-tag">'.$y['tag'].'</span>
                            </div>
                            <div class="card-body p-3">
                                <small class="text-muted">'.$y['sáne'].'</small>
                                <h5 class="fw-bold mt-2">'.$y['bas bet'].'</h5>
                                <p class="text-muted small">'.$y['tekst'].'</p>
                                <a href="news.php" class="nav-link">Jańalıqlar</a>
                            </div>
                            
                        </div>
                    </div>';
                }
                
                ?>
            </div>

            <div class="row mt-5 mb-5 g-3">
                <div class="col-md-3">
                    <div class="p-4 bg-white rounded-4 shadow-sm">
                        <h3 class="fw-bold text-primary">50+</h3>
                        <p class="text-muted mb-0 small">Sherik Universitetler</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-4 bg-white rounded-4 shadow-sm">
                        <h3 class="fw-bold text-success">120+</h3>
                        <p class="text-muted mb-0 small">Jiberilgen Studentler</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-4 bg-white rounded-4 shadow-sm">
                        <h3 class="fw-bold text-warning">15</h3>
                        <p class="text-muted mb-0 small">Faol Grantlar</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-4 bg-white rounded-4 shadow-sm">
                        <h3 class="fw-bold text-danger">500+</h3>
                        <p class="text-muted mb-0 small">IELTS pitkeriwshiler</p>
                    </div>
                </div>
            </div>

        </div> </div> <footer class="bg-white border-top py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5 class="fw-bold color-purple">Karsu_GlobalBridge</h5>
                    <p class="text-muted small">Biz studentlerge dúnya boylap bilim alıw hám tájiriybe almasıw imkaniyatların usınamız..</p>
                </div>
                <div class="col-md-4 text-center">
                    <h6 class="fw-bold mb-3">Tez baylanıslar</h6>
                    <ul class="list-unstyled small">
                        <li><a href="catalog.php" class="text-decoration-none text-muted">Katalog</a></li>
                        <li><a href="news.php" class="text-decoration-none text-muted">Jańalıqlar</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">Biz haqımızda</a></li>
                    </ul>
                </div>
                <div class="col-md-4 text-end">
                    <h6 class="fw-bold mb-3">Baylanıs</h6>
                    <div class="d-flex justify-content-end gap-3 fs-5">
                        <a href="#"><i class="fa-brands fa-telegram text-primary"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram text-danger"></i></a>
                        <a href="#"><i class="fa-brands fa-facebook text-primary"></i></a>
                    </div>
                    <p class="text-muted small mt-2">info@karsu.uz</p>
                </div>
            </div>
            <hr>
            <p class="text-center text-muted small mb-0">© 2026 QMU Xalıq aralıq bólimi. Barlıq huqıqlar qorǵalǵan.</p>
        </div>
    </footer>
    

</body>
</html>