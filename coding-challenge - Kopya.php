<?php
// Form gönderildiğinde
if(isset($_POST['submit'])) {
    // Dosya yükleme işlemleri
    $cv_dosya = '';
    $transkript_dosya = '';
    
    // CV yükleme
    if(isset($_FILES['cv']) && $_FILES['cv']['error'] == 0) {
        $izinli_uzantilar = ['pdf', 'doc', 'docx'];
        $cv_uzanti = strtolower(pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION));
        
        if(in_array($cv_uzanti, $izinli_uzantilar) && $_FILES['cv']['size'] <= 5 * 1024 * 1024) {
            $cv_dosya = 'uploads/cv_' . time() . '_' . rand(1000, 9999) . '.' . $cv_uzanti;
            if(!file_exists('uploads')) {
                mkdir('uploads', 0777, true);
            }
            move_uploaded_file($_FILES['cv']['tmp_name'], $cv_dosya);
        }
    }
    
    // Transkript yükleme
    if(isset($_FILES['transkript']) && $_FILES['transkript']['error'] == 0) {
        $izinli_uzantilar = ['pdf', 'doc', 'docx'];
        $transkript_uzanti = strtolower(pathinfo($_FILES['transkript']['name'], PATHINFO_EXTENSION));
        
        if(in_array($transkript_uzanti, $izinli_uzantilar) && $_FILES['transkript']['size'] <= 5 * 1024 * 1024) {
            $transkript_dosya = 'uploads/transkript_' . time() . '_' . rand(1000, 9999) . '.' . $transkript_uzanti;
            if(!file_exists('uploads')) {
                mkdir('uploads', 0777, true);
            }
            move_uploaded_file($_FILES['transkript']['tmp_name'], $transkript_dosya);
        }
    }
    
    // PHP'deki 'ad' ve 'soyad' yerine formdaki 'ad_soyad'ı kullan
    $ad_soyad_full = htmlspecialchars($_POST['ad_soyad']);
    
    $yeni_veri = [
        'timestamp' => date('Y-m-d H:i:s'),
        'ad_soyad' => $ad_soyad_full, // Güncellendi
        'telefon' => htmlspecialchars($_POST['telefon']),
        'ogrenci_no' => htmlspecialchars($_POST['ogrenci_no']),
        'universite' => htmlspecialchars($_POST['universite']),
        'bolum' => htmlspecialchars($_POST['bolum']),
        'sinif' => htmlspecialchars($_POST['sinif']),
        'cv_dosya' => $cv_dosya,
        'transkript_dosya' => $transkript_dosya,
        'kvkk_onay' => isset($_POST['kvkk_onay']) ? 'Evet' : 'Hayır'
    ];

    // Mevcut verileri oku
    $veriler = [];
    if (file_exists('coding-challenge.txt')) {
        $json_string = file_get_contents('coding-challenge.txt');
        $decoded = json_decode($json_string, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $veriler = $decoded;
        }
    }

    // Yeni veriyi ekle
    $veriler[] = $yeni_veri;

    file_put_contents('coding-challenge.txt', json_encode($veriler, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    // Başarılı mesajı
    $success = true;
}

// Örnek etkinlik verisi
$etkinlik = [
    'baslik' => 'Coding Challenge: Obilet ile 3 Staj + 3 Uçak Biletinden Biri Senin Olsun!',
    'alt_baslik' => 'İTÜ-ATOM & Obilet',
    'mekan' => 'Obilet Ofisi',
    'tarih' => '22 Ekim Perşembe 2025 09:00',
    'aciklama' => "3 Staj + 3 Uçak Biletinden Biri Senin Olsun! BAŞVURU İÇİN SON 1 GÜN!<br><br>🚀 İTÜ Bilgisayar ve Bilişim Fakültesi’nin destekleriyle ATOM tarafından gerçekleştirilecek olan “Coding Challenge” yazılım yarışmasıyla, Obilet’ten 3 Staj ve 3 Uçak Biletinden birini kazanma şansını yakala!<br><br>🎯 Yarışmaya katılan herkese “Obilet Hediye Kiti” verilecektir.<br><br>📅 Tarih: 22 Ekim Çarşamba<br>📍 Yer: Obilet Ofisi (Açık adres: Sultan Selim Mah. Yunus Emre Cad. Topçu İş Merk. No:1/11 Kat:3 Kağıthane/İstanbul)<br>⏰ Saat: 09:00 – 19:00<br>💡 Not: ChatGPT kullanımı serbesttir.",
    'program' => [
        [
            'saat' => '09:00 - 09:30',
            'baslik' => 'Kayıt ve Açılış',
        ],
        [
            'saat' => '09:30 - 10:00',
            'baslik' => 'Açılış Konuşmaları ve Case (PriceEngine) Sunumu',
        ],
        [
            'saat' => '10:00',
            'baslik' => 'Kodlama Başlangıcı',
        ],
        [
            'saat' => '13:00 - 14:00',
            'baslik' => 'Öğle Yemeği & Mentorlarla Sohbet',
        ],
        [
            'saat' => '16:00',
            'baslik' => 'Projelerin Yüklenmesi için Son Tarih',
        ],
        [
            'saat' => '16:15 - 18:00',
            'baslik' => 'Katılımcı Sunumları',
        ],
        [
            'saat' => '18:00 - 18:45',
            'baslik' => 'Jüri Değerlendirmesi & Networking',
        ],
        [
            'saat' => '18:45 - 19:00',
            'baslik' => 'Ödül Töreni ve Kapanış',
        ]
    ],
    'bilgiler' => [
        'Etkinlik Tarihi' => '22 Ekim Perşembe 2025 09:00',
        'Konum' => 'Obilet Ofis | Açık adres: Sultan Selim Mah. Yunus Emre Cad. Topçu İş Merk. No:1/11 Kat:3 Kağıthane/İstanbul',
        'Ücret' => 'Ücretsiz'
    ],
    'ozellikler' => [
        'Obilet\'ten 3 uçak biletinden birini kazanma şansı',
        'Obilet\'ten 3 stajdan birini elde etme şansı',
        'Dijital sertifika',
        'Networking imkanı',
        'Kariyer danışmanlığı'
    ],
    'kosullar' => [
        'İstanbul Teknik Üniversitesi öğrencisi olmak',
        'Temel düzeyde yazılım bilgisine sahip olmak (tercihen .NET ve SQL)',
        'Kendi dizüstü bilgisayarınızı (laptopunuzu) yanınızda getirmek'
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
        .file-input {
            border: 2px dashed #6c5ce7;
            background: #f8f7ff;
            padding: 12px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .file-input:hover {
            border-color: #2d1863;
            background: #f0efff;
        }
        .file-input:focus {
            outline: none;
            border-color: #2d1863;
            box-shadow: 0 0 0 3px rgba(44, 24, 99, 0.1);
        }
        .file-help {
            color: #6c6a7a;
            font-size: 0.9rem;
            margin-top: 5px;
            display: block;
        }
        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 10px;
        }
        .checkbox-label {
            color: #3d3755;
            font-size: 0.95rem;
            line-height: 1.4;
            cursor: pointer;
            margin: 0;
        }
        .checkbox-label a {
            color: #6c5ce7;
            text-decoration: underline;
        }
        .checkbox-label a:hover {
            color: #2d1863;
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
                <a href="index.php"><img src="images/ialogo.png" alt="İTÜ-ATOM Logo" style="width:100px;height:auto;"></a>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Ana Sayfa</a></li>
                    <li><a href="index.php#hackathonlar">Etkinlikler</a></li>
                    <li><a href="index.php#biz-kimiz">Hakkımızda</a></li>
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
                <img src="images/coding-challenge-poster.jpg" alt="Coding Challenge Afişi" style="max-width:420px;max-height:520px;width:100%;height:auto;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,0.08);object-fit:contain;" />
            </div>
            <div class="event-title"><?php echo $etkinlik['baslik']; ?></div>
            <div class="event-subtitle"><?php echo $etkinlik['alt_baslik']; ?></div>
            <div class="event-tags">
                <div class="event-tag"><i class="fas fa-map-marker-alt"></i> <?php echo $etkinlik['mekan']; ?></div>
                <div class="event-tag"><i class="fas fa-calendar"></i> <?php echo $etkinlik['tarih']; ?></div>
                <div class="event-tag"><i class="fas fa-users"></i> Ücretsiz</div>
            </div>
            <div class="event-section-title">Etkinlik Hakkında</div>
            <div class="event-desc"><?php echo $etkinlik['aciklama']; ?></div>
            <div class="event-section-title">Program Akışı</div>
            <div class="event-program">
                <div class="program-day">22 Ekim Perşembe 2025</div>
                <?php foreach($etkinlik['program'] as $item): ?>
                <div class="program-item">
                    <div class="program-time"><?php echo $item['saat']; ?></div>
                    <div class="program-title"><?php echo $item['baslik']; ?></div>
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
        <button type="button" class="close-modal" aria-label="Kapat">&times;</button> <!-- Kapatma butonu accessibility için güncellendi -->
        <?php if(isset($success)): ?>
        <div class="success-message">
            <i class="fas fa-check-circle success-icon"></i>
            <h2>Başvurunuz başarılı!</h2>
            <p>Teşekkür ederiz. Başvurunuz başarıyla kaydedildi.</p>
        </div>
        <?php else: ?>
        <h2 class="modal-title"><i class="fas fa-user-plus"></i> Başvuru Formu</h2>
        <form method="POST" action="" id="applicationForm" enctype="multipart/form-data">
            <div class="form-group">
                <label for="ad_soyad">Ad Soyad</label>
                <input type="text" id="ad_soyad" name="ad_soyad" class="form-control" placeholder="Adınız Soyadınız" required>
            </div>
            <div class="form-group">
                <label for="telefon">Telefon No</label>
                <input type="tel" id="telefon" name="telefon" class="form-control" placeholder="Örn: 5xx xxx xx xx" required>
            </div>
            <div class="form-group">
                <label for="universite">Üniversite</label>
                <input type="text" id="universite" name="universite" class="form-control" placeholder="Üniversitenizin adı" required>
            </div>
            <div class="form-group">
                <label for="bolum">Bölümünüz</label>
                <input type="text" id="bolum" name="bolum" class="form-control" placeholder="Bölümünüzün adı" required>
            </div>
            <div class="form-group">
                <label for="ogrenci_no">Öğrenci No</label>
                <input type="text" id="ogrenci_no" name="ogrenci_no" class="form-control" placeholder="Öğrenci numaranız" required>
            </div>
            <div class="form-group">
                <label for="sinif">Sınıf</label>
                <select id="sinif" name="sinif" class="form-control" required>
                    <option value="" disabled selected>Lütfen seçiniz</option>
                    <option value="Hazırlık">Hazırlık</option>
                    <option value="1. Sınıf">1. Sınıf</option>
                    <option value="2. Sınıf">2. Sınıf</option>
                    <option value="3. Sınıf">3. Sınıf</option>
                    <option value="4. Sınıf">4. Sınıf</option>
                    <option value="Yeni Mezun">Yeni Mezun</option>
                </select>
            </div>
            <div class="form-group file-upload-group">
                <label for="cv">CV Yükle</label>
                <div class="custom-file-input">
                    <input type="file" id="cv" name="cv" class="file-input-hidden" accept=".pdf,.doc,.docx" required>
                    <span class="file-label">Dosya Seç</span>
                    <span class="file-name" data-default="Dosya seçilmedi">Dosya seçilmedi</span>
                </div>
                <small class="file-help">PDF, DOC veya DOCX formatında yükleyebilirsiniz (Max: 5MB)</small>
            </div>
            <div class="form-group file-upload-group">
                <label for="transkript">Transkript Yükle</label>
                <div class="custom-file-input">
                    <input type="file" id="transkript" name="transkript" class="file-input-hidden" accept=".pdf,.doc,.docx" required>
                    <span class="file-label">Dosya Seç</span>
                    <span class="file-name" data-default="Dosya seçilmedi">Dosya seçilmedi</span>
                </div>
                <small class="file-help">PDF, DOC veya DOCX formatında yükleyebilirsiniz (Max: 5MB)</small>
            </div>
            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox" id="kvkk_onay" name="kvkk_onay" required>
                    <label for="kvkk_onay" class="checkbox-label">
                        <a href="/uploads/atom-kvkk-onayi.pdf" target="_blank">KVKK Aydınlatma Metni</a>'ni okudum ve kişisel verilerimin işlenmesini kabul ediyorum.
                    </label>
                </div>
            </div>
            <button type="submit" name="submit" class="submit-btn">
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

      // -------------------------------------------------------------
        // ** YENİ EKLENEN KISIM: DOSYA YÜKLEME BUTONLARI İÇİN İŞLEVSELLİK **
        // -------------------------------------------------------------
        const customFileInputs = document.querySelectorAll('.custom-file-input');

        customFileInputs.forEach(customInputDiv => {
            const fileInputHidden = customInputDiv.querySelector('.file-input-hidden');
            const fileLabel = customInputDiv.querySelector('.file-label');
            const fileNameSpan = customInputDiv.querySelector('.file-name');

            // 1. "Dosya Seç" etiketine (görünen butona) tıklanınca gizli input'u tetikle
            fileLabel.addEventListener('click', function() {
                fileInputHidden.click(); // Gizli input'a tıklama olayını gönder
            });

            // 2. Gizli input değiştiğinde görünen dosya adını güncelle
            fileInputHidden.addEventListener('change', function() {
                if (this.files && this.files.length > 0) {
                    fileNameSpan.textContent = this.files[0].name;
                } else {
                    fileNameSpan.textContent = fileNameSpan.dataset.default; // Hiçbir dosya seçilmezse varsayılan metni göster
                }
            });
        });
    });
        // -------------------------------------------------------------
        // ** YENİ EKLENEN KISIM SONU **
        // -------------------------------------------------------------

    </script>
</body>
</html> 