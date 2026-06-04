<?php
session_start();
include("../database/config.php");
$success = "";
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = mysqli_real_escape_string($conn, trim($_POST["name"] ?? ""));
  $email = mysqli_real_escape_string($conn, trim($_POST["email"] ?? ""));
  $service = mysqli_real_escape_string($conn, trim($_POST["service"] ?? ""));
  $message = mysqli_real_escape_string($conn, trim($_POST["message"] ?? ""));
  $phone = mysqli_real_escape_string($conn, trim($_POST["phone"] ?? ""));
  if (!empty($name) && !empty($email) && !empty($service) && !empty($message)) {
    $full_msg = "Contact form - Service: $service, Name: $name, Email: $email, Phone: $phone, Message: $message";
    $query = "INSERT INTO customer_requests (city, skills) VALUES ('Contact Form', '$full_msg') ON DUPLICATE KEY UPDATE skills='$full_msg'";
    if (mysqli_query($conn, $query)) {
      $success = "Thank you $name! Your message has been sent successfully. We'll respond within 24 hours.";
    } else {
      $error = "Error sending message. Please try email: support@livora.in";
    }
  } else {
    $error = "Please fill all required fields.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livora - Contact Us | Get In Touch</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar">
        <a href="index.php" class="logo">Livora</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="../services/roomates.php">Roommates</a>
            <a href="../services/maids.php">Maids</a>
            <a href="../services/cooks.php">Cooks</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="../auth/login.php" class="btn-nav">Login</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Contact <span class="highlight">Us</span></h1>
            <p>Have questions? Need help? We&#39;re here to assist you 24/7</p>
            <div class="hero-buttons">
                <a href="#contact-form" class="btn btn-primary">Send Message</a>
                <a href="#contact-info" class="btn btn-secondary">Contact Info</a>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
<?php if($success): ?>
<div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: 500;">
  <i class="fas fa-check-circle" style="margin-right: 10px;"></i> <?php echo $success; ?>
</div>
<?php endif; ?>
<?php if($error): ?>
<div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: 500;">
  <i class="fas fa-exclamation-triangle" style="margin-right: 10px;"></i> <?php echo $error; ?>
</div>
<?php endif; ?>
<section class="container" id="contact-form">
        <div class="section-header">
            <h2>Send Us a <span class="highlight">Message</span></h2>
            <p>We typically respond within 24 hours</p>
        </div>
<form class="contact-form" method="post" action="">
            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone">
                </div>
                <div class="form-group">
                    <label for="service">Interested In *</label>
                    <select id="service" name="service" required>
                        <option value="">Select Service</option>
                        <option value="roommates">Roommates</option>
                        <option value="maids">Maids</option>
                        <option value="cooks">Cooks</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group full-width">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="6" required placeholder="Tell us how we can help you..."></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Send Message</button>
        </form>
    </section>

    <!-- Contact Info Section -->
    <section class="contact-info-section" id="contact-info">
        <div class="container">
            <div class="section-header">
                <h2>Contact <span class="highlight">Information</span></h2>
                <p>Multiple ways to get in touch with us</p>
            </div>
            <div class="contact-grid">
                <div class="contact-item">
                    <div class="contact-icon">📧</div>
                    <h3>Email Us</h3>
                    <p><a href="mailto:support@livora.in">support@livora.in</a></p>
                    <p><a href="mailto:partnership@livora.in">partnership@livora.in</a></p>
                    <p><a href="mailto:media@livora.in">media@livora.in</a></p>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">📞</div>
                    <h3>Phone</h3>
                    <p><strong>Customer Support:</strong><br>+91 98765 43210</p>
                    <p><strong>Mon-Sat: 9AM - 9PM</strong></p>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <h3>Visit Us</h3>
                    <p>Livora Technologies Pvt Ltd<br>SCO 123-124, Sector 17<br>Chandigarh 160017</p>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">💬</div>
                    <h3>Live Chat</h3>
                    <p>Chat with our support team<br>instantly on WhatsApp</p>
                    <p><a href="https://wa.me/919876543210" target="_blank">Start Chat →</a></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <div class="section-header">
                <h2>Our <span class="highlight">Offices</span></h2>
            </div>
            <div class="map-container">
                <!-- Google Maps Embed -->
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3470.123456789!2d76.7890123!3d30.7333146!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzDCsNDAnMDAuMSJOIDc2wrQ3JzMxLjkiRQ!5e0!3m2!1sen!2sin!4v1699123456789" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>

    <!-- Quick FAQ -->
    <section class="container">
        <div class="section-header">
            <h2>Quick <span class="highlight">Questions?</span></h2>
        </div>
        <div class="faq-container">
            <div class="faq-item">
                <div class="faq-question">How long does verification take?</div>
                <div class="faq-answer">Typically 24-48 hours. You can start browsing immediately after signup</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">Do you charge commission from providers?</div>
                <div class="faq-answer">No agency fees. Providers keep 100% of what customers pay them directly</div>
            </div>
            <div class="faq-item">
                <div class="faq-question">What documents are verified?</div>
                <div class="faq-answer">Aadhaar/PAN, address proof, police verification, reference checks, and video verification</div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Let&#39;s solve your home service needs together</h2>
            <p>We&#39;re excited to help you find the perfect roommate, maid, or cook</p>
            <div class="cta-buttons">
                <a href="../auth/register.php" class="btn btn-primary">Get Started Free</a>
                <a href="index.php" class="btn btn-secondary">Back to Home</a>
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
