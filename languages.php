<?php
session_start();
if(!isset($_SESSION['lang'])) $_SESSION['lang'] = 'uz';

$languages = [
    'uz' => [
        'title' => 'QDU Xalqaro Portali',
        'menu_all' => 'Barcha dasturlar',
        'menu_grants' => 'Grantlar',
        'menu_wt' => 'Work & Travel',
        'menu_projects' => 'Loyihalar',
        'apply_btn' => 'Ariza topshirish',
        'more_info' => 'Batafsil ma’lumot',
        'wt_desc' => 'AQSH va Yevropada yozgi ta’til davomida ishlash va sayohat.',
        'erasmus_desc' => 'Yevropa Ittifoqi universitetlarida 100% grant asosida o‘qish.',
    ],
    'qq' => [
        'title' => 'QMU Xalıqaralıq Portalı',
        'menu_all' => 'Barshа dástúrler',
        'menu_grants' => 'Grantlar',
        'menu_wt' => 'Work & Travel',
        'menu_projects' => 'Joybarlar',
        'apply_btn' => 'Arza tapsırıw',
        'more_info' => 'Tolıq maǵlıwmat',
        'wt_desc' => 'AQSH hám Evropada jazǵı dem alıs dawamında islew hám sayaxat.',
        'erasmus_desc' => 'Evropa Awqamı universitetlerinde 100% grant tiykarında oqıw.',
    ],
    'en' => [
        'title' => 'KSU International Portal',
        'menu_all' => 'All Programs',
        'menu_grants' => 'Grants',
        'menu_wt' => 'Work & Travel',
        'menu_projects' => 'Projects',
        'apply_btn' => 'Apply Now',
        'more_info' => 'More Info',
        'wt_desc' => 'Work and travel in the USA and Europe during summer holidays.',
        'erasmus_desc' => 'Study in EU universities with 100% scholarship.',
    ],
    'ru' => [
        'title' => 'Международный Портал КГУ',
        'menu_all' => 'Все программы',
        'menu_grants' => 'Гранты',
        'menu_wt' => 'Work & Travel',
        'menu_projects' => 'Проекты',
        'apply_btn' => 'Подать заявку',
        'more_info' => 'Подробнее',
        'wt_desc' => 'Работа и путешествия в США и Европе во время летних каникул.',
        'erasmus_desc' => 'Обучение в вузах ЕС на основе 100% гранта.',
    ]
];

$lang = $languages[$_SESSION['lang']];

if(isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    header("Location: index.php");
    exit();
}
?>