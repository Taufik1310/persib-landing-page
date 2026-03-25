document.addEventListener('DOMContentLoaded', function() {
    
    const countdownTimer = document.getElementById('matchCountdown');
    
    if (!countdownTimer) {
        console.warn('Countdown timer element not found');
        return;
    }

    // Ambil tanggal pertandingan dari data attribute
    const matchDateStr = countdownTimer.dataset.matchDate;
    
    if (!matchDateStr) {
        console.error('Match date not provided in data-match-date attribute');
        return;
    }

    // Parse tanggal pertandingan
    const matchDate = new Date(matchDateStr);
    
    console.log('Next match:', matchDateStr);
    console.log('Parsed date:', matchDate);

    // Element countdown
    const elements = {
        days: document.getElementById('days'),
        hours: document.getElementById('hours'),
        minutes: document.getElementById('minutes'),
        seconds: document.getElementById('seconds')
    };

    // Validasi semua element ada
    if (!elements.days || !elements.hours || !elements.minutes || !elements.seconds) {
        console.error('Countdown elements not found');
        return;
    }

    /**
     * Update countdown display
     */
    function updateCountdown() {
        const now = new Date();
        const distance = matchDate - now;

        // Jika pertandingan sudah lewat
        if (distance < 0) {
            elements.days.textContent = '00';
            elements.hours.textContent = '00';
            elements.minutes.textContent = '00';
            elements.seconds.textContent = '00';
            
            // Hentikan interval
            clearInterval(countdownInterval);
            console.log('Match has passed');
            return;
        }

        // Hitung waktu tersisa
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // Update display dengan zero padding
        const oldSeconds = elements.seconds.textContent;
        
        elements.days.textContent = String(days).padStart(2, '0');
        elements.hours.textContent = String(hours).padStart(2, '0');
        elements.minutes.textContent = String(minutes).padStart(2, '0');
        elements.seconds.textContent = String(seconds).padStart(2, '0');

        // Animasi flip pada detik yang berubah
        if (oldSeconds !== elements.seconds.textContent) {
            elements.seconds.style.animation = 'none';
            setTimeout(() => {
                elements.seconds.style.animation = 'flipDigit 0.6s ease';
            }, 10);
        }

        // Log setiap 10 detik untuk debug
        if (seconds % 10 === 0) {
            console.log(`Countdown: ${days}d ${hours}h ${minutes}m ${seconds}s`);
        }
    }

    // Jalankan pertama kali
    updateCountdown();

    // Update setiap 1 detik
    const countdownInterval = setInterval(updateCountdown, 1000);

    console.log('✅ Match countdown timer initialized and running');
});

// CSS Animation untuk flip digit
if (!document.getElementById('countdown-animations')) {
    const style = document.createElement('style');
    style.id = 'countdown-animations';
    style.textContent = `
        @keyframes flipDigit {
            0% {
                transform: rotateX(0deg);
            }
            50% {
                transform: rotateX(90deg);
            }
            100% {
                transform: rotateX(0deg);
            }
        }

        .countdown-value {
            display: inline-block;
            transform-style: preserve-3d;
        }
    `;
    document.head.appendChild(style);
}