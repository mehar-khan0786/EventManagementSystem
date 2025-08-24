<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">


    
</head>

<body>
    <!-- Navigation -->
 <?php
  include("navbar.php");
 ?>


    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container" data-aos="fade-up">
            <div class="hero-content" >
                <h1 >Plan & Manage Events <span class="highlight">Effortlessly</span></h1>
                <p>The ultimate platform for students and organizers to create, manage, and participate in events.
                    Streamline your event planning process with our intuitive tools.</p>
                <a href="signup/signup.php" class="cta-btn" data-aos="fade-up">Get Started</a>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose">
        <div class="container" data-aos="fade-up">
            <h2 class="section-title">Why Choose Us?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <span class="feature-icon">✅</span>
                    <h3>Easy Registration</h3>
                    <p>Simple, intuitive registration process for both organizers and attendees. Get started in minutes,
                        not hours.</p>
                </div>

                <div class="feature-card">
                    <span class="feature-icon">🔔</span>
                    <h3>Real-time Updates</h3>
                    <p>Instant notifications and updates keep everyone informed about changes, ensuring smooth event
                        coordination.</p>
                </div>

                <div class="feature-card">
                    <span class="feature-icon">⚙️</span>
                    <h3>Admin Control</h3>
                    <p>Comprehensive admin panel with full control over event management, attendee tracking, and
                        analytics.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
<section class="testimonials">
   <div class="container" data-aos="fade-up">
    <h2 class="section-title">What Our Users Say</h2>
    <div class="testimonials-grid">

      <!-- Testimonial 1 -->
      <div class="testimonial-card">
        <div class="testimonial-header">
          <div class="author-avatar">
            <img src="https://th.bing.com/th/id/OIP.ClLUZNVVfPNB_htluvawYgHaFk?w=239&h=180&c=7&r=0&o=5&dpr=1.3&pid=1.7" alt="Rohit Kumar" />
          </div>
          <div class="author-info">
            <h4>Rohit Kumar</h4>
            <p>Student Council President</p>
          </div>
        </div>
        <div class="testimonial-content">
          <p>"This platform made organizing our annual festival so much easier. The real-time updates kept everyone informed and engaged!"</p>
        </div>
        <div class="stars">★★★★★</div>
      </div>

      <!-- Testimonial 2 -->
      <div class="testimonial-card">
        <div class="testimonial-header">
          <div class="author-avatar">
            <img src="https://th.bing.com/th/id/OIP.aIOOuiuOsYMqeJulE0zBjAHaE7?w=257&h=180&c=7&r=0&o=5&dpr=1.3&pid=1.7" alt="Monika" />
          </div>
          <div class="author-info">
            <h4>Monika jha</h4>
            <p>Event Coordinator</p>
          </div>
        </div>
        <div class="testimonial-content">
          <p>"The admin control features are fantastic. I can manage multiple events simultaneously without any hassle."</p>
        </div>
        <div class="stars">★★★★★</div>
      </div>

      <!-- Testimonial 3 -->
      <div class="testimonial-card">
        <div class="testimonial-header">
          <div class="author-avatar">
            <img src="https://th.bing.com/th/id/OIP.fLvJJLqpUbr6z-Vv4TW5_wHaFj?w=238&h=180&c=7&r=0&o=5&dpr=1.3&pid=1.7" alt="Laksh" />
          </div>
          <div class="author-info">
            <h4>Laksh Kumar</h4>
            <p>Club Organizer</p>
          </div>
        </div>
        <div class="testimonial-content">
          <p>"Easy registration process and great communication tools. Our event attendance increased by 40%!"</p>
        </div>
        <div class="stars">★★★★★</div>
      </div>

    </div>
    </div>
</section>


    <!-- Contact Section -->
    <section class="contact">
        <div class="container" data-aos="fade-up">
            <h2 class="section-title">Get In Touch</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Contact Information</h3>
                    <div class="contact-details">
                        <div class="contact-item email">eventproweb@gmail.com</div>
                        <div class="contact-item phone">+91 9877629493</div>
                    </div>
                </div>

                <form class="contact-form">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" required></textarea>
                    </div>

                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-text">
                    <p id="footer-para">&copy; 2024 EventPro. All rights reserved.</p>
                </div>
                <div class="footer-links">
                    <a href="#" class="social-link facebook" title="Facebook">Facebook</a>
                    <a href="#" class="social-link twitter" title="Twitter">Twitter</a>
                    <a href="#" class="social-link instagram" title="Instagram">Instagram</a>
                    <a href="#" class="social-link linkedin" title="LinkedIn">LinkedIn</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="app.js"></script>


</body>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init(
    {
      duration:"1000"
    }
  );
</script>
</html>