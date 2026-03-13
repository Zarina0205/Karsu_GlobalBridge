<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Karsu_GlobalBridge | Premium News</title>
    <style>
        body, html { margin: 0; padding: 0; height: 100%; background: #000; overflow: hidden; font-family: 'Montserrat', sans-serif; }
        
        .slide-container { position: relative; width: 100%; height: 100vh; }
        
        .news-slide { 
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background-size: cover; background-position: center;
            opacity: 0; transition: opacity 1.5s ease-in-out;
            display: flex; align-items: center; justify-content: flex-start; padding-left: 10%;
        }
        
        .news-slide.active { opacity: 1; z-index: 2; }
        
        .glass-card { 
            background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(20px);
            padding: 50px; border-radius: 30px; border-left: 6px solid #ffbc02;
            max-width: 500px; color: white;
        }
        
        .btn-elite { 
            display: inline-block; margin-top: 30px; padding: 15px 40px; 
            border: 1px solid #ffbc02; color: #ffbc02; text-decoration: none;
            border-radius: 50px; transition: 0.2s; text-transform: uppercase;
        }
        .btn-elite:hover { background: #ffbc02; color: #000; }
    </style>
</head>
<body>

<div class="slide-container">
    <?php
    // Yangi, barqaror rasm havolalari
    $news = [
        ['id' => 1, 'img' => 'https://images.pexels.com/photos/267885/pexels-photo-267885.jpeg', 'title' => 'GLOBAL FORUM', 'desc' => 'Xalqaro hamkorlik va yangi ufqlarni ochamiz.'],
        ['id' => 2, 'img' => 'https://images.pexels.com/photos/1181671/pexels-photo-1181671.jpeg', 'title' => 'ERASMUS+', 'desc' => 'Yevropa diplomiga ega bo‘lish imkoniyati.'],
        ['id' => 3, 'img' => 'https://images.pexels.com/photos/3184418/pexels-photo-3184418.jpeg', 'title' => 'KARIERA', 'desc' => 'Eng yaxshi talabalar uchun yangi grantlar.']
    ];

    foreach ($news as $i => $n) {
        $active = ($i === 0) ? 'active' : '';
        echo '
        <div class="news-slide '.$active.'" style="background-image: url(\''.$n['img'].'\')">
            <div class="glass-card">
                <h1 style="font-size: 3rem; margin:0;">'.$n['title'].'</h1>
                <p style="font-size: 1.2rem; margin-top: 20px;">'.$n['desc'].'</p>
                <a href="news_detail.php?id='.$n['id'].'" class="btn-elite">Batafsil</a>
            </div>
        </div>';
    }
    ?>
</div>



<script>
    let current = 0;
    const slides = document.querySelectorAll('.news-slide');
    
    setInterval(() => {
        slides[current].classList.remove('active');
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
    }, 5000);
</script>
</body>
</html>