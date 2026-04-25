<?php
// Form içeriği
echo <<<HTML
<div class="form-group">
    <h3>Şirket Adı</h3>
    <input type="text" id="sirket_adi" name="sirket_adi" class="input-field" placeholder="Şirket adını giriniz" required>
</div>

<div class="form-group">
    <h3>Şirket olarak hackathondan beklentiniz nedir?</h3>
    <div class="checkbox-container">
        <div class="checkbox-item">
            <input type="checkbox" id="amac1" name="amaclar[]" value="Stajyer Almak" class="checkbox-input">
            <label for="amac1" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-graduation-cap"></i></span>
                Stajyer Almak
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="amac2" name="amaclar[]" value="Yeni Mezun Almak" class="checkbox-input">
            <label for="amac2" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-user-graduate"></i></span>
                Yeni Mezun Almak
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="amac3" name="amaclar[]" value="CV Toplamak" class="checkbox-input">
            <label for="amac3" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-file-alt"></i></span>
                CV Toplamak
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="amac4" name="amaclar[]" value="Ürün/Fikir Geliştirme" class="checkbox-input">
            <label for="amac4" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-lightbulb"></i></span>
                Ürün/Fikir Geliştirme
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="amac5" name="amaclar[]" value="Marka Bilinirliği" class="checkbox-input">
            <label for="amac5" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-chart-line"></i></span>
                Marka Bilinirliği
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="amac6" name="amaclar[]" value="İşveren Markası Güçlendirme" class="checkbox-input">
            <label for="amac6" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-building"></i></span>
                İşveren Markası Güçlendirme
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="amac7" name="amaclar[]" value="Diğer" class="checkbox-input">
            <label for="amac7" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-ellipsis-h"></i></span>
                Diğer
            </label>
        </div>
    </div>
    <div class="other-input">
        <input type="text" name="amaclar_diger" class="input-field" placeholder="Diğer amacınızı belirtiniz">
    </div>
</div>

<div class="form-group">
    <h3>Özellikle talep ettiğiniz bölümler?</h3>
    <div class="checkbox-container">
        <div class="checkbox-item">
            <input type="checkbox" id="bolum1" name="bolumler[]" value="Bilgisayar Mühendisliği" class="checkbox-input">
            <label for="bolum1" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-laptop-code"></i></span>
                Bilgisayar Mühendisliği
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="bolum2" name="bolumler[]" value="Yapay Zeka Mühendisliği" class="checkbox-input">
            <label for="bolum2" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-robot"></i></span>
                Yapay Zeka Mühendisliği
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="bolum3" name="bolumler[]" value="Siber Güvenlik Mühendisliği" class="checkbox-input">
            <label for="bolum3" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-shield-alt"></i></span>
                Siber Güvenlik Mühendisliği
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="bolum4" name="bolumler[]" value="Endüstri Mühendisliği" class="checkbox-input">
            <label for="bolum4" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-industry"></i></span>
                Endüstri Mühendisliği
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="bolum5" name="bolumler[]" value="İşletme Mühendisliği" class="checkbox-input">
            <label for="bolum5" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-briefcase"></i></span>
                İşletme Mühendisliği
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="bolum6" name="bolumler[]" value="Makina Mühendisliği" class="checkbox-input">
            <label for="bolum6" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-cogs"></i></span>
                Makina Mühendisliği
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="bolum7" name="bolumler[]" value="Elektrik-Elektronik Mühendisliği" class="checkbox-input">
            <label for="bolum7" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-bolt"></i></span>
                Elektrik-Elektronik Mühendisliği
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="bolum8" name="bolumler[]" value="Mimarlık/İç Mimarlık" class="checkbox-input">
            <label for="bolum8" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-home"></i></span>
                Mimarlık/İç Mimarlık
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="bolum9" name="bolumler[]" value="Diğer" class="checkbox-input">
            <label for="bolum9" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-ellipsis-h"></i></span>
                Diğer
            </label>
        </div>
    </div>
    <div class="other-input">
        <input type="text" name="bolumler_diger" class="input-field" placeholder="Diğer bölümleri belirtiniz">
    </div>
</div>

<div class="form-group">
    <h3>Özellikle talep ettiğiniz sınıflar?</h3>
    <div class="checkbox-container">
        <div class="checkbox-item">
            <input type="checkbox" id="sinif1" name="siniflar[]" value="Hazırlık" class="checkbox-input">
            <label for="sinif1" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-book"></i></span>
                Hazırlık
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="sinif2" name="siniflar[]" value="1.sınıf" class="checkbox-input">
            <label for="sinif2" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-dice-one"></i></span>
                1.sınıf
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="sinif3" name="siniflar[]" value="2.sınıf" class="checkbox-input">
            <label for="sinif3" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-dice-two"></i></span>
                2.sınıf
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="sinif4" name="siniflar[]" value="3.sınıf" class="checkbox-input">
            <label for="sinif4" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-dice-three"></i></span>
                3.sınıf
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="sinif5" name="siniflar[]" value="4.sınıf" class="checkbox-input">
            <label for="sinif5" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-dice-four"></i></span>
                4.sınıf
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="sinif6" name="siniflar[]" value="Yeni mezun" class="checkbox-input">
            <label for="sinif6" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-user-graduate"></i></span>
                Yeni mezun
            </label>
        </div>
    </div>
</div>

<div class="form-group">
    <h3>Belirli teknolojiler, araçlar veya dillerle çalışılmasını istiyor musunuz?</h3>
    <div class="checkbox-container">
        <div class="checkbox-item">
            <input type="checkbox" id="tech1" name="teknolojiler[]" value="Python" class="checkbox-input">
            <label for="tech1" class="checkbox-label">
                <span class="checkbox-icon"><i class="fab fa-python"></i></span>
                Python
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech2" name="teknolojiler[]" value="Java" class="checkbox-input">
            <label for="tech2" class="checkbox-label">
                <span class="checkbox-icon"><i class="fab fa-java"></i></span>
                Java
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech3" name="teknolojiler[]" value="JavaScript" class="checkbox-input">
            <label for="tech3" class="checkbox-label">
                <span class="checkbox-icon"><i class="fab fa-js"></i></span>
                JavaScript
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech4" name="teknolojiler[]" value="C++" class="checkbox-input">
            <label for="tech4" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-code"></i></span>
                C++
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech5" name="teknolojiler[]" value="SQL" class="checkbox-input">
            <label for="tech5" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-database"></i></span>
                SQL
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech6" name="teknolojiler[]" value="React" class="checkbox-input">
            <label for="tech6" class="checkbox-label">
                <span class="checkbox-icon"><i class="fab fa-react"></i></span>
                React
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech7" name="teknolojiler[]" value="Node.js" class="checkbox-input">
            <label for="tech7" class="checkbox-label">
                <span class="checkbox-icon"><i class="fab fa-node-js"></i></span>
                Node.js
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech8" name="teknolojiler[]" value="Django" class="checkbox-input">
            <label for="tech8" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-cubes"></i></span>
                Django
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech9" name="teknolojiler[]" value="Laravel" class="checkbox-input">
            <label for="tech9" class="checkbox-label">
                <span class="checkbox-icon"><i class="fab fa-laravel"></i></span>
                Laravel
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech10" name="teknolojiler[]" value="TensorFlow" class="checkbox-input">
            <label for="tech10" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-brain"></i></span>
                TensorFlow
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech11" name="teknolojiler[]" value="PyTorch" class="checkbox-input">
            <label for="tech11" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-fire"></i></span>
                PyTorch
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech12" name="teknolojiler[]" value="Pandas" class="checkbox-input">
            <label for="tech12" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-table"></i></span>
                Pandas
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech13" name="teknolojiler[]" value="Kali Linux" class="checkbox-input">
            <label for="tech13" class="checkbox-label">
                <span class="checkbox-icon"><i class="fab fa-linux"></i></span>
                Kali Linux
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech14" name="teknolojiler[]" value="Wireshark" class="checkbox-input">
            <label for="tech14" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-network-wired"></i></span>
                Wireshark
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech15" name="teknolojiler[]" value="AWS" class="checkbox-input">
            <label for="tech15" class="checkbox-label">
                <span class="checkbox-icon"><i class="fab fa-aws"></i></span>
                AWS
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech16" name="teknolojiler[]" value="Docker" class="checkbox-input">
            <label for="tech16" class="checkbox-label">
                <span class="checkbox-icon"><i class="fab fa-docker"></i></span>
                Docker
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech17" name="teknolojiler[]" value="Kubernetes" class="checkbox-input">
            <label for="tech17" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-dharmachakra"></i></span>
                Kubernetes
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="checkbox" id="tech18" name="teknolojiler[]" value="Diğer" class="checkbox-input">
            <label for="tech18" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-ellipsis-h"></i></span>
                Diğer
            </label>
        </div>
    </div>
    <div class="other-input">
        <input type="text" name="teknolojiler_diger" class="input-field" placeholder="Diğer teknolojileri belirtiniz">
    </div>
</div>

<div class="form-group">
    <h3>Takım mı bireysel mi katılım bekliyorsunuz?</h3>
    <div class="checkbox-container">
        <div class="checkbox-item">
            <input type="radio" id="katilim1" name="katilim" value="Bireysel" class="checkbox-input">
            <label for="katilim1" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-user"></i></span>
                Bireysel
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="radio" id="katilim2" name="katilim" value="Takım" class="checkbox-input">
            <label for="katilim2" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-users"></i></span>
                Takım
            </label>
        </div>
        
        <div class="checkbox-item">
            <input type="radio" id="katilim3" name="katilim" value="Her ikisi de" class="checkbox-input">
            <label for="katilim3" class="checkbox-label">
                <span class="checkbox-icon"><i class="fas fa-user-friends"></i></span>
                Her ikisi de
            </label>
        </div>
    </div>
</div>

<div class="form-group">
    <h3>Eklemek istediğiniz not (Opsiyonel)</h3>
    <textarea name="not" class="input-field" rows="4" placeholder="Eklemek istediğiniz notu buraya yazabilirsiniz"></textarea>
</div>

<button type="submit" name="submit" class="submit-btn">
    Gönder
    <i class="fas fa-arrow-right"></i>
</button>
HTML;
?> 