// File: components/footer.php
// School Website Footer

<?php
/**
 * Footer Component
 * Displays the main footer with quick links, contact info, and social media
 * This file should be included at the bottom of every page
 */
?>
    </main><!-- End Main Content -->
    
    <!-- Back to Top Button -->
    <button id="backToTopBtn" class="btn btn-primary" style="position: fixed; bottom: 30px; right: 30px; z-index: 999; display: none; width: 50px; height: 50px; padding: 0; border-radius: 50%; display: none;" aria-label="Back to top">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    <!-- Footer -->
    <footer role="contentinfo">
        <div class="footer-content">
            <!-- About Section -->
            <div class="footer-section">
                <h3>About St. Lawrence</h3>
                <p>Committed to providing quality education and developing well-rounded individuals with strong academic, moral, and social values.</p>
                <p><strong>Motto:</strong> Excellence in Education, Character in Life</p>
            </div>
            
            <!-- Quick Links -->
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="<?php echo SITE_URL; ?>index.php">Home</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/about.php">About Us</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/academics.php">Academics</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/admissions.php">Admissions</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/news.php">News & Events</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/gallery.php">Gallery</a></li>
                    <li><a href="<?php echo SITE_URL; ?>pages/contact.php">Contact Us</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="footer-section">
                <h3>Contact Information</h3>
                <p>
                    <i class="fas fa-map-marker-alt"></i>
                    <strong>Address:</strong><br>
                    Sonde, Namugongo<br>
                    Uganda
                </p>
                <p>
                    <i class="fas fa-phone"></i>
                    <strong>Phone:</strong><br>
                    +256-XXX-XXX-XXX
                </p>
                <p>
                    <i class="fas fa-envelope"></i>
                    <strong>Email:</strong><br>
                    <a href="mailto:info@stlawrence.edu.ug">info@stlawrence.edu.ug</a>
                </p>
                <p>
                    <i class="fas fa-clock"></i>
                    <strong>Hours:</strong><br>
                    Mon - Fri: 8:00 AM - 4:00 PM<br>
                    Sat - Sun: Closed
                </p>
            </div>
            
            <!-- Newsletter Subscription -->
            <div class="footer-section">
                <h3>Newsletter</h3>
                <p>Subscribe to get updates about school news and events.</p>
                <form id="newsletterForm" method="POST" action="<?php echo SITE_URL; ?>api/newsletter.php">
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Your email address" required aria-label="Email address">
                    </div>
                    <button type="submit" class="btn btn-secondary btn-small btn-block">Subscribe</button>
                </form>
                <div id="newsletterMessage" style="margin-top: 10px; font-size: 0.9em;"></div>
                
                <!-- Social Media Links -->
                <h4 style="margin-top: 20px; margin-bottom: 10px; color: var(--cream);">Follow Us</h4>
                <div class="social-links">
                    <a href="https://facebook.com/stlawrence" title="Facebook" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/stlawrence" title="Twitter" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://instagram.com/stlawrence" title="Instagram" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://youtube.com/stlawrence" title="YouTube" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> St. Lawrence Secondary School. All rights reserved.</p>
            <p>
                <a href="<?php echo SITE_URL; ?>pages/privacy.php">Privacy Policy</a> | 
                <a href="<?php echo SITE_URL; ?>pages/terms.php">Terms of Service</a>
            </p>
        </div>
    </footer>
    
    <!-- JavaScript Files -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="<?php echo SITE_URL; ?>js/utility.js"></script>
    <script src="<?php echo SITE_URL; ?>js/main.js"></script>
    <script src="<?php echo SITE_URL; ?>js/navigation.js"></script>
    <script src="<?php echo SITE_URL; ?>js/forms.js"></script>
    
    <!-- Google Analytics (Add your tracking ID) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-XXXXXXXXX-X"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'UA-XXXXXXXXX-X');
    </script>
</body>
</html>
