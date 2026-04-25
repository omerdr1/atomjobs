// DOM hazır olduğunda çalışacak
document.addEventListener('DOMContentLoaded', function() {
    // Değişkenler
    const header = document.getElementById('header');
    const hamburgerMenu = document.querySelector('.hamburger-menu');
    const nav = document.querySelector('nav');
    const navLinks = document.querySelectorAll('nav a');
    const modalTriggers = document.querySelectorAll('[data-modal]');
    const closeModalButtons = document.querySelectorAll('.close-modal, .close-success');
    const contactForm = document.getElementById('contactForm');
    const hackathonForm = document.getElementById('hackathonForm');
    const newsletterForm = document.getElementById('newsletterForm');
    const successModal = document.getElementById('success-modal');
    const waveCanvas = document.getElementById('wave-canvas');

    // Sayfa kaydırıldığında header görünümünü değiştir
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });

    // Mobil menü toggle
    if(hamburgerMenu) {
        hamburgerMenu.addEventListener('click', function() {
            hamburgerMenu.classList.toggle('active');
            nav.classList.toggle('show');
        });
    }

    // Kaydırma animasyonu ve bağlantılar
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Mobil menüyü kapat
            if (hamburgerMenu.classList.contains('active')) {
                hamburgerMenu.classList.remove('active');
                nav.classList.remove('show');
            }
            
            // Hedef element ID'sini al
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                // Hedefe kaydır
                window.scrollTo({
                    top: targetElement.offsetTop - 70,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Modallerin açılması
    if(modalTriggers) {
        modalTriggers.forEach(trigger => {
            trigger.addEventListener('click', function() {
                const modalId = this.getAttribute('data-modal');
                const modal = document.getElementById(modalId);
                if (modal) {
                    modal.classList.add('show');
                    document.body.style.overflow = 'hidden';
                }
            });
        });
    }

    // Modallerin kapatılması
    if(closeModalButtons) {
        closeModalButtons.forEach(button => {
            button.addEventListener('click', function() {
                const modal = this.closest('.modal');
                if (modal) {
                    modal.classList.remove('show');
                    document.body.style.overflow = 'auto';
                }
            });
        });
    }

    // Modal dışına tıklandığında kapatma
    window.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            e.target.classList.remove('show');
            document.body.style.overflow = 'auto';
        }
    });

    // Form gönderimi
    if(contactForm) {
        contactForm.addEventListener('submit', function(e) {
            if (!validateForm(contactForm)) {
                e.preventDefault();
                return false;
            }
            
            // PHP ile işleniyorsa bu kısma gerek yok
            // Ajax ile gönderilecekse burası düzenlenebilir
        });
    }

    if(hackathonForm) {
        hackathonForm.addEventListener('submit', function(e) {
            if (!validateForm(hackathonForm)) {
                e.preventDefault();
                return false;
            }
            
            // PHP ile işleniyorsa bu kısma gerek yok
            // Ajax ile gönderilecekse burası düzenlenebilir
        });
    }

    if(newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            if (!validateForm(newsletterForm)) {
                e.preventDefault();
                return false;
            }
            
            // PHP ile işleniyorsa bu kısma gerek yok
            // Ajax ile gönderilecekse burası düzenlenebilir
        });
    }

    // Form doğrulama fonksiyonu
    function validateForm(form) {
        let isValid = true;
        const inputs = form.querySelectorAll('input, textarea');
        
        inputs.forEach(input => {
            if (input.hasAttribute('required') && !input.value.trim()) {
                isValid = false;
                input.classList.add('error');
            } else if (input.type === 'email' && input.value.trim() && !isValidEmail(input.value)) {
                isValid = false;
                input.classList.add('error');
            } else {
                input.classList.remove('error');
            }
        });
        
        return isValid;
    }

    // E-posta doğrulama
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    // Canvas dalga animasyonu
    if(waveCanvas) {
        const ctx = waveCanvas.getContext('2d');
        let width = window.innerWidth;
        let height = window.innerHeight;
        let particles = [];
        
        // Canvas boyutunu ayarla
        function resizeCanvas() {
            width = window.innerWidth;
            height = window.innerHeight;
            waveCanvas.width = width;
            waveCanvas.height = height;
            createParticles();
        }
        
        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);
        
        // Partikülleri oluştur
        function createParticles() {
            particles = [];
            const particleCount = Math.floor(width / 20); // Ekran genişliğine göre partikül sayısı
            
            for(let i = 0; i < particleCount; i++) {
                particles.push({
                    x: Math.random() * width,
                    y: Math.random() * height,
                    radius: Math.random() * 3 + 1,
                    speed: Math.random() * 1 + 0.5,
                    angle: Math.random() * Math.PI * 2
                });
            }
        }
        
        // Animasyon çerçevesini çiz
        function drawFrame() {
            ctx.clearRect(0, 0, width, height);
            ctx.fillStyle = 'rgba(255, 255, 255, 0.1)';
            
            // Partikülleri çiz
            particles.forEach(particle => {
                ctx.beginPath();
                ctx.arc(particle.x, particle.y, particle.radius, 0, Math.PI * 2);
                ctx.fill();
                
                // Hareket
                particle.x += Math.cos(particle.angle) * particle.speed;
                particle.y += Math.sin(particle.angle) * particle.speed;
                
                // Sınırları kontrol et
                if(particle.x < 0) particle.x = width;
                if(particle.x > width) particle.x = 0;
                if(particle.y < 0) particle.y = height;
                if(particle.y > height) particle.y = 0;
            });
            
            // Partiküller arasında çizgi çiz
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.05)';
            ctx.lineWidth = 0.5;
            
            for(let i = 0; i < particles.length; i++) {
                for(let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const distance = Math.sqrt(dx * dx + dy * dy);
                    
                    if(distance < 100) {
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.stroke();
                    }
                }
            }
            
            requestAnimationFrame(drawFrame);
        }
        
        createParticles();
        drawFrame();
    }
    
    // Başarı modalı otomatik gösterme (PHP'den gelen formSuccess değişkenine göre)
    if (successModal && successModal.classList.contains('show')) {
        document.body.style.overflow = 'hidden';
    }
    
    // Animasyonlu scroll efekti
    const animatedElements = document.querySelectorAll('.featured-item, .timeline-item, .hackathon-card');
    
    function checkIfInView() {
        animatedElements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;
            
            if (elementTop < window.innerHeight - elementVisible) {
                element.classList.add('fade-in');
            }
        });
    }
    
    window.addEventListener('scroll', checkIfInView);
    checkIfInView(); // Sayfa yüklendiğinde gösterme kontrolü

    const modal = document.getElementById('applicationModal');
    const closeModalBtn = modal.querySelector('.close-modal');
    // Eğer bir tetikleyici butonunuz varsa (örneğin "Başvur" butonu)
    // const openModalBtn = document.getElementById('openApplicationModalBtn'); 

    // Modalı açan bir düğme varsa uncomment edin
    // if (openModalBtn) {
    //     openModalBtn.addEventListener('click', function() {
    //         modal.classList.add('show');
    //         document.body.style.overflow = 'hidden'; // Sayfanın kaymasını engelle
    //     });
    // }

    // Modalı kapatma işlevi
    function closeApplicationModal() {
        modal.classList.remove('show');
        document.body.style.overflow = ''; // Sayfa kaydırmayı geri aç
    }

    closeModalBtn.addEventListener('click', closeApplicationModal);

    // Modal dışına tıklayınca kapat
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            closeApplicationModal();
        }
    });

    // Dosya Yükleme Alanı Güncelleme
    const fileInputs = document.querySelectorAll('.file-input-hidden');
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const fileNameSpan = this.closest('.custom-file-input').querySelector('.file-name');
            if (this.files && this.files.length > 0) {
                fileNameSpan.textContent = this.files[0].name;
            } else {
                fileNameSpan.textContent = fileNameSpan.dataset.default;
            }
        });
    });

    // Başarı mesajı varsa modalı otomatik aç
    // PHP kodunuz 'show' sınıfını eklediği için bu kısım zaten çalışacaktır.
    // Yine de sayfa kaydırma sorununu çözmek için body overflow'u ekleyelim.
    if (modal.classList.contains('show')) {
        document.body.style.overflow = 'hidden';
    }

     // Dosya Yükleme Alanı Güncelleme ve Tıklama İşlevselliği
     const customFileInputs = document.querySelectorAll('.custom-file-input');

     customFileInputs.forEach(customInputDiv => {
         const fileInputHidden = customInputDiv.querySelector('.file-input-hidden');
         const fileLabel = customInputDiv.querySelector('.file-label');
         const fileNameSpan = customInputDiv.querySelector('.file-name');
 
         // 1. "Dosya Seç" butonuna tıklanınca gizli input'u tetikle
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
