<?php
// Form gönderildiğinde
if(isset($_POST['submit'])) {
    $yeni_veri = [
        'timestamp' => date('Y-m-d H:i:s'),
        'ad' => htmlspecialchars($_POST['ad']),
        'soyad' => htmlspecialchars($_POST['soyad']),
        'telefon' => htmlspecialchars($_POST['telefon']),
        'universite' => htmlspecialchars($_POST['universite']),
        'bolum' => htmlspecialchars($_POST['bolum']),
        'sinif' => htmlspecialchars($_POST['sinif'])
    ];

    // Mevcut verileri oku
    $veriler = [];
    if (file_exists('staj-talk-basvurulari.txt')) {
        $json_string = file_get_contents('staj-talk-basvurulari.txt');
        $decoded = json_decode($json_string, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $veriler = $decoded;
        }
    }

    // Yeni veriyi ekle
    $veriler[] = $yeni_veri;

    // Verileri JSON formatında kaydet
    file_put_contents('staj-talk-basvurulari.txt', json_encode($veriler, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    // Başarılı mesajı
    $success = true;
}

// Örnek etkinlik verisi
$etkinlik = [
    'baslik' => 'Staj & Talk: Sadece Kod Yazmak Yetmez (Gözde Turan)',
    'alt_baslik' => 'İTÜ-ATOM & RoofStack & OnlyTalent',
    'mekan' => 'İTÜ | Bilgisayar ve Bilişim Fakültesi',
    'tarih' => '22 Mayıs 2025 18.00',
    'aciklama' => 'STAJ & TALK etkinliğine davetlisiniz.<br><br>"Sadece kod yazmak yetmez!" diyorsanız, bu etkinlik sizin için önemli bir fırsat.<br>Gözde Turan (HR Manager, RoofStacks), iş dünyasında öne çıkan yetenekleri ve fark yaratan becerileri paylaşmak üzere bizlerle olacak.<br><br>Etkinlik sonunda yapılacak kısa bir quiz ile, 3 başarılı katılımcıya RoofStacks\'te staj ödülü verilecektir.<br><br><strong>Tarih:</strong> 22 Mayıs Perşembe<br><strong>Saat:</strong> 17.30<br><strong>Yer:</strong> İTÜ Bilgisayar ve Bilişim Fakültesi, Konferans Salonu<br><br>Etkinlik, Bilgisayar ve Bilişim Fakültesi Dekanı\'nın destekleriyle gerçekleştirilmektedir.<br>Kariyer yolculuğunuzda sizi bir adım öne taşıyacak bu buluşmayı kaçırmayın.',
    'program' => [
        [
            'saat' => '17:30 - 18.00',
            'baslik' => 'Tanışma ve Networking',
        ],
        [
            'saat' => '18:00 - 18:45',
            'baslik' => 'Sadece Kod Yazmak Yetmez: İş Dünyasında Parlayan Yetenekler',
            'konusmaci' => 'Gözde Turan - CHRO at RoofStacks',
            'yer' => 'Ana Salon'
        ],
        [
            'saat' => '19:00 - 20:00',
            'baslik' => 'Staj Ödüllü Quiz',
        ]
    ],
    'bilgiler' => [
        'Etkinlik Tarihi' => '22 Mayıs 2025 18.00',
        'Konum' => 'İTÜ | Bilgisayar ve Bilişim Fakültesi',
        'Ücret' => 'Ücretsiz'
    ],
    'ozellikler' => [
        '3 Kişiye RoofStack ile Staj İmkanı',
        'Dijital Sertifika',
        'Networking imkanı',
        'Kariyer Danışmanlığı'
    ],
    'kosullar' => [
        'Temel Python ve SQL Bilgisi',
        'Laptop veya Tablet'
    ]
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $etkinlik['baslik']; ?> - İTÜ-ATOM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: #faf9fb;
        }
        .main-grid {
            display: grid;
            grid-template-columns: 2.5fr 1fr;
            gap: 40px;
            max-width: 1200px;
            margin: 40px auto 0 auto;
        }
        .event-main {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            padding: 40px 40px 30px 40px;
        }
        .event-title {
            font-size: 2.3rem;
            font-weight: 700;
            color: #2d1863;
            margin-bottom: 8px;
        }
        .event-subtitle {
            color: #6c6a7a;
            font-size: 1.1rem;
            margin-bottom: 24px;
        }
        .event-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }
        .event-tag {
            background: #f4f2fa;
            color: #2d1863;
            border-radius: 8px;
            padding: 8px 18px;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .event-section-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2d1863;
            margin: 32px 0 12px 0;
        }
        .event-desc {
            color: #3d3755;
            font-size: 1.08rem;
            margin-bottom: 18px;
        }
        .event-program {
            margin-top: 18px;
        }
        .program-day {
            font-weight: 700;
            color: #2d1863;
            margin: 18px 0 10px 0;
            font-size: 1.1rem;
        }
        .program-item {
            border-left: 3px solid #6c5ce7;
            margin-bottom: 18px;
            padding-left: 18px;
        }
        .program-time {
            font-weight: 600;
            color: #6c5ce7;
            font-size: 1rem;
        }
        .program-title {
            font-weight: 600;
            color: #2d1863;
            margin: 2px 0 2px 0;
        }
        .program-speaker {
            color: #6c6a7a;
            font-size: 0.98rem;
        }
        .program-location {
            color: #b2a9d6;
            font-size: 0.95rem;
        }
        .side-col {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .side-box {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            padding: 28px 24px;
        }
        .side-box .side-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #2d1863;
            margin-bottom: 12px;
        }
        .side-box ul {
            padding-left: 18px;
            margin: 0;
        }
        .side-box li {
            color: #3d3755;
            margin-bottom: 8px;
            font-size: 1rem;
        }
        .side-info-row {
            margin-bottom: 8px;
        }
        .side-info-label {
            color: #6c6a7a;
            font-weight: 500;
            margin-right: 6px;
        }
        .side-info-value {
            color: #2d1863;
            font-weight: 600;
        }
        .side-btn {
            display: block;
            width: 100%;
            background: #2d1863;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1.15rem;
            font-weight: 600;
            padding: 18px 0;
            margin-bottom: 10px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .side-btn:hover {
            background: #6c5ce7;
        }
        @media (max-width: 900px) {
            .main-grid {
                grid-template-columns: 1fr;
            }
            .event-main {
                padding: 24px 10px 18px 10px;
            }
            .side-col {
                margin-top: 30px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar Başlangıç -->
    <header id="header">
        <div class="container">
            <div class="logo">
                <a href="index.php">İTÜ-ATOM</a>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Ana Sayfa</a></li>
                    <li><a href="index.php#hakkimizda">Etkinlikler</a></li>
                    <li><a href="index.php#hackathonlar">Hakkımızda</a></li>
                    <li><a href="index.php#iletisim">İletişim</a></li>
                </ul>
            </nav>
            <div class="hamburger-menu">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
        </div>
    </header>
    <!-- Navbar Bitiş -->
    <div style="height:80px;"></div>

    <div class="main-grid">
        <div class="event-main">
            <!-- Afiş Bölümü -->
            <div class="event-banner" style="width:100%;display:flex;justify-content:center;align-items:center;margin-bottom:32px;background:none;height:auto;padding:0;">
                <img src="images/staj-talk-poster.jpg" alt="Staj & Talk Afişi" style="max-width:420px;max-height:520px;width:100%;height:auto;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,0.08);object-fit:contain;" />
            </div>
            <div class="event-title"><?php echo $etkinlik['baslik']; ?></div>
            <div class="event-subtitle"><?php echo $etkinlik['alt_baslik']; ?></div>
            <div class="event-tags">
                <div class="event-tag"><i class="fas fa-map-marker-alt"></i> <?php echo $etkinlik['mekan']; ?></div>
                <div class="event-tag"><i class="fas fa-calendar"></i> <?php echo $etkinlik['tarih']; ?></div>
                <div class="event-tag"><i class="fas fa-users"></i> <?php echo $etkinlik['kapasite']; ?></div>
            </div>
            <div class="event-section-title">Etkinlik Hakkında</div>
            <div class="event-desc"><?php echo $etkinlik['aciklama']; ?></div>
            <div class="event-section-title">Program Akışı</div>
            <div class="event-program">
                <div class="program-day">22 Mayıs 2025</div>
                <?php foreach($etkinlik['program'] as $item): ?>
                <div class="program-item">
                    <div class="program-time"><?php echo $item['saat']; ?></div>
                    <div class="program-title"><?php echo $item['baslik']; ?></div>
                    <div class="program-speaker"><?php echo $item['konusmaci']; ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="side-col">
            <button id="openApplicationModal" class="side-btn"><i class="fas fa-user-plus"></i> KAYIT OL</button>
            <div class="side-box">
                <div class="side-title">Etkinlik Bilgileri</div>
                <?php foreach($etkinlik['bilgiler'] as $label => $value): ?>
                <div class="side-info-row"><span class="side-info-label"><?php echo $label; ?>:</span> <span class="side-info-value"><?php echo $value; ?></span></div>
                <?php endforeach; ?>
            </div>
            <div class="side-box">
                <div class="side-title">Etkinlik Özellikleri</div>
                <ul>
                    <?php foreach($etkinlik['ozellikler'] as $ozellik): ?>
                    <li><?php echo $ozellik; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="side-box">
                <div class="side-title">Katılım Koşulları</div>
                <ul>
                    <?php foreach($etkinlik['kosullar'] as $kosul): ?>
                    <li><?php echo $kosul; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <!-- Başvuru Modalı -->
    <div id="applicationModal" class="modal<?php if(isset($success)){echo ' show';} ?>">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <?php if(isset($success)): ?>
            <div class="success-message" style="text-align:center;">
                <i class="fas fa-check-circle" style="font-size:4rem;color:#28a745;margin-bottom:20px;"></i>
                <h2>Başvurunuz başarılı!</h2>
                <p>Teşekkür ederiz. Başvurunuz başarıyla kaydedildi.</p>
            </div>
            <?php else: ?>
            <h2 style="text-align:center;"><i class="fas fa-user-plus"></i> Başvuru Formu</h2>
            <form method="POST" action="" id="applicationForm">
                <div class="form-group">
                    <label for="ad">Adınız</label>
                    <input type="text" id="ad" name="ad" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="soyad">Soyadınız</label>
                    <input type="text" id="soyad" name="soyad" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="telefon">Telefon Numaranız</label>
                    <input type="tel" id="telefon" name="telefon" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="universite">Üniversiteniz</label>
                    <input type="text" id="universite" name="universite" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="bolum">Bölümünüz</label>
                    <input type="text" id="bolum" name="bolum" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="sinif">Sınıfınız</label>
                    <select id="sinif" name="sinif" class="form-control" required>
                        <option value="">Seçiniz</option>
                        <option value="Hazırlık">Hazırlık</option>
                        <option value="1. Sınıf">1. Sınıf</option>
                        <option value="2. Sınıf">2. Sınıf</option>
                        <option value="3. Sınıf">3. Sınıf</option>
                        <option value="4. Sınıf">4. Sınıf</option>
                        <option value="Yeni Mezun">Yeni Mezun</option>
                    </select>
                </div>
                <button type="submit" name="submit" class="submit-btn" style="width:100%; font-size:1.15rem; padding:16px 0; background:#2d1863; color:#fff; border-radius:8px; border:none; font-weight:600; margin-top:10px; display:flex; align-items:center; justify-content:center; gap:10px; transition:background 0.2s;">
                    Başvuru Yap <i class="fas fa-arrow-right"></i>
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var modal = document.getElementById('applicationModal');
        var btn = document.getElementById('openApplicationModal');
        var closeBtn = document.querySelector('.close-modal');
        if(btn) {
            btn.onclick = function() {
                modal.classList.add('show');
                document.body.style.overflow = 'hidden';
            }
        }
        if(closeBtn) {
            closeBtn.onclick = function() {
                modal.classList.remove('show');
                document.body.style.overflow = '';
            }
        }
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.classList.remove('show');
                document.body.style.overflow = '';
            }
        }
        <?php if(isset($success)): ?>
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        <?php endif; ?>
    });
    </script>
</body>
</html> 