<?php
// Verileri oku
$veriler = [];
$dosya_yolu = 'veriler-step1.txt';

if (file_exists($dosya_yolu)) {
    $json_string = file_get_contents($dosya_yolu);
    $decoded = json_decode($json_string, true);
    if (json_last_error() === JSON_ERROR_NONE) {
        $veriler = $decoded;
    }
}

// Güvenli veri görüntüleme fonksiyonu
function safe_echo($value) {
    if (is_array($value)) {
        return array_map('htmlspecialchars', $value);
    }
    return htmlspecialchars((string)$value);
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/favlogo.png">
    <title>Admin Paneli - Başvurular</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary-color: #003366;
            --secondary-color: #ff6600;
            --bg-color: #f8f9fa;
            --text-color: #333;
            --border-color: #ddd;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            line-height: 1.6;
            background-color: var(--bg-color);
            color: var(--text-color);
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--border-color);
        }

        h1 {
            color: var(--primary-color);
        }

        .basvuru-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .basvuru-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .basvuru-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .sirket-adi {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .tarih {
            color: #666;
            font-size: 0.9rem;
        }

        .basvuru-detay {
            margin-bottom: 15px;
        }

        .basvuru-detay h3 {
            font-size: 1rem;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .etiket-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 5px;
        }

        .etiket {
            background-color: rgba(0,51,102,0.1);
            color: var(--primary-color);
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.9rem;
        }

        .no-data {
            text-align: center;
            padding: 50px;
            color: #666;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Hackathon Başvuruları</h1>
        </div>

        <?php if (empty($veriler)): ?>
            <div class="no-data">
                <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 20px; color: #ccc;"></i>
                <p>Henüz başvuru bulunmamaktadır.</p>
            </div>
        <?php else: ?>
            <?php foreach ($veriler as $veri): ?>
                <div class="basvuru-card">
                    <div class="basvuru-header">
                        <div class="sirket-adi"><?php echo safe_echo($veri['sirket_adi'] ?? ''); ?></div>
                        <div class="tarih"><?php echo safe_echo($veri['timestamp'] ?? ''); ?></div>
                    </div>

                    <?php if (!empty($veri['amaclar'])): ?>
                    <div class="basvuru-detay">
                        <h3>İşbirliği Amaçları</h3>
                        <div class="etiket-container">
                            <?php foreach ($veri['amaclar'] as $amac): ?>
                                <span class="etiket"><?php echo safe_echo($amac); ?></span>
                            <?php endforeach; ?>
                            <?php if (!empty($veri['amaclar_diger'])): ?>
                                <span class="etiket"><?php echo safe_echo($veri['amaclar_diger']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($veri['bolumler'])): ?>
                    <div class="basvuru-detay">
                        <h3>Talep Edilen Bölümler</h3>
                        <div class="etiket-container">
                            <?php foreach ($veri['bolumler'] as $bolum): ?>
                                <span class="etiket"><?php echo safe_echo($bolum); ?></span>
                            <?php endforeach; ?>
                            <?php if (!empty($veri['bolumler_diger'])): ?>
                                <span class="etiket"><?php echo safe_echo($veri['bolumler_diger']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($veri['siniflar'])): ?>
                    <div class="basvuru-detay">
                        <h3>Talep Edilen Sınıflar</h3>
                        <div class="etiket-container">
                            <?php foreach ($veri['siniflar'] as $sinif): ?>
                                <span class="etiket"><?php echo safe_echo($sinif); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($veri['teknolojiler'])): ?>
                    <div class="basvuru-detay">
                        <h3>Talep Edilen Teknolojiler</h3>
                        <div class="etiket-container">
                            <?php foreach ($veri['teknolojiler'] as $teknoloji): ?>
                                <span class="etiket"><?php echo safe_echo($teknoloji); ?></span>
                            <?php endforeach; ?>
                            <?php if (!empty($veri['teknolojiler_diger'])): ?>
                                <span class="etiket"><?php echo safe_echo($veri['teknolojiler_diger']); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($veri['katilim'])): ?>
                    <div class="basvuru-detay">
                        <h3>Katılım Tipi</h3>
                        <div class="etiket-container">
                            <span class="etiket"><?php echo safe_echo($veri['katilim']); ?></span>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($veri['not'])): ?>
                    <div class="basvuru-detay">
                        <h3>Not</h3>
                        <p style="padding: 10px; background-color: rgba(0,51,102,0.05); border-radius: 8px;"><?php echo safe_echo($veri['not']); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html> 