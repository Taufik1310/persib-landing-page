<!-- Hero Carousel Section -->
<section id="heroCarousel" class="carousel slide hero-section" data-bs-ride="carousel">
    <!-- Indicators -->
    <div class="carousel-indicators">
        @foreach($heroSlides as $index => $slide)
        <button type="button" 
                data-bs-target="#heroCarousel" 
                data-bs-slide-to="{{ $index }}" 
                class="{{ $index === 0 ? 'active' : '' }}"
                aria-current="{{ $index === 0 ? 'true' : 'false' }}" 
                aria-label="Slide {{ $index + 1 }}">
        </button>
        @endforeach
    </div>

    <!-- Carousel Items -->
    <div class="carousel-inner">
        @foreach($heroSlides as $index => $slide)
        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
            <!-- Background Image -->
            <div class="hero-background" style="background-image: url('{{ $slide['image'] }}');"></div>
            
            <!-- Overlay -->
            <div class="hero-overlay"></div>
            
            <!-- Content -->
            <div class="hero-content">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8">
                            <!-- Badge -->
                            <span class="hero-badge">{{ $slide['category'] }}</span>
                            
                            <!-- Title -->
                            <h1 class="hero-title">{{ $slide['title'] }}</h1>
                            
                            <!-- Description -->
                            <p class="hero-description">{{ $slide['description'] }}</p>
                            
                            <!-- Meta Info -->
                            <div class="hero-meta">
                                <i class="bi bi-clock"></i>
                                <span>{{ $slide['date'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Navigation Arrows -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>

    <!-- Bottom Button -->
    <div class="hero-bottom-btn">
        <a href="/berita" class="btn btn-all-news">
            Semua Berita
            <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</section>