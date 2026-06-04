<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
if (session_status() === PHP_SESSION_NONE) session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livora - Find Trusted Roommates, Maids & Cooks</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>

    <!-- Navigation -->
<nav class="navbar">
        <?php include "navbar.php"; ?>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Find Trusted Home Services<br>in Your City</h1>
            <p>Connect with verified roommates, professional maids, and experienced cooks. Your perfect home solution starts here.</p>
            <div class="hero-buttons">
                <a href="../auth/register.php" class="btn btn-primary">Get Started Free</a>
                <a href="#how-it-works" class="btn btn-secondary">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">15,000+</div>
                    <div class="stat-label">Verified Users</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">8,500+</div>
                    <div class="stat-label">Successful Matches</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Cities Covered</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Satisfaction Rate</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="container">
        <div class="section-header">
            <h2>Our <span class="highlight">Services</span></h2>
            <p>Comprehensive home services tailored to your needs</p>
        </div>
        
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon"> Roommates</div>
                <h3>Roommate Finder</h3>
                <p>Find the perfect roommate matching your lifestyle, budget, and preferences. We verify all profiles for your safety.</p>
                <ul class="service-features">
                    <li>Verified profiles</li>
                    <li>Budget matching</li>

                    <li>City-wide coverage</li>
                    <li>Instant notifications</li>
                </ul>
                <a href="../services/roomates.php" class="btn btn-primary">Explore Roommates</a>
            </div>

            <div class="service-card">
                <div class="service-icon">Maids</div>
                <h3>Professional Maids</h3>
                <p>Hire trusted house helps for daily cleaning, cooking assistance, and household management. Background verified.</p>
                <ul class="service-features">
                    <li>Background verified</li>
                    <li>Part-time and Full-time</li>
                    <li>Experience levels</li>
                    <li>Skill matching</li>
                    <li>Replacement guarantee</li>
                </ul>
                <a href="../services/maids.php" class="btn btn-primary">Find Maids</a>
            </div>

            <div class="service-card">
                <div class="service-icon">Cooks</div>
                <h3>Expert Cooks</h3>
                <p>Find experienced home cooks who can prepare healthy, delicious meals. From Indian to Continental cuisines.</p>
                <ul class="service-features">
                    <li>Verified cooks</li>
                    <li>Multi-cuisine expertise</li>
                    <li>Vegetarian and Non-veg</li>
                    <li>Monthly and Daily basis</li>
                    <li>Trial available</li>
                </ul>
                <a href="../services/cooks.php" class="btn btn-primary">Hire Cooks</a>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="container" id="how-it-works">
        <div class="section-header">
            <h2>How <span class="highlight">Livora</span> Works</h2>
            <p>Simple steps to find your perfect match</p>
        </div>
        
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>Create Your Profile</h3>
                <p>Sign up and create your detailed profile mentioning your requirements, budget, location, and preferences.</p>
            </div>
            
            <div class="step-card">
                <div class="step-number">2</div>
                <h3>Search and Filter</h3>
                <p>Browse through thousands of verified listings. Use advanced filters to find exactly what you are looking for.</p>
            </div>
            
            <div class="step-card">
                <div class="step-number">3</div>
                <h3>Connect and Chat</h3>
                <p>Use our built-in chat system to communicate with potential matches. Ask questions and discuss details.</p>
            </div>
            
            <div class="step-card">
                <div class="step-number">4</div>
                <h3>Meet and Finalize</h3>
                <p>Meet in person, verify details, and finalize the arrangement. Enjoy your new home solution!</p>
            </div>
        </div>
    </section>

    <!-- Featured Listings -->
    <section class="container">
        <div class="section-header">
            <h2>Featured <span class="highlight">Listings</span></h2>
            <p>Handpicked verified profiles for you</p>
        </div>
        
        <div class="listings-grid">
            <div class="listing-card">
                <div class="listing-image">
                    <span class="listing-badge premium">Premium</span>
                    <img src="../Images/roommate.jpg" alt="Roommate">
                </div>
                <div class="listing-content">
                    <h3 class="listing-title">Rahul Sharma</h3>
                    <p class="listing-location">Delhi, Sector 15</p>
                    <div class="listing-details">
                        <div class="detail-item">8000/month</div>
                        <div class="detail-item">Male, 25 yrs</div>
                        <div class="detail-item">2BHK Available</div>
                        <div class="detail-item">Available Now</div>
                    </div>
                    <div class="listing-rating">
                        <span class="stars">5 Stars</span>
                        <span class="rating-count">(24 reviews)</span>
                    </div>
                    <div class="listing-actions">
                        <a href="#" class="btn btn-primary">View Profile</a>
                        <a href="#" class="btn btn-secondary">Chat</a>
                    </div>
                </div>
            </div>

            <div class="listing-card">
                <div class="listing-image">
                    <img src="../Images/roommate.jpg" alt="Roommate">
                </div>
                <div class="listing-content">
                    <h3 class="listing-title">Priya Singh</h3>
                    <p class="listing-location">Chandigarh, Sector 22</p>
                    <div class="listing-details">
                        <div class="detail-item">9500/month</div>
                        <div class="detail-item">Female, 23 yrs</div>
                        <div class="detail-item">3BHK Available</div>
                        <div class="detail-item">From Jan 2026</div>
                    </div>
                    <div class="listing-rating">
                        <span class="stars">4 Stars</span>
                        <span class="rating-count">(18 reviews)</span>
                    </div>
                    <div class="listing-actions">
                        <a href="#" class="btn btn-primary">View Profile</a>
                        <a href="#" class="btn btn-secondary">Chat</a>
                    </div>
                </div>
            </div>

            <div class="listing-card">
                <div class="listing-image">
                    <span class="listing-badge">Top Rated</span>
                    <img src="../Images/maid.jpg" alt="Maid">
                </div>
                <div class="listing-content">
                    <h3 class="listing-title">Sita Devi</h3>
                    <p class="listing-location">Chandigarh</p>
                    <div class="listing-details">
                        <div class="detail-item">5 Years Exp.</div>
                        <div class="detail-item">Full-time</div>
                        <div class="detail-item">Cooking + Cleaning</div>
                        <div class="detail-item">Hindi, Punjabi</div>
                    </div>
                    <div class="listing-rating">
                        <span class="stars">5 Stars</span>
                        <span class="rating-count">(42 reviews)</span>
                    </div>
                    <div class="listing-actions">
                        <a href="#" class="btn btn-primary">View Profile</a>
                        <a href="#" class="btn btn-secondary">Chat</a>
                    </div>
                </div>
            </div>

            <div class="listing-card">
                <div class="listing-image">
                    <img src="../Images/maid.jpg" alt="Maid">
                </div>
                <div class="listing-content">
                    <h3 class="listing-title">Kamla Bai</h3>
                    <p class="listing-location">Delhi, Narela</p>
                    <div class="listing-details">
                        <div class="detail-item">3 Years Exp.</div>
                        <div class="detail-item">Part-time</div>
                        <div class="detail-item">Cleaning Specialist</div>
                        <div class="detail-item">Hindi</div>
                    </div>
                    <div class="listing-rating">
                        <span class="stars">4 Stars</span>
                        <span class="rating-count">(15 reviews)</span>
                    </div>
                    <div class="listing-actions">
                        <a href="#" class="btn btn-primary">View Profile</a>
                        <a href="#" class="btn btn-secondary">Chat</a>
                    </div>
                </div>
            </div>

            <div class="listing-card">
                <div class="listing-image">
                    <span class="listing-badge premium">Premium</span>
                    <img src="../Images/cook.jpg" alt="Cook">
                </div>
                <div class="listing-content">
                    <h3 class="listing-title">Anita Verma</h3>
                    <p class="listing-location">Mohali, Sector 70</p>
                    <div class="listing-details">
                        <div class="detail-item">8 Years Exp.</div>
                        <div class="detail-item">6000/month</div>
                        <div class="detail-item">North Indian</div>
                        <div class="detail-item">Veg/Non-veg</div>
                    </div>
                    <div class="listing-rating">
                        <span class="stars">5 Stars</span>
                        <span class="rating-count">(56 reviews)</span>
                    </div>
                    <div class="listing-actions">
                        <a href="#" class="btn btn-primary">View Profile</a>
                        <a href="#" class="btn btn-secondary">Chat</a>
                    </div>
                </div>
            </div>

            <div class="listing-card">
                <div class="listing-image">
                    <img src="../Images/cook.jpg" alt="Cook">
                </div>
                <div class="listing-content">
                    <h3 class="listing-title">Meena Sharma</h3>
                    <p class="listing-location">Delhi, Dwarka</p>
                    <div class="listing-details">
                        <div class="detail-item">6 Years Exp.</div>
                        <div class="detail-item">7000/month</div>
                        <div class="detail-item">South Indian</div>
                        <div class="detail-item">Vegetarian</div>
                    </div>
                    <div class="listing-rating">
                        <span class="stars">4 Stars</span>
                        <span class="rating-count">(31 reviews)</span>
                    </div>
                    <div class="listing-actions">
                        <a href="#" class="btn btn-primary">View Profile</a>
                        <a href="#" class="btn btn-secondary">Chat</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-header">
                <h2>What Our <span class="highlight">Users Say</span></h2>
                <p>Real stories from satisfied customers</p>
            </div>
            
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <p class="testimonial-text">Found an amazing roommate within just 3 days! The verification process gave me peace of mind. Highly recommend Livora to anyone looking for a reliable flatmate.</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">A</div>
                        <div class="author-info">
                            <h4>Arjun Kapoor</h4>
                            <p>Found Roommate in Delhi</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <p class="testimonial-text">Hired a cook through Livora and could not be happier. She cooks delicious meals and is very punctual. The trial option was really helpful.</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">S</div>
                        <div class="author-info">
                            <h4>Sunita Reddy</h4>
                            <p>Hired Cook in Hyderabad</p>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <p class="testimonial-text">The platform made it so easy to find a trusted maid. Background verification is thorough. My helper has been with us for 8 months now!</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">R</div>
                        <div class="author-info">
                            <h4>Rajesh Kumar</h4>
                            <p>Hired Maid in Bangalore</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="section-header">
                <h2>Frequently Asked <span class="highlight">Questions</span></h2>
                <p>Got questions? We have got answers!</p>
            </div>
            
            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">How does Livora verify its users?</div>
                    <div class="faq-answer">We perform thorough background checks including identity verification, address verification, and previous employment history. All verified users get a blue tick badge on their profiles.</div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">Is there any fee to use Livora?</div>
                    <div class="faq-answer">Basic membership is completely free! You can search listings, view profiles, and chat with users. We also offer premium plans with additional features like verified badges, priority listing, and more.</div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">What if I am not satisfied with the service?</div>
                    <div class="faq-answer">We offer a 7-day replacement guarantee for maids and cooks. If you are not happy with your match, contact our support team and we will help you find a better alternative </div>
                
                <div class="faq-item">
<div class="
               ="faq-question">How do I report inappropriate behavior?</div>
                    <div class="faq-answer">You can report any user directly through the chat interface or contact our 24/7 support team. We take all reports seriously and take action within 24 hours.</div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">Can I hire services for my parents remotely?</div>
                    <div class="faq-answer">Absolutely! Many users hire help for their elderly parents living in different cities. You can manage everything remotely and our team will help coordinate the initial meeting.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Find Your Perfect Match?</h2>
            <p>Join thousands of happy users who found their ideal roommate, maid, or cook through Livora.</p>
            <div class="cta-buttons">
                <a href="../auth/register.php" class="btn btn-primary">Create Free Account</a>
                <a href="about.php" class="btn btn-secondary">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Admin Quick Access -->
    <div style="position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
        <a href="../admin/admin_login.php" style="display: inline-flex; align-items: center; background: linear-gradient(135deg, #9c27b0, #7b1fa2); color: white; padding: 15px; border-radius: 50px; font-weight: 600; box-shadow: 0 8px 25px rgba(156, 39, 176, 0.4); text-decoration: none; font-size: 16px;" title="Admin Panel - admin@livora.com / admin123">
            ⚙️ Admin Panel
        </a>
    </div>

    <!-- Footer -->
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
            <p>2026 Livora Platform. All rights reserved. Made with love in India</p>
        </div>
    </footer>

</body>
</html>
