// File: pages/contact.php
// St. Lawrence School Website - Contact Us Page

<?php
require_once '../config.php';

$page_title = 'Contact Us - St. Lawrence Secondary School';

include '../components/header.php';
?>

<!-- Page Header -->
<section style="background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%); color: var(--cream); padding: 3rem 0;">
    <div class="container">
        <h1 style="color: var(--cream); margin-bottom: 0.5rem;">Contact Us</h1>
        <p style="font-size: 1.1rem; opacity: 0.95;">Get In Touch With Us</p>
    </div>
</section>

<!-- Breadcrumb Navigation -->
<div class="container" style="padding: 1.5rem 0;">
    <div class="breadcrumb">
        <a href="<?php echo SITE_URL; ?>index.php">Home</a>
        <span class="separator">›</span>
        <span class="current">Contact Us</span>
    </div>
</div>

<!-- Main Contact Section -->
<section class="section container-lg">
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem; align-items: start;">
        <!-- Contact Form -->
        <div>
            <h2 style="margin-bottom: 2rem;">Send Us a Message</h2>
            
            <form id="contactForm" method="POST" enctype="multipart/form-data" style="background-color: var(--background); padding: 2rem; border-radius: 8px; box-shadow: var(--shadow-sm);">
                <div class="form-group">
                    <label for="contact_name">Full Name *</label>
                    <input type="text" id="contact_name" name="name" required placeholder="Your full name">
                </div>
                
                <div class="form-group">
                    <label for="contact_email">Email Address *</label>
                    <input type="email" id="contact_email" name="email" required placeholder="your.email@example.com">
                </div>
                
                <div class="form-group">
                    <label for="contact_phone">Phone Number</label>
                    <input type="tel" id="contact_phone" name="phone" placeholder="+256-XXX-XXX-XXX">
                </div>
                
                <div class="form-group">
                    <label for="contact_category">Category *</label>
                    <select id="contact_category" name="category" required>
                        <option value="">Select a category</option>
                        <option value="admissions">Admissions Inquiry</option>
                        <option value="academics">Academic Questions</option>
                        <option value="facilities">Facilities & Accommodation</option>
                        <option value="billing">Billing & Fees</option>
                        <option value="feedback">Feedback</option>
                        <option value="employment">Employment Opportunities</option>
                        <option value="general">General Inquiry</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="contact_subject">Subject *</label>
                    <input type="text" id="contact_subject" name="subject" required placeholder="What is this about?">
                </div>
                
                <div class="form-group">
                    <label for="contact_message">Message *</label>
                    <textarea id="contact_message" name="message" required placeholder="Your message here..." style="min-height: 200px;"></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary btn-large btn-block">Send Message</button>
            </form>
        </div>
        
        <!-- Contact Information -->
        <div>
            <h3 style="color: var(--maroon); margin-bottom: 2rem;">Contact Information</h3>
            
            <!-- Phone -->
            <div style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border-light);">
                <h4 style="color: var(--maroon); display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                    <i class="fas fa-phone"></i> Phone
                </h4>
                <p style="color: var(--text-light); margin-bottom: 0.5rem;">+256-XXX-XXX-XXX</p>
                <p style="color: var(--text-light); font-size: 0.9rem; margin: 0;">Monday - Friday: 8:00 AM - 4:00 PM</p>
            </div>
            
            <!-- Email -->
            <div style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border-light);">
                <h4 style="color: var(--maroon); display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                    <i class="fas fa-envelope"></i> Email
                </h4>
                <p style="color: var(--text-light); margin-bottom: 0.5rem;">
                    <a href="mailto:info@stlawrence.edu.ug" style="color: var(--maroon);">info@stlawrence.edu.ug</a>
                </p>
                <p style="color: var(--text-light); margin-bottom: 0.5rem;">
                    <a href="mailto:admissions@stlawrence.edu.ug" style="color: var(--maroon);">admissions@stlawrence.edu.ug</a>
                </p>
                <p style="color: var(--text-light); font-size: 0.9rem; margin: 0;">Responses within 24 hours</p>
            </div>
            
            <!-- Address -->
            <div style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--border-light);">
                <h4 style="color: var(--maroon); display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                    <i class="fas fa-map-marker-alt"></i> Address
                </h4>
                <p style="color: var(--text-light);">
                    Sonde<br>
                    Namugongo<br>
                    Uganda
                </p>
            </div>
            
            <!-- Office Hours -->
            <div>
                <h4 style="color: var(--maroon); display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                    <i class="fas fa-clock"></i> Office Hours
                </h4>
                <p style="color: var(--text-light); margin-bottom: 0.25rem;"><strong>Monday - Friday:</strong> 8:00 AM - 4:00 PM</p>
                <p style="color: var(--text-light); margin-bottom: 0.25rem;"><strong>Saturday:</strong> 9:00 AM - 1:00 PM</p>
                <p style="color: var(--text-light); margin: 0;"><strong>Sunday:</strong> Closed</p>
            </div>
            
            <!-- Social Media -->
            <div style="margin-top: 2rem;">
                <h4 style="color: var(--maroon); margin-bottom: 1rem;">Follow Us</h4>
                <div class="social-links">
                    <a href="https://facebook.com/stlawrence" target="_blank" rel="noopener noreferrer" title="Facebook" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/stlawrence" target="_blank" rel="noopener noreferrer" title="Twitter" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://instagram.com/stlawrence" target="_blank" rel="noopener noreferrer" title="Instagram" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://youtube.com/stlawrence" target="_blank" rel="noopener noreferrer" title="YouTube" aria-label="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Maps Section -->
<section class="section section-alt container-lg">
    <h2 style="text-align: center; margin-bottom: 2rem;">Location Map</h2>
    <div style="border-radius: 8px; overflow: hidden; box-shadow: var(--shadow-md); height: 400px;">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.8097256660457!2d32.7196!3d0.3167!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x177dba5c5d5d5d5d%3A0x5d5d5d5d5d5d5d5d!2sSonde%2C%20Namugongo%2C%20Uganda!5e0!3m2!1sen!2sug!4v" 
            width="100%" 
            height="100%" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</section>

<!-- Department-Specific Contact Section -->
<section class="section container-lg">
    <h2 style="text-align: center; margin-bottom: 3rem;">Department Contacts</h2>
    
    <div class="row row-3">
        <!-- Principal's Office -->
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-user-tie" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">Principal's Office</h3>
            </div>
            <div class="card-body">
                <p><strong>Principal:</strong> Dr. Kenneth Mawanda</p>
                <p style="color: var(--text-light); margin-bottom: 1rem;">Head of administration and overall school operations.</p>
                <p>
                    <i class="fas fa-phone"></i> 
                    <a href="tel:+256XXX" style="color: var(--maroon);">+256-XXX-XXX-XXX</a>
                </p>
                <p>
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:principal@stlawrence.edu.ug" style="color: var(--maroon);">principal@stlawrence.edu.ug</a>
                </p>
            </div>
        </div>
        
        <!-- Admissions Office -->
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-file-alt" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">Admissions Office</h3>
            </div>
            <div class="card-body">
                <p><strong>Admissions Officer:</strong> Ms. Faith Nakato</p>
                <p style="color: var(--text-light); margin-bottom: 1rem;">Student applications and admission inquiries.</p>
                <p>
                    <i class="fas fa-phone"></i>
                    <a href="tel:+256XXX" style="color: var(--maroon);">+256-XXX-XXX-XXX</a>
                </p>
                <p>
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:admissions@stlawrence.edu.ug" style="color: var(--maroon);">admissions@stlawrence.edu.ug</a>
                </p>
            </div>
        </div>
        
        <!-- Finance Office -->
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-money-bill" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">Finance Office</h3>
            </div>
            <div class="card-body">
                <p><strong>Finance Manager:</strong> Mr. David Mugisha</p>
                <p style="color: var(--text-light); margin-bottom: 1rem;">Fees, billing, and financial inquiries.</p>
                <p>
                    <i class="fas fa-phone"></i>
                    <a href="tel:+256XXX" style="color: var(--maroon);">+256-XXX-XXX-XXX</a>
                </p>
                <p>
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:finance@stlawrence.edu.ug" style="color: var(--maroon);">finance@stlawrence.edu.ug</a>
                </p>
            </div>
        </div>
        
        <!-- Academic Affairs -->
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-book" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">Academic Affairs</h3>
            </div>
            <div class="card-body">
                <p><strong>Vice Principal:</strong> Ms. Sarah Nakibuuka</p>
                <p style="color: var(--text-light); margin-bottom: 1rem;">Academic programs and student performance.</p>
                <p>
                    <i class="fas fa-phone"></i>
                    <a href="tel:+256XXX" style="color: var(--maroon);">+256-XXX-XXX-XXX</a>
                </p>
                <p>
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:academics@stlawrence.edu.ug" style="color: var(--maroon);">academics@stlawrence.edu.ug</a>
                </p>
            </div>
        </div>
        
        <!-- Student Welfare -->
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-heart" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">Student Welfare</h3>
            </div>
            <div class="card-body">
                <p><strong>Counselor:</strong> Mrs. Grace Omondi</p>
                <p style="color: var(--text-light); margin-bottom: 1rem;">Student welfare, counseling, and pastoral care.</p>
                <p>
                    <i class="fas fa-phone"></i>
                    <a href="tel:+256XXX" style="color: var(--maroon);">+256-XXX-XXX-XXX</a>
                </p>
                <p>
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:welfare@stlawrence.edu.ug" style="color: var(--maroon);">welfare@stlawrence.edu.ug</a>
                </p>
            </div>
        </div>
        
        <!-- General Inquiries -->
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-comments" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">General Inquiries</h3>
            </div>
            <div class="card-body">
                <p><strong>Reception:</strong> Main Office</p>
                <p style="color: var(--text-light); margin-bottom: 1rem;">General information and office coordination.</p>
                <p>
                    <i class="fas fa-phone"></i>
                    <a href="tel:+256XXX" style="color: var(--maroon);">+256-XXX-XXX-XXX</a>
                </p>
                <p>
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:info@stlawrence.edu.ug" style="color: var(--maroon);">info@stlawrence.edu.ug</a>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="section section-alt container-lg">
    <h2 style="text-align: center; margin-bottom: 2rem;">Contact FAQs</h2>
    
    <div style="max-width: 800px; margin: 0 auto;">
        <details style="margin-bottom: 1.5rem; padding: 1.5rem; background-color: var(--background); border-radius: 8px;">
            <summary style="cursor: pointer; font-weight: 600; color: var(--maroon);">What is your response time for emails?</summary>
            <p style="margin-top: 1rem; color: var(--text-light);">We aim to respond to all emails within 24 hours during working days (Monday-Friday). Urgent inquiries are attended to within 4 hours.</p>
        </details>
        
        <details style="margin-bottom: 1.5rem; padding: 1.5rem; background-color: var(--background); border-radius: 8px;">
            <summary style="cursor: pointer; font-weight: 600; color: var(--maroon);">Can I visit the school without an appointment?</summary>
            <p style="margin-top: 1rem; color: var(--text-light);">While walk-ins are welcome during office hours, we recommend scheduling an appointment in advance to ensure the appropriate staff member is available.</p>
        </details>
        
        <details style="margin-bottom: 1.5rem; padding: 1.5rem; background-color: var(--background); border-radius: 8px;">
            <summary style="cursor: pointer; font-weight: 600; color: var(--maroon);">Who should I contact regarding billing issues?</summary>
            <p style="margin-top: 1rem; color: var(--text-light);">Please contact our Finance Office directly at finance@stlawrence.edu.ug or call the main office. The Finance Manager can assist with payment plans and fee-related inquiries.</p>
        </details>
        
        <details style="margin-bottom: 1.5rem; padding: 1.5rem; background-color: var(--background); border-radius: 8px;">
            <summary style="cursor: pointer; font-weight: 600; color: var(--maroon);">Are there visiting hours for boarding students?</summary>
            <p style="margin-top: 1rem; color: var(--text-light);">Yes, visiting hours for boarding students are Saturday 2:00 PM - 5:00 PM and Sunday 10:00 AM - 3:00 PM. Please call ahead to arrange visits.</p>
        </details>
    </div>
</section>

<?php include '../components/footer.php'; ?>
