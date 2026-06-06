// File: pages/academics.php
// St. Lawrence School Website - Academics Page

<?php
require_once '../config.php';

$page_title = 'Academics - St. Lawrence Secondary School';

include '../components/header.php';
?>

<!-- Page Header -->
<section style="background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%); color: var(--cream); padding: 3rem 0;">
    <div class="container">
        <h1 style="color: var(--cream); margin-bottom: 0.5rem;">Academic Programmes</h1>
        <p style="font-size: 1.1rem; opacity: 0.95;">Excellence in Education Through Quality Teaching and Learning</p>
    </div>
</section>

<!-- Breadcrumb Navigation -->
<div class="container" style="padding: 1.5rem 0;">
    <div class="breadcrumb">
        <a href="<?php echo SITE_URL; ?>index.php">Home</a>
        <span class="separator">›</span>
        <span class="current">Academics</span>
    </div>
</div>

<!-- Introduction Section -->
<section class="section container-lg">
    <div style="text-align: center; max-width: 800px; margin: 0 auto 3rem;">
        <h2>Our Commitment to Excellence</h2>
        <p style="font-size: 1.1rem; color: var(--text-light); line-height: var(--line-height-relaxed);">
            At St. Lawrence Secondary School, we offer comprehensive academic programmes designed to develop critical thinking, problem-solving skills, and a passion for learning. Our curriculum is aligned with national standards while incorporating modern teaching methodologies and practical applications.
        </p>
    </div>
</section>

<!-- Academic Programmes Section -->
<section class="section section-alt container-lg" id="programmes">
    <h2 style="text-align: center; margin-bottom: 3rem;">Our Academic Streams</h2>
    
    <div class="row row-2">
        <!-- Science Stream -->
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-flask" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">Science Stream</h3>
            </div>
            <div class="card-body">
                <p style="margin-bottom: 1.5rem;">Designed for students with interests in natural sciences and technology. Combines theoretical knowledge with practical laboratory work.</p>
                
                <h4 style="color: var(--maroon); margin-bottom: 1rem;">Core Subjects:</h4>
                <ul style="list-style-position: inside; color: var(--text-light); margin-bottom: 1.5rem;">
                    <li>Mathematics</li>
                    <li>Physics</li>
                    <li>Chemistry</li>
                    <li>Biology</li>
                    <li>English Language</li>
                </ul>
                
                <h4 style="color: var(--maroon); margin-bottom: 1rem;">Elective Subjects:</h4>
                <ul style="list-style-position: inside; color: var(--text-light);">
                    <li>Computer Science</li>
                    <li>Additional Mathematics</li>
                    <li>Entrepreneurship</li>
                    <li>Technical Drawing</li>
                </ul>
            </div>
        </div>
        
        <!-- Arts Stream -->
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-book-open" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">Arts Stream</h3>
            </div>
            <div class="card-body">
                <p style="margin-bottom: 1.5rem;">Ideal for students interested in humanities, social sciences, and languages. Develops critical analysis and communication skills.</p>
                
                <h4 style="color: var(--maroon); margin-bottom: 1rem;">Core Subjects:</h4>
                <ul style="list-style-position: inside; color: var(--text-light); margin-bottom: 1.5rem;">
                    <li>English Language & Literature</li>
                    <li>History</li>
                    <li>Geography</li>
                    <li>Mathematics</li>
                    <li>Social Studies</li>
                </ul>
                
                <h4 style="color: var(--maroon); margin-bottom: 1rem;">Elective Subjects:</h4>
                <ul style="list-style-position: inside; color: var(--text-light);">
                    <li>Economics</li>
                    <li>African Languages</li>
                    <li>Entrepreneurship</li>
                    <li>Business Studies</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Departments Section -->
<section class="section container-lg" id="departments">
    <h2 style="text-align: center; margin-bottom: 3rem;">Academic Departments</h2>
    
    <div class="row row-3">
        <!-- Science Department -->
        <div class="card">
            <div style="background-color: var(--accent-green); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-beaker" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
                <h3 style="color: var(--cream);">Science Department</h3>
            </div>
            <div class="card-body">
                <p><strong>Head of Department:</strong> Mr. James Okumu</p>
                <p style="margin-bottom: 1rem; color: var(--text-light);">Offers Physics, Chemistry, and Biology with hands-on laboratory experience and modern equipment.</p>
                
                <h4 style="color: var(--maroon); margin-bottom: 0.5rem;">Features:</h4>
                <ul style="list-style-position: inside; color: var(--text-light); font-size: 0.95rem;">
                    <li>Modern laboratories with latest equipment</li>
                    <li>Qualified science specialists</li>
                    <li>Practical experiments and demonstrations</li>
                    <li>Science clubs and competitions</li>
                </ul>
            </div>
        </div>
        
        <!-- Mathematics Department -->
        <div class="card">
            <div style="background-color: var(--accent-blue); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-calculator" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
                <h3 style="color: var(--cream);">Mathematics Department</h3>
            </div>
            <div class="card-body">
                <p><strong>Head of Department:</strong> Mrs. Grace Akello</p>
                <p style="margin-bottom: 1rem; color: var(--text-light);">Develops problem-solving skills and mathematical reasoning through practical applications.</p>
                
                <h4 style="color: var(--maroon); margin-bottom: 0.5rem;">Features:</h4>
                <ul style="list-style-position: inside; color: var(--text-light); font-size: 0.95rem;">
                    <li>Comprehensive curriculum covering all topics</li>
                    <li>Additional Mathematics option available</li>
                    <li>Regular practice sessions and competitions</li>
                    <li>Digital learning resources</li>
                </ul>
            </div>
        </div>
        
        <!-- Languages Department -->
        <div class="card">
            <div style="background-color: var(--accent-gold); color: var(--text-dark); padding: 2rem; text-align: center;">
                <i class="fas fa-language" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
                <h3 style="color: var(--text-dark);">Languages Department</h3>
            </div>
            <div class="card-body">
                <p><strong>Head of Department:</strong> Mr. Peter Ochieng</p>
                <p style="margin-bottom: 1rem; color: var(--text-light);">Develops communication, critical thinking, and cultural awareness through English, Literature, and African languages.</p>
                
                <h4 style="color: var(--maroon); margin-bottom: 0.5rem;">Features:</h4>
                <ul style="list-style-position: inside; color: var(--text-light); font-size: 0.95rem;">
                    <li>Qualified language educators</li>
                    <li>Interactive classroom activities</li>
                    <li>Debate and speaking competitions</li>
                    <li>Literature analysis and appreciation</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Teaching & Learning Methods -->
<section class="section section-alt container-lg">
    <h2 style="text-align: center; margin-bottom: 3rem;">Our Teaching Approach</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
        <div style="padding: 2rem; text-align: center;">
            <div style="width: 80px; height: 80px; margin: 0 auto 1rem; background-color: var(--maroon); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-chalkboard-user" style="font-size: 2rem; color: var(--cream);"></i>
            </div>
            <h3 style="color: var(--maroon); margin-bottom: 0.5rem;">Student-Centered Learning</h3>
            <p style="color: var(--text-light);">We focus on active student participation, encouraging critical thinking and independent problem-solving.</p>
        </div>
        
        <div style="padding: 2rem; text-align: center;">
            <div style="width: 80px; height: 80px; margin: 0 auto 1rem; background-color: var(--maroon); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-laptop" style="font-size: 2rem; color: var(--cream);"></i>
            </div>
            <h3 style="color: var(--maroon); margin-bottom: 0.5rem;">Digital Integration</h3>
            <p style="color: var(--text-light);">Modern ICT tools and online resources enhance learning and prepare students for digital literacy.</p>
        </div>
        
        <div style="padding: 2rem; text-align: center;">
            <div style="width: 80px; height: 80px; margin: 0 auto 1rem; background-color: var(--maroon); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-flask-vial" style="font-size: 2rem; color: var(--cream);"></i>
            </div>
            <h3 style="color: var(--maroon); margin-bottom: 0.5rem;">Practical Learning</h3>
            <p style="color: var(--text-light);">Hands-on experiments, projects, and real-world applications make learning relevant and engaging.</p>
        </div>
        
        <div style="padding: 2rem; text-align: center;">
            <div style="width: 80px; height: 80px; margin: 0 auto 1rem; background-color: var(--maroon); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-users-circle" style="font-size: 2rem; color: var(--cream);"></i>
            </div>
            <h3 style="color: var(--maroon); margin-bottom: 0.5rem;">Collaborative Learning</h3>
            <p style="color: var(--text-light);">Group work, peer teaching, and collaborative projects develop teamwork and communication skills.</p>
        </div>
        
        <div style="padding: 2rem; text-align: center;">
            <div style="width: 80px; height: 80px; margin: 0 auto 1rem; background-color: var(--maroon); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-chart-line" style="font-size: 2rem; color: var(--cream);"></i>
            </div>
            <h3 style="color: var(--maroon); margin-bottom: 0.5rem;">Progress Monitoring</h3>
            <p style="color: var(--text-light);">Regular assessments and feedback help track progress and support individual learning needs.</p>
        </div>
        
        <div style="padding: 2rem; text-align: center;">
            <div style="width: 80px; height: 80px; margin: 0 auto 1rem; background-color: var(--maroon); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-lightbulb" style="font-size: 2rem; color: var(--cream);"></i>
            </div>
            <h3 style="color: var(--maroon); margin-bottom: 0.5rem;">Innovation & Creativity</h3>
            <p style="color: var(--text-light);">We encourage creative thinking, innovation, and experimentation in all subject areas.</p>
        </div>
    </div>
</section>

<!-- Assessment & Evaluation -->
<section class="section container-lg">
    <h2 style="text-align: center; margin-bottom: 3rem;">Assessment & Evaluation</h2>
    
    <div style="max-width: 900px; margin: 0 auto;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
            <div style="padding: 2rem; background-color: var(--cream); border-radius: 8px;">
                <h4 style="color: var(--maroon); margin-bottom: 1rem;">Continuous Assessment (40%)</h4>
                <ul style="list-style-position: inside; color: var(--text-dark);">
                    <li>Class tests and quizzes</li>
                    <li>Homework assignments</li>
                    <li>Class participation</li>
                    <li>Practical work and projects</li>
                    <li>Presentations and discussions</li>
                </ul>
            </div>
            
            <div style="padding: 2rem; background-color: var(--cream); border-radius: 8px;">
                <h4 style="color: var(--maroon); margin-bottom: 1rem;">End-of-Term Exams (60%)</h4>
                <ul style="list-style-position: inside; color: var(--text-dark);">
                    <li>Mid-term examinations</li>
                    <li>End-of-term examinations</li>
                    <li>Practical examinations</li>
                    <li>National examinations</li>
                    <li>Comprehensive final assessment</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Academic Achievements Section -->
<section class="section section-alt container-lg" id="achievements">
    <h2 style="text-align: center; margin-bottom: 3rem;">Academic Achievements</h2>
    
    <div class="row row-2">
        <div style="padding: 2rem; background-color: var(--background); border-radius: 8px; border-left: 4px solid var(--maroon);">
            <h3 style="color: var(--maroon); margin-bottom: 1rem;"><i class="fas fa-award"></i> National Rankings</h3>
            <ul style="list-style-position: inside; color: var(--text-light);">
                <li>Top 10 performing schools in Uganda for 10 years</li>
                <li>85% average pass rate in national examinations</li>
                <li>Multiple "A" grades in Science and Mathematics</li>
                <li>Recognized by Ministry of Education as model school</li>
            </ul>
        </div>
        
        <div style="padding: 2rem; background-color: var(--background); border-radius: 8px; border-left: 4px solid var(--maroon);">
            <h3 style="color: var(--maroon); margin-bottom: 1rem;"><i class="fas fa-medal"></i> Competition Wins</h3>
            <ul style="list-style-position: inside; color: var(--text-light);">
                <li>National Science Olympiad winners</li>
                <li>Mathematics competition champions</li>
                <li>Debate and speech competition medals</li>
                <li>Innovation and entrepreneurship awards</li>
            </ul>
        </div>
        
        <div style="padding: 2rem; background-color: var(--background); border-radius: 8px; border-left: 4px solid var(--maroon);">
            <h3 style="color: var(--maroon); margin-bottom: 1rem;"><i class="fas fa-graduation-cap"></i> University Placement</h3>
            <ul style="list-style-position: inside; color: var(--text-light);">
                <li>95%+ university placement rate</li>
                <li>Students admitted to top universities in Africa and worldwide</li>
                <li>Scholarships to students of excellence</li>
                <li>Strong partnerships with leading universities</li>
            </ul>
        </div>
        
        <div style="padding: 2rem; background-color: var(--background); border-radius: 8px; border-left: 4px solid var(--maroon);">
            <h3 style="color: var(--maroon); margin-bottom: 1rem;"><i class="fas fa-star"></i> Special Recognition</h3>
            <ul style="list-style-position: inside; color: var(--text-light);">
                <li>ISO 9001 Quality Management Certification</li>
                <li>Environmental sustainability award</li>
                <li>Best school infrastructure recognition</li>
                <li>Teacher excellence and innovation awards</li>
            </ul>
        </div>
    </div>
</section>

<!-- Support Services Section -->
<section class="section container-lg">
    <h2 style="text-align: center; margin-bottom: 3rem;">Academic Support Services</h2>
    
    <div class="row row-3">
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-book-open" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">Remedial Classes</h3>
            </div>
            <div class="card-body">
                <p>Additional support for students who need extra help in specific subjects. Regular remedial sessions are organized for struggling students.</p>
            </div>
        </div>
        
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-user-tie" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">Academic Counseling</h3>
            </div>
            <div class="card-body">
                <p>Professional counselors help students with subject selection, career guidance, and addressing academic challenges and anxiety.</p>
            </div>
        </div>
        
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-book" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">Library Services</h3>
            </div>
            <div class="card-body">
                <p>Comprehensive library with research materials, digital resources, and computer facilities. Librarians assist with research and study skills.</p>
            </div>
        </div>
    </div>
</section>

<?php include '../components/footer.php'; ?>
