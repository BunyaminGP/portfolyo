<?php
$profile = [
    'name' => 'Bünyamin Güneypınar',
    'role' => 'Bilgisayar Mühendisliği Öğrencisi',
    'location' => 'Karabük Üniversitesi',
    'email' => 'bunyaminguneypinar@gmail.com',
    'summary' => 'Karabük Üniversitesi Bilgisayar Mühendisliği 2. sınıf öğrencisiyim. Mobil uygulamalar geliştiriyorum; aktif olarak Python ve yapay zeka alanlarında kendimi geliştiriyorum.',
    'linkedin' => 'https://www.linkedin.com/in/bunyamingp/',
    'github' => 'https://github.com/BunyaminGP',
];

$stats = [
    ['value' => '2.', 'label' => 'Sınıf öğrencisi'],
    ['value' => '3', 'label' => 'Mobil uygulama çalışması'],
    ['value' => '2028', 'label' => 'Beklenen mezuniyet'],
];

$skills = [
    'Web Geliştirme' => ['HTML', 'CSS', 'PHP', 'JavaScript', 'MySQL'],
    'Programlama' => ['C', 'Java', 'Python', 'Algoritma', 'Veri yapıları'],
    'Mobil ve İlgi Alanları' => ['React Native', 'Expo', 'Flutter', 'Dart', 'Vibe coding', 'Yapay zeka'],
    'Dil' => ['İngilizce B2', 'İspanyolca A1'],
];

$projects = [
    [
        'title' => 'İslami Rota',
        'category' => 'Mobil Uygulama',
        'description' => 'Namaz vakitleri, kıble bulma, dualar ve ayetler gibi dini bilgilere kolay erişim sağlayan mobil uygulama.',
        'status' => 'Yayında',
        'role' => 'Uygulamayı geliştiren kişi',
        'tags' => ['React Native', 'Expo', 'iOS', 'Android'],
        'links' => [
            ['label' => 'App Store', 'url' => 'https://apps.apple.com/tr/app/i-slami-rota-namaz-vakti/id6762514269?l=tr'],
            ['label' => 'Google Play', 'url' => 'https://play.google.com/store/apps/details?id=com.xbunyaminn.Islamiktakvim'],
        ],
    ],
    [
        'title' => 'Hydroponik Tarım',
        'category' => 'Mobil Uygulama',
        'description' => 'Topraksız tarım sistemiyle marul yetiştiriciliğini takip etmeye yönelik mobil uygulama. Sensör ve motor sistemi mobil uygulamaya entegre edildi.',
        'status' => 'Geliştiriliyor',
        'role' => 'Motor sisteminin entegrasyonu ve mobil uygulama tasarımı',
        'tags' => ['Flutter', 'Mobil Tasarım', 'Sensör Entegrasyonu'],
        'links' => [],
    ],
    [
        'title' => 'Mola Takip',
        'category' => 'Mobil Uygulama',
        'description' => 'Mağaza müdürlerinin çalışan molalarını takip edebilmesi için geliştirilen mobil uygulama.',
        'status' => 'Kapalı testte, yayınlanma sürecinde',
        'role' => 'Uygulamayı geliştiren kişi',
        'tags' => ['Flutter', 'Dart', 'Operasyon Takibi'],
        'links' => [],
    ],
];

$timeline = [
    ['year' => '2028', 'text' => 'Karabük Üniversitesi Bilgisayar Mühendisliği beklenen mezuniyet yılı.'],
    ['year' => '2026', 'text' => '2. sınıf öğrencisi olarak Python, yapay zeka ve mobil uygulama alanlarında aktif gelişim.'],
    ['year' => '2025', 'text' => 'C, Java, Python, HTML, CSS, PHP, JavaScript ve MySQL ile temel yazılım çalışmaları.'],
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
