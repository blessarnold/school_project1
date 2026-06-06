// File: pages/admissions.php
// St. Lawrence School Website - Admissions Page

<?php
require_once '../config.php';

$page_title = 'Admissions - St. Lawrence Secondary School';

include '../components/header.php';
?>

<!-- Page Header -->
<section style="background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%); color: var(--cream); padding: 3rem 0;">
    <div class="container">
        <h1 style="color: var(--cream); margin-bottom: 0.5rem;">Admissions</h1>
        <p style="font-size: 1.1rem; opacity: 0.95;">Join Our Community of Excellence</p>
    </div>
</section>

<!-- Breadcrumb Navigation -->
<div class="container" style="padding: 1.5rem 0;">
    <div class="breadcrumb">
        <a href="<?php echo SITE_URL; ?>index.php">Home</a>
        <span class="separator">›</span>
        <span class="current">Admissions</span>
    </div>
</div>

<!-- Admission Requirements Section -->
<section class="section container-lg" id="requirements">
    <h2 style="text-align: center; margin-bottom: 3rem;">Admission Requirements</h2>
    
    <div class="row row-2">
        <!-- Academic Requirements -->
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-graduation-cap" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">Academic Requirements</h3>
            </div>
            <div class="card-body">
                <h4 style="color: var(--maroon); margin-bottom: 1rem;">For Senior One (S1):</h4>
                <ul style="list-style-position: inside; color: var(--text-light); margin-bottom: 1.5rem;">
                    <li>Completed Primary 7 education</li>
                    <li>Passed Primary Leaving Examination (PLE)</li>
                    <li>Minimum pass in core subjects (Maths, English, Science)</li>
                    <li>Good academic performance record</li>
                </ul>
                
                <h4 style="color: var(--maroon); margin-bottom: 1rem;">For S2 and Above:</h4>
                <ul style="list-style-position: inside; color: var(--text-light);">
                    <li>Transfer from another school with good academic record</li>
                    <li>Passing grades in related subjects</li>
                    <li>Recommendation letter from previous school</li>
                    <li>Interview with academic head</li>
                </ul>
            </div>
        </div>
        
        <!-- General Requirements -->
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-file-check" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">General Requirements</h3>
            </div>
            <div class="card-body">
                <h4 style="color: var(--maroon); margin-bottom: 1rem;">Documents Required:</h4>
                <ul style="list-style-position: inside; color: var(--text-light); margin-bottom: 1.5rem;">
                    <li>Original birth certificate</li>
                    <li>Academic transcripts (certified copies)</li>
                    <li>Medical report from registered clinic</li>
                    <li>Character reference letter</li>
                    <li>Parent/Guardian identification</li>
                    <li>4 passport-sized photographs</li>
                </ul>
                
                <h4 style="color: var(--maroon); margin-bottom: 1rem;">Student Criteria:</h4>
                <ul style="list-style-position: inside; color: var(--text-light);">
                    <li>Age-appropriate for the class</li>
                    <li>Good health and medical clearance</li>
                    <li>Willingness to follow school rules</li>
                    <li>No prior disciplinary issues</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Admission Process Section -->
<section class="section section-alt container-lg" id="process">
    <h2 style="text-align: center; margin-bottom: 3rem;">Application Process</h2>
    
    <div style="max-width: 1000px; margin: 0 auto;">
        <div style="position: relative;">
            <!-- Timeline -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                <!-- Step 1 -->
                <div style="text-align: center; padding: 2rem; background-color: var(--background); border-radius: 8px; border: 2px solid var(--maroon);">
                    <div style="width: 50px; height: 50px; margin: 0 auto 1rem; background-color: var(--maroon); color: var(--cream); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.5rem;">1</div>
                    <h4 style="color: var(--maroon); margin-bottom: 0.5rem;">Submit Application</h4>
                    <p style="color: var(--text-light); font-size: 0.9rem;">Complete the admission form with all required information.</p>
                </div>
                
                <!-- Step 2 -->
                <div style="text-align: center; padding: 2rem; background-color: var(--background); border-radius: 8px; border: 2px solid var(--maroon);">
                    <div style="width: 50px; height: 50px; margin: 0 auto 1rem; background-color: var(--maroon); color: var(--cream); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.5rem;">2</div>
                    <h4 style="color: var(--maroon); margin-bottom: 0.5rem;">Submit Documents</h4>
                    <p style="color: var(--text-light); font-size: 0.9rem;">Provide all required supporting documents and certificates.</p>
                </div>
                
                <!-- Step 3 -->
                <div style="text-align: center; padding: 2rem; background-color: var(--background); border-radius: 8px; border: 2px solid var(--maroon);">
                    <div style="width: 50px; height: 50px; margin: 0 auto 1rem; background-color: var(--maroon); color: var(--cream); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.5rem;">3</div>
                    <h4 style="color: var(--maroon); margin-bottom: 0.5rem;">Sit for Interview</h4>
                    <p style="color: var(--text-light); font-size: 0.9rem;">Attend interview with school admissions panel.</p>
                </div>
                
                <!-- Step 4 -->
                <div style="text-align: center; padding: 2rem; background-color: var(--background); border-radius: 8px; border: 2px solid var(--maroon);">
                    <div style="width: 50px; height: 50px; margin: 0 auto 1rem; background-color: var(--maroon); color: var(--cream); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.5rem;">4</div>
                    <h4 style="color: var(--maroon); margin-bottom: 0.5rem;">Receive Decision</h4>
                    <p style="color: var(--text-light); font-size: 0.9rem;">Get admission decision via email or postal mail.</p>
                </div>
                
                <!-- Step 5 -->
                <div style="text-align: center; padding: 2rem; background-color: var(--background); border-radius: 8px; border: 2px solid var(--maroon);">
                    <div style="width: 50px; height: 50px; margin: 0 auto 1rem; background-color: var(--maroon); color: var(--cream); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.5rem;">5</div>
                    <h4 style="color: var(--maroon); margin-bottom: 0.5rem;">Pay Fees</h4>
                    <p style="color: var(--text-light); font-size: 0.9rem;">Complete fee payment and submit proof of payment.</p>
                </div>
                
                <!-- Step 6 -->
                <div style="text-align: center; padding: 2rem; background-color: var(--background); border-radius: 8px; border: 2px solid var(--maroon);">
                    <div style="width: 50px; height: 50px; margin: 0 auto 1rem; background-color: var(--maroon); color: var(--cream); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.5rem;">6</div>
                    <h4 style="color: var(--maroon); margin-bottom: 0.5rem;">Register</h4>
                    <p style="color: var(--text-light); font-size: 0.9rem;">Complete final registration and receive admission letter.</p>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 3rem; padding: 2rem; background-color: var(--cream); border-radius: 8px; border-left: 4px solid var(--maroon);">
            <h4 style="color: var(--maroon); margin-bottom: 1rem;"><i class="fas fa-clock"></i> Application Timeline</h4>
            <ul style="list-style-position: inside; color: var(--text-dark);">
                <li><strong>Application Period:</strong> January to March annually</li>
                <li><strong>Interviews:</strong> March to April</li>
                <li><strong>Results Released:</strong> May</li>
                <li><strong>Fee Payment Deadline:</strong> June 30</li>
                <li><strong>School Opening:</strong> September</li>
            </ul>
        </div>
    </div>
</section>

<!-- Fees Structure Section -->
<section class="section container-lg" id="fees">
    <h2 style="text-align: center; margin-bottom: 3rem;">Fees Structure</h2>
    
    <div style="max-width: 1000px; margin: 0 auto;">
        <div class="table-responsive" style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; border: 2px solid var(--maroon);">
                <thead>
                    <tr style="background-color: var(--maroon); color: var(--cream);">
                        <th style="padding: 1rem; text-align: left; border-bottom: 2px solid var(--maroon);">Class Level</th>
                        <th style="padding: 1rem; text-align: center; border-bottom: 2px solid var(--maroon);">Tuition (UGX)</th>
                        <th style="padding: 1rem; text-align: center; border-bottom: 2px solid var(--maroon);">Boarding (UGX)</th>
                        <th style="padding: 1rem; text-align: center; border-bottom: 2px solid var(--maroon);">Other Fees (UGX)</th>
                        <th style="padding: 1rem; text-align: center; border-bottom: 2px solid var(--maroon);">Total (UGX)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid var(--border-light);">
                        <td style="padding: 1rem;">Senior One (S1)</td>
                        <td style="padding: 1rem; text-align: center;">2,500,000</td>
                        <td style="padding: 1rem; text-align: center;">3,000,000</td>
                        <td style="padding: 1rem; text-align: center;">500,000</td>
                        <td style="padding: 1rem; text-align: center; font-weight: bold;">6,000,000</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--border-light);">
                        <td style="padding: 1rem;">Senior Two (S2)</td>
                        <td style="padding: 1rem; text-align: center;">2,500,000</td>
                        <td style="padding: 1rem; text-align: center;">3,000,000</td>
                        <td style="padding: 1rem; text-align: center;">500,000</td>
                        <td style="padding: 1rem; text-align: center; font-weight: bold;">6,000,000</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--border-light);">
                        <td style="padding: 1rem;">Senior Three (S3)</td>
                        <td style="padding: 1rem; text-align: center;">2,750,000</td>
                        <td style="padding: 1rem; text-align: center;">3,000,000</td>
                        <td style="padding: 1rem; text-align: center;">750,000</td>
                        <td style="padding: 1rem; text-align: center; font-weight: bold;">6,500,000</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--border-light);">
                        <td style="padding: 1rem;">Senior Four (S4)</td>
                        <td style="padding: 1rem; text-align: center;">3,000,000</td>
                        <td style="padding: 1rem; text-align: center;">3,000,000</td>
                        <td style="padding: 1rem; text-align: center;">1,000,000</td>
                        <td style="padding: 1rem; text-align: center; font-weight: bold;">7,000,000</td>
                    </tr>
                    <tr>
                        <td style="padding: 1rem;">Day Students (All Classes)</td>
                        <td style="padding: 1rem; text-align: center;">Negotiable</td>
                        <td style="padding: 1rem; text-align: center;">N/A</td>
                        <td style="padding: 1rem; text-align: center;">300,000</td>
                        <td style="padding: 1rem; text-align: center; font-weight: bold;">TBD</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: 2rem; padding: 2rem; background-color: var(--cream); border-radius: 8px;">
            <h4 style="color: var(--maroon); margin-bottom: 1rem;">Fee Payment Information:</h4>
            <ul style="list-style-position: inside; color: var(--text-dark); margin-bottom: 1.5rem;">
                <li>Fees are payable annually at the beginning of each academic year</li>
                <li>Payment can be made in three installments (September, January, April)</li>
                <li>Bank account details will be provided upon admission</li>
                <li>Late payment incurs a 10% penalty</li>
            </ul>
            
            <h4 style="color: var(--maroon); margin-bottom: 1rem;">Included in Fees:</h4>
            <ul style="list-style-position: inside; color: var(--text-dark); margin-bottom: 1.5rem;">
                <li>Tuition and instruction</li>
                <li>Accommodation (for boarding students)</li>
                <li>Meals (breakfast, lunch, dinner)</li>
                <li>Library and ICT services</li>
                <li>Sports and extracurricular activities</li>
                <li>Medical services</li>
                <li>School uniform allowance</li>
            </ul>
            
            <h4 style="color: var(--maroon); margin-bottom: 1rem;">Scholarships & Financial Aid:</h4>
            <p style="color: var(--text-dark); margin-bottom: 1rem;">The school offers merit-based scholarships and financial assistance to qualifying students. Contact the admissions office for details.</p>
        </div>
    </div>
</section>

<!-- Online Application Form Section -->
<section class="section section-alt container-lg">
    <h2 style="text-align: center; margin-bottom: 1rem;">Apply Online</h2>
    <p style="text-align: center; color: var(--text-light); margin-bottom: 2rem;">Complete the form below to start your application process</p>
    
    <div style="max-width: 700px; margin: 0 auto;">
        <form id="admissionsForm" method="POST" enctype="multipart/form-data">
            <div style="background-color: var(--background); padding: 2rem; border-radius: 8px; box-shadow: var(--shadow-md);">
                <h3 style="color: var(--maroon); margin-bottom: 1.5rem;">Student Information</h3>
                
                <div class="form-group">
                    <label for="first_name">First Name *</label>
                    <input type="text" id="first_name" name="first_name" required placeholder="Enter first name">
                </div>
                
                <div class="form-group">
                    <label for="last_name">Last Name *</label>
                    <input type="text" id="last_name" name="last_name" required placeholder="Enter last name">
                </div>
                
                <div class="form-group">
                    <label for="date_of_birth">Date of Birth *</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" required>
                </div>
                
                <div class="form-group">
                    <label for="gender">Gender *</label>
                    <select id="gender" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="current_school">Current School *</label>
                    <input type="text" id="current_school" name="current_school" required placeholder="Name of current school">
                </div>
                
                <div class="form-group">
                    <label for="current_class">Current Class *</label>
                    <select id="current_class" name="current_class" required>
                        <option value="">Select Current Class</option>
                        <option value="P6">Primary 6</option>
                        <option value="P7">Primary 7</option>
                        <option value="S1">Senior One</option>
                        <option value="S2">Senior Two</option>
                        <option value="S3">Senior Three</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="applying_for">Applying for Class *</label>
                    <select id="applying_for" name="applying_for_class" required>
                        <option value="">Select Class</option>
                        <option value="S1">Senior One</option>
                        <option value="S2">Senior Two</option>
                        <option value="S3">Senior Three</option>
                        <option value="S4">Senior Four</option>
                    </select>
                </div>
                
                <h3 style="color: var(--maroon); margin-top: 2rem; margin-bottom: 1.5rem;">Parent/Guardian Information</h3>
                
                <div class="form-group">
                    <label for="parent_name">Parent/Guardian Name *</label>
                    <input type="text" id="parent_name" name="parent_name" required placeholder="Full name">
                </div>
                
                <div class="form-group">
                    <label for="parent_email">Email Address *</label>
                    <input type="email" id="parent_email" name="parent_email" required placeholder="example@email.com">
                </div>
                
                <div class="form-group">
                    <label for="parent_phone">Phone Number *</label>
                    <input type="tel" id="parent_phone" name="parent_phone" required placeholder="+256-XXX-XXX-XXX">
                </div>
                
                <div class="form-group">
                    <label for="parent_address">Physical Address *</label>
                    <textarea id="parent_address" name="parent_address" required placeholder="Full residential address"></textarea>
                </div>
                
                <h3 style="color: var(--maroon); margin-top: 2rem; margin-bottom: 1.5rem;">Document Upload</h3>
                
                <div class="form-group">
                    <label for="transcript">Academic Transcript *</label>
                    <input type="file" id="transcript" name="academic_transcript" required accept=".pdf,.doc,.docx,.jpg,.png">
                    <small style="color: var(--text-muted);">PDF or image file, max 5MB</small>
                </div>
                
                <div class="form-group">
                    <label for="birth_cert">Birth Certificate *</label>
                    <input type="file" id="birth_cert" name="birth_certificate" required accept=".pdf,.jpg,.png">
                    <small style="color: var(--text-muted);">PDF or image file, max 5MB</small>
                </div>
                
                <div class="form-group">
                    <label for="medical">Medical Report *</label>
                    <input type="file" id="medical" name="medical_report" required accept=".pdf,.jpg,.png">
                    <small style="color: var(--text-muted);">PDF or image file, max 5MB</small>
                </div>
                
                <button type="submit" class="btn btn-primary btn-large btn-block" style="margin-top: 2rem;">Submit Application</button>
            </div>
        </form>
    </div>
</section>

<!-- FAQ Section -->
<section class="section container-lg">
    <h2 style="text-align: center; margin-bottom: 3rem;">Frequently Asked Questions</h2>
    
    <div style="max-width: 800px; margin: 0 auto;">
        <details style="margin-bottom: 1.5rem; padding: 1.5rem; border: 1px solid var(--border-light); border-radius: 8px;">
            <summary style="cursor: pointer; font-weight: 600; color: var(--maroon);">What is the school motto?</summary>
            <p style="margin-top: 1rem; color: var(--text-light);">Excellence in Education, Character in Life. This motto encapsulates our commitment to both academic achievement and moral development.</p>
        </details>
        
        <details style="margin-bottom: 1.5rem; padding: 1.5rem; border: 1px solid var(--border-light); border-radius: 8px;">
            <summary style="cursor: pointer; font-weight: 600; color: var(--maroon);">What is the student-teacher ratio?</summary>
            <p style="margin-top: 1rem; color: var(--text-light);">Our average student-teacher ratio is 1:15, ensuring personalized attention and support for each student.</p>
        </details>
        
        <details style="margin-bottom: 1.5rem; padding: 1.5rem; border: 1px solid var(--border-light); border-radius: 8px;">
            <summary style="cursor: pointer; font-weight: 600; color: var(--maroon);">Can I visit the school before applying?</summary>
            <p style="margin-top: 1rem; color: var(--text-light);">Yes! We encourage prospective students and parents to visit. Please contact the admissions office to schedule a campus tour.</p>
        </details>
        
        <details style="margin-bottom: 1.5rem; padding: 1.5rem; border: 1px solid var(--border-light); border-radius: 8px;">
            <summary style="cursor: pointer; font-weight: 600; color: var(--maroon);">Are scholarships available?</summary>
            <p style="margin-top: 1rem; color: var(--text-light);">Yes, the school offers merit-based scholarships and financial aid. Interested students should inquire at the admissions office.</p>
        </details>
        
        <details style="margin-bottom: 1.5rem; padding: 1.5rem; border: 1px solid var(--border-light); border-radius: 8px;">
            <summary style="cursor: pointer; font-weight: 600; color: var(--maroon);">What are the boarding facilities like?</summary>
            <p style="margin-top: 1rem; color: var(--text-light);">Our boarding houses are well-equipped with comfortable dormitories, modern facilities, and 24/7 security and supervision.</p>
        </details>
    </div>
</section>

<!-- Contact Section -->
<section class="section section-alt container-lg" style="text-align: center;">
    <h2 style="margin-bottom: 1rem;">Still Have Questions?</h2>
    <p style="color: var(--text-light); margin-bottom: 2rem;">Contact our admissions office for more information</p>
    <div>
        <p style="margin-bottom: 1rem;">
            <i class="fas fa-envelope"></i>
            <a href="mailto:admissions@stlawrence.edu.ug" style="color: var(--maroon); font-weight: 600;">admissions@stlawrence.edu.ug</a>
        </p>
        <p style="margin-bottom: 1rem;">
            <i class="fas fa-phone"></i>
            <a href="tel:+256XXX" style="color: var(--maroon); font-weight: 600;">+256-XXX-XXX-XXX</a>
        </p>
        <a href="<?php echo SITE_URL; ?>pages/contact.php" class="btn btn-primary">Contact Us</a>
    </div>
</section>

<?php include '../components/footer.php'; ?>
