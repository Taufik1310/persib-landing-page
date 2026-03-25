document.addEventListener('DOMContentLoaded', function() {
    
    const typewriterElement = document.getElementById('typewriter');
    
    if (!typewriterElement) {
        console.warn('Typewriter element not found');
        return;
    }

    // Array text yang akan ditampilkan bergantian
    const texts = [
        'PERSIB BANDUNG',
        'MAUNG BANDUNG',
        'PANGERAN BIRU'
    ];

    let textIndex = 0;        // Index text yang sedang aktif
    let charIndex = 0;        // Index karakter yang sedang diketik
    let isDeleting = false;   // Status: sedang mengetik atau menghapus
    let typingSpeed = 150;    // Kecepatan ketik (ms)

    function typeWriter() {
        const currentText = texts[textIndex];
        
        // Mode mengetik
        if (!isDeleting) {
            typewriterElement.textContent = currentText.substring(0, charIndex + 1);
            charIndex++;
            
            // Jika selesai mengetik semua karakter
            if (charIndex === currentText.length) {
                isDeleting = true;
                typingSpeed = 2000; // Pause 2 detik sebelum hapus
            } else {
                typingSpeed = 150; // Kecepatan ketik normal
            }
        }
        // Mode menghapus
        else {
            typewriterElement.textContent = currentText.substring(0, charIndex - 1);
            charIndex--;
            typingSpeed = 100; // Kecepatan hapus lebih cepat
            
            // Jika sudah selesai menghapus semua
            if (charIndex === 0) {
                isDeleting = false;
                textIndex = (textIndex + 1) % texts.length; // Pindah ke text berikutnya
                typingSpeed = 500; // Pause sebentar sebelum ketik text baru
            }
        }
        
        setTimeout(typeWriter, typingSpeed);
    }

    // Mulai efek typewriter
    typeWriter();
    
});