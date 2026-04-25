<?php
// Form gönderildiğinde
if(isset($_POST['submit'])) {
    $yeni_veri = [
        'timestamp' => date('Y-m-d H:i:s'),
        'sirket_adi' => htmlspecialchars($_POST['sirket_adi']),
        'amaclar' => isset($_POST['amaclar']) ? $_POST['amaclar'] : [],
        'amaclar_diger' => htmlspecialchars($_POST['amaclar_diger']),
        'bolumler' => isset($_POST['bolumler']) ? $_POST['bolumler'] : [],
        'bolumler_diger' => htmlspecialchars($_POST['bolumler_diger']),
        'siniflar' => isset($_POST['siniflar']) ? $_POST['siniflar'] : [],
        'teknolojiler' => isset($_POST['teknolojiler']) ? $_POST['teknolojiler'] : [],
        'teknolojiler_diger' => htmlspecialchars($_POST['teknolojiler_diger']),
        'katilim' => isset($_POST['katilim']) ? $_POST['katilim'] : '',
        'not' => htmlspecialchars($_POST['not'])
    ];

    // Mevcut verileri oku
    $veriler = [];
    if (file_exists('veriler-step1.txt')) {
        $json_string = file_get_contents('veriler-step1.txt');
        $decoded = json_decode($json_string, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $veriler = $decoded;
        }
    }

    // Yeni veriyi ekle
    $veriler[] = $yeni_veri;

    // Verileri JSON formatında kaydet
    file_put_contents('veriler-step1.txt', json_encode($veriler, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    // Başarılı mesajı
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/favlogo.png">
    <title>İTÜ-ATOM Hackathon 1.Adım Formu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary-color: #003366;
            --secondary-color: #ff6600;
            --success-color: #28a745;
            --error-color: #dc3545;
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
            padding: 40px 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 30px;
            font-size: 2.5rem;
        }

        .progress-bar {
            width: 100%;
            height: 10px;
            background-color: #eee;
            border-radius: 5px;
            margin-bottom: 40px;
            overflow: hidden;
        }

        .progress {
            width: 33.33%;
            height: 100%;
            background-color: var(--secondary-color);
            border-radius: 5px;
            transition: width 0.3s ease;
            animation: progressAnim 1s ease;
        }

        @keyframes progressAnim {
            from { width: 0; }
            to { width: 33.33%; }
        }

        .form-group {
            margin-bottom: 30px;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .form-group h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
            font-size: 1.2rem;
        }

        .input-field {
            width: 100%;
            padding: 12px;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .input-field:focus {
            border-color: var(--secondary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(255,102,0,0.1);
        }

        .checkbox-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .checkbox-item {
            position: relative;
        }

        .checkbox-input {
            display: none;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            padding: 12px;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .checkbox-icon {
            width: 30px;
            height: 30px;
            background-color: #f0f0f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            transition: all 0.3s ease;
        }

        .checkbox-icon i {
            color: var(--primary-color);
            font-size: 1rem;
        }

        .checkbox-input:checked + .checkbox-label {
            border-color: var(--secondary-color);
            background-color: rgba(255,102,0,0.05);
        }

        .checkbox-input:checked + .checkbox-label .checkbox-icon {
            background-color: var(--secondary-color);
        }

        .checkbox-input:checked + .checkbox-label .checkbox-icon i {
            color: white;
        }

        .other-input {
            display: none;
            margin-top: 15px;
        }

        .submit-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 15px;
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
            animation: fadeIn 0.5s ease;
        }

        .success-message i {
            font-size: 3rem;
            color: var(--success-color);
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            .checkbox-container {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if(isset($success)): ?>
        <div class="success-message">
            <i class="fas fa-check-circle"></i>
            <h2>Formunuz Başarıyla Alındı!</h2>
            <p>Süper! Şimdi 2. Adıma Geçeceğiz. Beklemede kal... </p>
        </div>
        <?php endif; ?>

        <h1>İTÜ-ATOM Hackathon 1.Adım Formu</h1>
        

        <form id="hackathonForm" action="hackathon-form-step1.php" method="post">
            <!-- Form içeriği buraya gelecek -->
            <?php include('form-content.php'); ?>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Diğer seçeneği için input alanlarını göster/gizle
            const digerCheckboxes = document.querySelectorAll('input[value="Diğer"]');
            digerCheckboxes.forEach(checkbox => {
                const otherInput = checkbox.closest('.form-group').querySelector('.other-input');
                
                checkbox.addEventListener('change', function() {
                    otherInput.style.display = this.checked ? 'block' : 'none';
                });
            });

            // Form doğrulama
            const form = document.getElementById('hackathonForm');
            form.addEventListener('submit', function(e) {
                let isValid = true;
                const sirketAdi = document.getElementById('sirket_adi');
                
                // Şirket adı kontrolü
                if (!sirketAdi.value.trim()) {
                    isValid = false;
                    sirketAdi.classList.add('error');
                } else {
                    sirketAdi.classList.remove('error');
                }

                // En az bir checkbox seçili mi kontrolü
                const checkboxGroups = ['amaclar[]', 'bolumler[]', 'siniflar[]', 'teknolojiler[]'];
                checkboxGroups.forEach(group => {
                    const checkboxes = document.getElementsByName(group);
                    let checked = false;
                    checkboxes.forEach(cb => {
                        if (cb.checked) checked = true;
                    });
                    
                    if (!checked) {
                        isValid = false;
                        checkboxes[0].closest('.form-group').classList.add('error');
                    } else {
                        checkboxes[0].closest('.form-group').classList.remove('error');
                    }
                });

                // Katılım tipi seçili mi kontrolü
                const katilimRadios = document.getElementsByName('katilim');
                let katilimSecili = false;
                katilimRadios.forEach(radio => {
                    if (radio.checked) katilimSecili = true;
                });
                
                if (!katilimSecili) {
                    isValid = false;
                    katilimRadios[0].closest('.form-group').classList.add('error');
                } else {
                    katilimRadios[0].closest('.form-group').classList.remove('error');
                }

                if (!isValid) {
                    e.preventDefault();
                    alert('Lütfen tüm gerekli alanları doldurun.');
                }
            });

            // Animasyonlar için sınıf ekleme
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach((group, index) => {
                group.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html> 