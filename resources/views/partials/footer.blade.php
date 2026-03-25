<footer class="footer-persib">
    <div class="container">
        <!-- Top Section dengan 3 Kolom -->
        <div class="footer-top">
            <div class="row align-items-center">
                <!-- Kolom 1: Logo & Email -->
                <div class="col-lg-4">
                    <div class="footer-section">
                        <div class="d-flex align-items-center justify-content-center justify-content-lg-start">
                            <!-- Logo -->
                            <a class="navbar-brand" href="/">
                                <img src="{{ asset('images/persib-logo.png') }}" alt="Persib Bandung" height="80">
                            </a>
                            <div class="footer-divider"></div>
                            <div class="footer-contact">
                                <h6 class="footer-label">EMAIL</h6>
                                <a href="mailto:info@persib.co.id" class="footer-email">info@persib.co.id</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom 2: Media Sosial -->
                <div class="col-lg-4">
                    <div class="footer-section text-center">
                        <div class="footer-social-wrapper">
                            <div class="footer-divider-left d-none d-lg-block"></div>
                            <div class="footer-social">
                                <h6 class="footer-label">MEDIA SOSIAL</h6>
                                <div class="social-icons">
                                    <a href="#" target="_blank" class="social-icon">
                                        <i class="bi bi-facebook"></i>
                                    </a>
                                    <a href="#" target="_blank" class="social-icon">
                                        <i class="bi bi-instagram"></i>
                                    </a>
                                    <a href="#" target="_blank" class="social-icon">
                                        <i class="bi bi-twitter-x"></i>
                                    </a>
                                    <a href="#" target="_blank" class="social-icon">
                                        <i class="bi bi-linkedin"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="footer-divider-right d-none d-lg-block"></div>
                        </div>
                    </div>
                </div>

                <!-- Kolom 3: Download Aplikasi -->
                <div class="col-lg-4">
                    <div class="footer-section">
                        <h6 class="footer-label text-center text-lg-end">UNDUH APLIKASI</h6>
                        <div class="app-buttons">
                            <a href="#" class="btn-app-store">
                                <i class="bi bi-apple"></i>
                                <div>
                                    <small>Download on the</small>
                                    <strong>App Store</strong>
                                </div>
                            </a>
                            <a href="#" class="btn-app-store">
                                <i class="bi bi-google-play"></i>
                                <div>
                                    <small>GET IT ON</small>
                                    <strong>Google Play</strong>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Section: TYPEWRITER EFFECT -->
        <div class="footer-bottom">
            <h1 class="footer-slogan">
                <span id="typewriter"></span>
                <span class="typewriter-cursor">|</span>
            </h1>
        </div>

        <!-- Copyright -->
        <div class="footer-copyright">
            <p class="mb-0">&copy; {{ date('Y') }} Persib Bandung. All Rights Reserved.</p>
        </div>
    </div>
</footer>