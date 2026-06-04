<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livora - About Us | Trusted Home Services Platform</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>

    <!-- Navigation -->
<?php include "../frontend/navbar.php"; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>About <span class="highlight">Livora</span></h1>
            <p>India's most trusted platform connecting people with reliable home services - Roommates, Maids &amp; Cooks</p>
            <div class="hero-buttons">
                <a href="../auth/register.php" class="btn btn-primary">Join Now</a>
                <a href="#our-story" class="btn btn-secondary">Our Story</a>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="container" id="our-story">
        <div class="section-header">
            <h2>Our <span class="highlight">Story</span></h2>
            <p>From a simple idea to India&#39;s leading home services platform</p>
        </div>
        <div class="story-grid">
            <div class="story-content">
                <h3>Started in 2023</h3>
                <p>Livora was founded by a group of young professionals who struggled to find reliable roommates, maids, and cooks in metro cities. Tired of unreliable agents and unverified listings, we decided to build a platform that puts trust and transparency first.</p>
                <p>Today, we serve 500+ cities across India and have helped 15,000+ users find their perfect home service match. Our mission is simple: Make home services accessible, safe, and hassle-free for every Indian household.</p>
            </div>
            <div class="story-stats">
                <div class="stat-item">
                    <div class="stat-number">2023</div>
                    <div class="stat-label">Founded</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Cities</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">15K+</div>
                    <div class="stat-label">Happy Users</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="container">
        <div class="section-header">
            <h2>Why <span class="highlight">Choose Livora?</span></h2>
            <p>What makes us different from traditional service providers</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">✓</div>
                <h3>100% Verified Profiles</h3>
                <p>Every user goes through strict verification - Government ID, address proof, background checks, and reference verification</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">✓</div>
                <h3>No Hidden Charges</h3>
                <p>Free basic membership. Transparent pricing. No agency commissions. Pay service providers directly</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">✓</div>
                <h3>24/7 Support</h3>
                <p>Our dedicated support team is available round the clock to help you with any issues or concerns</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">✓</div>
                <h3>7-Day Guarantee</h3>
                <p>Not satisfied? Get full replacement within 7 days. No questions asked</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">✓</div>
                <h3>Mobile App Coming Soon</h3>
                <p>Get instant notifications and chat on the go with our upcoming Android &amp; iOS apps</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">✓</div>
                <h3>Secure Payments</h3>
                <p>Safe payment gateway with escrow service. Money held until both parties are satisfied</p>
            </div>
        </div>
    </section>

    <!-- Our Team -->
    <section class="team-section">
        <div class="container">
            <div class="section-header">
                <h2>Meet Our <span class="highlight">Team</span></h2>
                <p>The people behind Livora</p>
            </div>
            <div class="team-grid">
                <div class="team-member">
                    <div class="team-avatar">HS</div>
                    <h3>Harmaandeep Singh</h3>
                    <p>Founder &amp; CEO</p>
                    <p>10+ years in tech startups. Passionate about solving everyday problems for Indians</p>
                </div>
                <div class="team-member">
                    <div class="team-avatar">KS</div>
                    <h3>Kavya Joshi</h3>
                    <p>Co-founder &amp; COO</p>
                    <p>Background verification expert. Previously worked with top security agencies</p>
                </div>
                <div class="team-member">
                    <div class="team-avatar">AS</div>
                    <h3>Akash Som</h3>
                    <p>CTO</p>
                    <p>Full-stack developer with 8 years experience building scalable platforms</p>
                </div>
                <div class="team-member">
                    <div class="team-avatar">VS</div>
                    <h3>Vedansh Soam</h3>
                    <p>Head of Operations</p>
                    <p>Manages our 50+ member support team across 10 regional offices</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Vision -->
    <section class="mission-section">
        <div class="container">
            <div class="mission-grid">
                <div class="mission-card">
                    <h3>Our Mission</h3>
                    <p>To create a safer, more transparent marketplace for home services that empowers both service seekers and providers with technology</p>
                </div>
                <div class="mission-card">
                    <h3>Our Vision</h3>
                    <p>A world where every household has access to verified, reliable home services with just a click</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Ready to experience hassle-free home services?</h2>
            <p>Join 15,000+ happy customers who trust Livora</p>
            <div class="cta-buttons">
                <a href="../auth/register.php" class="btn btn-primary">Create Free Account</a>
                <a href="contact.php" class="btn btn-secondary">Contact Us</a>
            </div>
        </div>
    </section>

    <!-- Footer (same as index.php) -->
    <footer class="footer">
        <div class="footer-grid">
            <div class="footer-col">
                <h3>Livora</h3>
                <p>Your trusted platform for finding roommates, maids, and cooks. We are committed to making home services accessible and reliable for everyone.</p>
                <div class="footer-social">
                    <a href="#" class="social-icon">Facebook</a>
                    <a href="#" class="social-icon">Instagram</a>
                    <a href="#" class="social-icon">Twitter</a>
                    <a href="#" class="social-icon">LinkedIn</a>
                </div>
            </div>
            
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="../services/roomates.php">Find Roommates</a></li>
                    <li><a href="../services/maids.php">Find Maids</a></li>
                    <li><a href="../services/cooks.php">Find Cooks</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>For Providers</h3>
                <ul class="footer-links">
                    <li><a href="../auth/register.php">List Your Service</a></li>
                    <li><a href="../user/dashboard.php">Provider Dashboard</a></li>
                    <li><a href="#">Success Stories</a></li>
                    <li><a href="#">Provider Guidelines</a></li>
                    <li><a href="#">Earnings Info</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Support</h3>
                <ul class="footer-links">
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Safety Tips</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Refund Policy</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2026 Livora Platform. All rights reserved. Made with ❤️ in India</p>
        </div>
    </footer>

</body>
</html>
