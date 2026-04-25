<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İTÜ-ATOM Staj & Talk - İTÜ-ATOM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .event-banner {
            width: 100%;
            height: 400px;
            background-size: cover;
            background-position: center;
            background-image: url('images/staj-talk-banner.jpg');
            margin-bottom: 40px;
            border-radius: 15px;
            position: relative;
        }

        .event-banner::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.7));
            border-radius: 15px;
        }

        .event-header {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 40px 20px;
            color: white;
        }

        .event-header h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .event-meta {
            font-size: 1.2rem;
            margin-bottom: 20px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }

        .event-meta i {
            margin: 0 10px;
        }

        .event-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-top: -100px;
            position: relative;
            z-index: 2;
        }

        .event-content, .info-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .event-content h2, .info-card h3 {
            color: var(--primary-color);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .event-content h2 i, .info-card h3 i {
            margin-right: 10px;
            color: var(--secondary-color);
        }

        .program-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .program-list li {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
        }

        .program-list li:last-child {
            border-bottom: none;
        }

        .program-list li i {
            color: var(--secondary-color);
            margin-right: 15px;
            font-size: 1.2rem;
        }

        .application-form {
            margin-top: 30px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--primary-color);
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--secondary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255,102,0,0.1);
        }

        .submit-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 30px;
            background-color: var(--secondary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-btn i {
            margin-left: 10px;
            transition: transform 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #ff8533;
            transform: translateY(-2px);
        }

        .submit-btn:hover i {
            transform: translateX(5px);
        }

        .success-message {
            text-align: center;
            padding: 20px;
            background-color: rgba(40, 167, 69, 0.1);
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .success-message i {
            font-size: 3rem;
            color: var(--success-color);
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            .event-grid {
                grid-template-columns: 1fr;
                margin-top: -50px;
            }

            .event-banner {
                height: 300px;
            }

            .event-header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    
Warning: include(header.php): Failed to open stream: No such file or directory in /tmp/ugWoBVDOrG/main.php on line 256

Warning: include(): Failed opening 'header.php' for inclusion (include_path='.:/usr/local/lib/php') in /tmp/ugWoBVDOrG/main.php on line 256

    <div class="container">
        <div class="event-banner">
            <div class="event-header">
                <h1>İTÜ-ATOM Staj & Talk</h1>
                <div class="event-meta">
                    <i class="fas fa-calendar"></i> 15 Mart 2024                    <i class="fas fa-map-marker-alt"></i> İTÜ Ayazağa Kampüsü                </div>
            </div>
        </div>

        <div class="event-grid">
            <div class="event-content">
                <h2><i class="fas fa-info-circle"></i> Etkinlik Hakkında</h2>
                <p>İTÜ-ATOM Staj & Talk etkinliği, öğrencilerin kariyer yolculuklarında önemli bir adım atmalarını sağlayacak. 
    Bu etkinlikte, sektörün önde gelen şirketleriyle tanışma fırsatı bulacak, staj ve iş imkanlarını keşfedecek ve 
    profesyonellerin deneyimlerinden faydalanabileceksiniz.</p>

                <h2><i class="fas fa-clock"></i> Program</h2>
                <ul class="program-list">
                                        <li><i class="fas fa-angle-right"></i> 13:00 - 13:30: Kayıt ve Açılış</li>
                                        <li><i class="fas fa-angle-right"></i> 13:30 - 14:30: Kariyer Paneli</li>
                                        <li><i class="fas fa-angle-right"></i> 14:30 - 15:30: CV Workshop</li>
                                        <li><i class="fas fa-angle-right"></i> 15:30 - 17:00: Staj & İş Görüşmeleri</li>
                                        <li><i class="fas fa-angle-right"></i> 17:00 - 18:00: Networking</li>
                                    </ul>

                
                <div class="application-form">
                    <h2><i class="fas fa-user-plus"></i> Başvuru Formu</h2>
                    <form method="POST" action="">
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
                        <button type="submit" name="submit" class="submit-btn">
                            Başvuru Yap
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="info-card">
                <h3><i class="fas fa-users"></i> Hedef Kitle</h3>
                <p>Üniversite öğrencileri ve yeni mezunlar</p>

                <h3><i class="fas fa-clipboard-check"></i> Katılım Koşulları</h3>
                <ul class="info-list">
                                        <li>Üniversite öğrencisi veya yeni mezun olmak</li>
                                        <li>CV hazırlamış olmak</li>
                                        <li>Etkinliğe kayıt yaptırmış olmak</li>
                                    </ul>
            </div>
        </div>
    </div>

    
Warning: include(footer.php): Failed to open stream: No such file or directory in /tmp/ugWoBVDOrG/main.php on line 346

Warning: include(): Failed opening 'footer.php' for inclusion (include_path='.:/usr/local/lib/php') in /tmp/ugWoBVDOrG/main.php on line 346
</body>
</html> 

=== Code Execution Successful ===