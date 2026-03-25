<!-- Membership Section -->
<section class="membership-section">
    <!-- Background Image -->
    <div class="membership-background" style="background-image: url('{{ asset('images/membership-bg.jpg') }}');"></div>
    
    <!-- Overlay -->
    <div class="membership-overlay"></div>

    <!-- Content -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <!-- Title -->
                <h2 class="membership-title">{{ $membership['title'] }}</h2>
                
                <!-- Subtitle -->
                <p class="membership-subtitle">{{ $membership['subtitle'] }}</p>

                <!-- Passport Card -->
                <div class="passport-card">
                    <div class="passport-logo">
                        <div class="logo-placeholder">
                            <i class="bi bi-shield-fill-check"></i>
                        </div>
                    </div>
                    <h3 class="passport-title">PASSPORT<br>PERSIB</h3>
                </div>

                <!-- Price -->
                <div class="membership-price">
                    <span class="price-label">Dapatkan dengan</span>
                    <span class="price-value">{{ $membership['price'] }}</span>
                </div>

                <!-- CTA Button -->
                <a href="{{ $membership['buy_link'] }}" class="btn btn-membership">
                    Beli Passport Persib
                </a>

                <!-- Learn More Link -->
                <a href="{{ $membership['learn_more_link'] }}" class="learn-more-link">
                    Pelajari Lebih Lanjut <i class="bi bi-arrow-right"></i>
                </a>

                <!-- Benefits List -->
                <div class="benefits-list">
                    @foreach($membership['benefits'] as $benefit)
                    <div class="benefit-item">
                        <i class="bi bi-check-circle-fill benefit-icon"></i>
                        <span class="benefit-text">{{ $benefit }}</span>
                    </div>
                    @endforeach
                </div>

                <!-- Footer Link -->
                <a href="{{ $membership['learn_more_link'] }}" class="footer-learn-more">
                    PELAJARI LEBIH LANJUT <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>