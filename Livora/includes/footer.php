<?php
// =============================================
// footer.php — Global Footer
// =============================================
?>

<!-- ===== FOOTER ===== -->
<footer class="livora-footer mt-auto">
    <div class="footer-top">
        <div class="container">
            <div class="row g-4">
                <!-- Brand -->
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="brand-icon brand-icon-sm">
                            <i class="bi bi-house-heart-fill"></i>
                        </div>
                        <span class="brand-name text-white fs-4">Livora</span>
                    </div>
                    <p class="text-muted small mb-3">
                        India's trusted platform for finding roommates, hiring maids,
                        and discovering expert home cooks — all in one place.
                    </p>
                    <div class="social-links d-flex gap-2">
                        <a href="#" class="social-btn"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-btn"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="social-btn"><i class="bi bi-linkedin"></i></a>
                        <a href="#" class="social-btn"><i class="bi bi-facebook"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-3 col-6">
                    <h6 class="footer-heading">Services</h6>
                    <ul class="footer-links">
                        <li><a href="<?= $base ?>pages/roommate.php"><i class="bi bi-chevron-right"></i>Find Roommate</a></li>
                        <li><a href="<?= $base ?>pages/maid.php"><i class="bi bi-chevron-right"></i>Hire a Maid</a></li>
                        <li><a href="<?= $base ?>pages/cook.php"><i class="bi bi-chevron-right"></i>Find a Cook</a></li>
                        <li><a href="<?= $base ?>register.php"><i class="bi bi-chevron-right"></i>List Your Service</a></li>
                    </ul>
                </div>

                <!-- Company -->
                <div class="col-lg-2 col-md-3 col-6">
                    <h6 class="footer-heading">Company</h6>
                    <ul class="footer-links">
                        <li><a href="#"><i class="bi bi-chevron-right"></i>About Us</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i>How It Works</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i>Pricing</a></li>
                        <li><a href="#"><i class="bi bi-chevron-right"></i>Blog</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="col-lg-4 col-md-6">
                    <h6 class="footer-heading">Get in Touch</h6>
                    <div class="footer-contact">
                        <div class="d-flex align-items-start gap-2 mb-2">
                            <i class="bi bi-geo-alt text-primary mt-1"></i>
                            <span class="text-muted small">Koramangala, Bangalore, India – 560034</span>
                        </div>
                        <div class="d-flex align-items-start gap-2 mb-2">
                            <i class="bi bi-envelope text-primary mt-1"></i>
                            <span class="text-muted small">hello@livora.in</span>
                        </div>
                        <div class="d-flex align-items-start gap-2 mb-3">
                            <i class="bi bi-telephone text-primary mt-1"></i>
                            <span class="text-muted small">+91 98765 43210</span>
                        </div>
                    </div>
                    <!-- Newsletter -->
                    <div class="newsletter-box">
                        <div class="input-group input-group-sm">
                            <input type="email" class="form-control border-0 rounded-start-pill"
                                   placeholder="Subscribe to newsletter…">
                            <button class="btn btn-primary rounded-end-pill px-3">
                                <i class="bi bi-send"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <p class="mb-0 text-muted small">
                © <?= date('Y') ?> <strong>Livora</strong>. All rights reserved.
            </p>
            <div class="d-flex gap-3">
                <a href="#" class="text-muted small text-decoration-none">Privacy Policy</a>
                <a href="#" class="text-muted small text-decoration-none">Terms of Service</a>
                <a href="#" class="text-muted small text-decoration-none">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>
<!-- ===== END FOOTER ===== -->

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<!-- Custom JS -->
<script src="<?= $base ?>assets/js/main.js"></script>

<?= $extra_scripts ?? '' ?>

<script>
    // Init AOS
    AOS.init({ duration: 700, once: true, easing: 'ease-out-cubic' });
</script>
</body>
</html>
