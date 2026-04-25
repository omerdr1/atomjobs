<?php
// Kimlik doğrulama bilgileri
$admin_username = 'adminabi';
$admin_password = 'atom2025.';

// Oturum başlat
session_start();

// Kimlik doğrulama kontrolü
$authenticated = false;

// Çıkış işlemi
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: coding-challenge-data-interface.php');
    exit;
}

// Giriş formu gönderildi mi?
if (isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === $admin_username && $password === $admin_password) {
        $_SESSION['authenticated'] = true;
        $authenticated = true;
    } else {
        $login_error = 'Kullanıcı adı veya şifre hatalı!';
    }
}

// Oturum kontrolü
if (isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true) {
    $authenticated = true;
}

// Başvuru verilerini oku (sadece kimlik doğrulandıysa)
$basvurular = [];
$toplam_basvuru = 0;

if ($authenticated) {
    $dosya_yolu = 'coding-challenge.txt';
    
    if (file_exists($dosya_yolu)) {
        $json_string = file_get_contents($dosya_yolu);
        $decoded = json_decode($json_string, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $basvurular = $decoded;
        }
    }
    
    $toplam_basvuru = count($basvurular);
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coding Challenge Başvuru Verileri - İTÜ-ATOM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Roboto', sans-serif;
        }
        
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #2d1863, #6c5ce7);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(45, 24, 99, 0.3);
        }
        
        .admin-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .admin-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.2s;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2d1863;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #6c757d;
            font-weight: 500;
        }
        
        .applications-table {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .table-header {
            background: #f8f9fa;
            padding: 20px 25px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .table-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2d1863;
            margin: 0;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #f1f3f4;
        }
        
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #495057;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            color: #495057;
            font-size: 0.95rem;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .file-links {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .file-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 12px;
            background: #e3f2fd;
            color: #1976d2;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .file-link:hover {
            background: #bbdefb;
            color: #0d47a1;
            transform: translateY(-1px);
        }
        
        .file-link i {
            font-size: 0.8rem;
        }
        
        .no-file {
            color: #6c757d;
            font-style: italic;
            font-size: 0.9rem;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-new {
            background: #d4edda;
            color: #155724;
        }
        
        .status-reviewed {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-approved {
            background: #cce5ff;
            color: #004085;
        }
        
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: #6c5ce7;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 20px;
        }
        
        .back-btn:hover {
            background: #5a4fcf;
            color: white;
            transform: translateY(-1px);
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #dee2e6;
        }
        
        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #495057;
        }
        
        .empty-state p {
            font-size: 1.1rem;
            line-height: 1.6;
        }
        
        /* Giriş Formu Stilleri */
        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #2d1863, #6c5ce7);
            padding: 20px;
        }
        
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        
        .login-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2d1863;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .login-subtitle {
            color: #6c757d;
            margin-bottom: 30px;
            font-size: 1rem;
        }
        
        .login-form {
            text-align: left;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 0.95rem;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            line-height: 1.5;
            color: #333;
            background-color: #fff;
            transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            box-sizing: border-box;
        }
        
        .form-control:focus {
            border-color: #6c5ce7;
            box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.2);
            outline: none;
        }
        
        .login-btn {
            width: 100%;
            padding: 12px 0;
            background: linear-gradient(45deg, #2d1863, #6c5ce7);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .login-btn:hover {
            background: linear-gradient(45deg, #6c5ce7, #2d1863);
            transform: translateY(-1px);
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            border: 1px solid #f5c6cb;
        }
        
        .logout-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #dc3545;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
            z-index: 1000;
        }
        
        .logout-btn:hover {
            background: #c82333;
            color: white;
            transform: translateY(-1px);
        }
        
        @media (max-width: 768px) {
            .admin-container {
                padding: 15px;
            }
            
            .admin-title {
                font-size: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                gap: 15px;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            th, td {
                padding: 10px 15px;
                font-size: 0.9rem;
            }
            
            .file-links {
                flex-direction: column;
                gap: 5px;
            }
            
            .file-link {
                font-size: 0.8rem;
                padding: 5px 10px;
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
                    <li><a href="coding-challenge.php">Coding Challenge</a></li>
                    <li><a href="index.php#hackathonlar">Etkinlikler</a></li>
                    <li><a href="index.php#biz-kimiz">Hakkımızda</a></li>
                    <li><a href="index.php#iletisim">İletişim</a></li>
                </ul>
            </div>
        </div>
    </header>
    <!-- Navbar Bitiş -->
    <div style="height:80px;"></div>

    <?php if (!$authenticated): ?>
    <!-- Giriş Formu -->
    <div class="login-container">
        <div class="login-box">
            <div class="login-title">
                <i class="fas fa-lock"></i>
                Admin Girişi
            </div>
            <div class="login-subtitle">
                Coding Challenge verilerine erişmek için giriş yapın
            </div>
            
            <?php if (isset($login_error)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-triangle"></i>
                <?php echo $login_error; ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">Kullanıcı Adı</label>
                    <input type="text" id="username" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="password">Şifre</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="login" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    Giriş Yap
                </button>
            </form>
        </div>
    </div>
    <?php else: ?>
    <!-- Admin Paneli -->
    <div class="admin-container">
        <a href="coding-challenge.php" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            Geri Dön
        </a>
        
        <a href="?logout=1" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            Çıkış Yap
        </a>
        
        <div class="admin-header">
            <div class="admin-title">
                <i class="fas fa-database"></i>
                Coding Challenge Başvuru Verileri
            </div>
            <div class="admin-subtitle">
                Tüm başvuruları görüntüleyin ve yönetin
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $toplam_basvuru; ?></div>
                <div class="stat-label">Toplam Başvuru</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count(array_filter($basvurular, function($b) { return !empty($b['cv_dosya']); })); ?></div>
                <div class="stat-label">CV Yüklenen</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count(array_filter($basvurular, function($b) { return !empty($b['transkript_dosya']); })); ?></div>
                <div class="stat-label">Transkript Yüklenen</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count(array_filter($basvurular, function($b) { return $b['kvkk_onay'] === 'Evet'; })); ?></div>
                <div class="stat-label">KVKK Onaylı</div>
            </div>
        </div>
        
        <div class="applications-table">
            <div class="table-header">
                <h3 class="table-title">
                    <i class="fas fa-list"></i>
                    Başvuru Listesi
                </h3>
            </div>
            
            <?php if (empty($basvurular)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>Henüz başvuru bulunmuyor</h3>
                <p>Coding Challenge etkinliği için henüz hiç başvuru yapılmamış.</p>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Ad Soyad</th>
                            <th>Telefon</th>
                            <th>Öğrenci No</th>
                            <th>Üniversite</th>
                            <th>Bölüm</th>
                            <th>Sınıf</th>
                            <th>Dosyalar</th>
                            <th>KVKK</th>
                            <th>Tarih</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($basvurular as $index => $basvuru): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td>
                                <strong><?php 
                                    if (isset($basvuru['ad']) && isset($basvuru['soyad'])) {
                                        echo htmlspecialchars($basvuru['ad'] . ' ' . $basvuru['soyad']);
                                    } elseif (isset($basvuru['ad_soyad'])) {
                                        echo htmlspecialchars($basvuru['ad_soyad']);
                                    } else {
                                        echo 'Belirtilmemiş';
                                    }
                                ?></strong>
                            </td>
                            <td><?php echo htmlspecialchars($basvuru['telefon']); ?></td>
                            <td><?php echo htmlspecialchars($basvuru['ogrenci_no'] ?? 'Belirtilmemiş'); ?></td>
                            <td><?php echo htmlspecialchars($basvuru['universite']); ?></td>
                            <td><?php echo htmlspecialchars($basvuru['bolum']); ?></td>
                            <td><?php echo htmlspecialchars($basvuru['sinif']); ?></td>
                            <td>
                                <div class="file-links">
                                    <?php if (!empty($basvuru['cv_dosya']) && file_exists($basvuru['cv_dosya'])): ?>
                                    <a href="<?php echo htmlspecialchars($basvuru['cv_dosya']); ?>" target="_blank" class="file-link">
                                        <i class="fas fa-file-pdf"></i>
                                        CV
                                    </a>
                                    <?php else: ?>
                                    <span class="no-file">CV yok</span>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($basvuru['transkript_dosya']) && file_exists($basvuru['transkript_dosya'])): ?>
                                    <a href="<?php echo htmlspecialchars($basvuru['transkript_dosya']); ?>" target="_blank" class="file-link">
                                        <i class="fas fa-file-alt"></i>
                                        Transkript
                                    </a>
                                    <?php else: ?>
                                    <span class="no-file">Transkript yok</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <span class="status-badge <?php echo $basvuru['kvkk_onay'] === 'Evet' ? 'status-approved' : 'status-new'; ?>">
                                    <?php echo $basvuru['kvkk_onay'] === 'Evet' ? 'Onaylı' : 'Onaysız'; ?>
                                </span>
                            </td>
                            <td>
                                <small><?php echo date('d.m.Y H:i', strtotime($basvuru['timestamp'])); ?></small>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php include 'footer.php'; ?>
</body>
</html>
