// File: pages/about.php
// St. Lawrence School Website - About Us Page

<?php
require_once '../config.php';

$page_title = 'About Us - St. Lawrence Secondary School';

// Get school leadership
$leadershipQuery = "SELECT id, first_name, last_name, position, department, bio, profile_image 
                   FROM staff 
                   WHERE status = 'active' AND position IN ('Principal', 'Vice Principal') 
                   AND display_on_website = TRUE 
                   ORDER BY position";
$leadershipResult = $conn->query($leadershipQuery);
$leadership = $leadershipResult->fetch_all(MYSQLI_ASSOC);

include '../components/header.php';
?>

<!-- Page Header -->
<section style="background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%); color: var(--cream); padding: 3rem 0;">
    <div class="container">
        <h1 style="color: var(--cream); margin-bottom: 0.5rem;">About St. Lawrence</h1>
        <p style="font-size: 1.1rem; opacity: 0.95;">Discover Our Story, Values, and Vision</p>
    </div>
</section>

<!-- Breadcrumb Navigation -->
<div class="container" style="padding: 1.5rem 0;">
    <div class="breadcrumb">
        <a href="<?php echo SITE_URL; ?>index.php">Home</a>
        <span class="separator">›</span>
        <span class="current">About Us</span>
    </div>
</div>

<!-- School History Section -->
<section class="section container-lg" id="history">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center;">
        <div>
            <h2>Our History</h2>
            <p>St. Lawrence Secondary School was established in 1974 with a vision to provide quality secondary education in the Namugongo area. Starting with just 45 students and a handful of dedicated teachers, the school has grown into one of the most respected educational institutions in the region.</p>
            <p>Over the past five decades, St. Lawrence has maintained its commitment to academic excellence while fostering character development and social responsibility. The school has produced thousands of graduates who have made significant contributions to society in various fields including medicine, law, engineering, education, and business.</p>
            <p>Our journey has been marked by continuous improvement, investment in infrastructure, adoption of modern teaching methodologies, and unwavering dedication to student welfare and development.</p>
            <div style="margin-top: 2rem;">
                <h4 style="color: var(--maroon); margin-bottom: 1rem;">Key Milestones</h4>
                <ul style="list-style-position: inside; color: var(--text-light);">
                    <li>1974: School founded with 45 students</li>
                    <li>1985: Expanded to include Science and Arts streams</li>
                    <li>1995: Established modern science laboratories</li>
                    <li>2005: Built new library and ICT center</li>
                    <li>2015: Achieved 85% pass rate for 5 consecutive years</li>
                    <li>2024: Currently serving 1,200+ students</li>
                </ul>
            </div>
        </div>
        <div>
            <img src="https://via.placeholder.com/500x400?text=School+History" alt="School History" style="width: 100%; border-radius: 12px; box-shadow: 0 10px 30px rgba(139, 58, 58, 0.2);">
        </div>
    </div>
</section>

<!-- Mission, Vision & Values Section -->
<section class="section section-alt container-lg" id="mission">
    <h2 style="text-align: center; margin-bottom: 3rem;">Mission, Vision & Values</h2>
    
    <div class="row row-3" style="gap: 2rem;">
        <!-- Mission -->
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-bullseye" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">Our Mission</h3>
            </div>
            <div class="card-body">
                <p>To provide quality, comprehensive education that develops students academically, morally, socially, and physically, preparing them to become responsible and productive members of society.</p>
            </div>
        </div>
        
        <!-- Vision -->
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-eye" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">Our Vision</h3>
            </div>
            <div class="card-body">
                <p>To be a center of excellence offering world-class education, developing well-rounded graduates with strong academic foundation, ethical values, and leadership skills.</p>
            </div>
        </div>
        
        <!-- Values -->
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-heart" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="color: var(--cream);">Our Values</h3>
            </div>
            <div class="card-body">
                <ul style="list-style-position: inside; color: var(--text-light);">
                    <li><strong>Integrity:</strong> Honesty and moral principles</li>
                    <li><strong>Excellence:</strong> Pursuit of highest standards</li>
                    <li><strong>Respect:</strong> For self, others, and environment</li>
                    <li><strong>Responsibility:</strong> Accountability and service</li>
                    <li><strong>Inclusivity:</strong> Equal opportunity for all</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section class="section container-lg">
    <h2 style="text-align: center; margin-bottom: 3rem;">Our Core Values in Action</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
        <div style="padding: 2rem; text-align: center;">
            <div style="width: 80px; height: 80px; margin: 0 auto 1rem; background-color: var(--cream-dark); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-graduation-cap" style="font-size: 2rem; color: var(--maroon);"></i>
            </div>
            <h3 style="color: var(--maroon); margin-bottom: 0.5rem;">Academic Excellence</h3>
            <p>Committed to high standards of teaching and learning, ensuring every student reaches their full academic potential.</p>
        </div>
        
        <div style="padding: 2rem; text-align: center;">
            <div style="width: 80px; height: 80px; margin: 0 auto 1rem; background-color: var(--cream-dark); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-users" style="font-size: 2rem; color: var(--maroon);"></i>
            </div>
            <h3 style="color: var(--maroon); margin-bottom: 0.5rem;">Community Spirit</h3>
            <p>Fostering a sense of belonging and cooperation where every member is valued and supported.</p>
        </div>
        
        <div style="padding: 2rem; text-align: center;">
            <div style="width: 80px; height: 80px; margin: 0 auto 1rem; background-color: var(--cream-dark); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-leaf" style="font-size: 2rem; color: var(--maroon);"></i>
            </div>
            <h3 style="color: var(--maroon); margin-bottom: 0.5rem;">Environmental Care</h3>
            <p>Promoting sustainable practices and environmental awareness among students and staff.</p>
        </div>
    </div>
</section>

<!-- School Leadership Section -->
<?php if (!empty($leadership)): ?>
<section class="section section-alt container-lg" id="leadership">
    <h2 style="text-align: center; margin-bottom: 3rem;">School Leadership</h2>
    <div class="row row-3">
        <?php foreach ($leadership as $leader): ?>
        <div class="card" style="text-align: center;">
            <?php if (!empty($leader['profile_image'])): ?>
            <img src="<?php echo esc_attr(SITE_URL . 'uploads/staff/' . $leader['profile_image']); ?>" alt="<?php echo esc_attr($leader['first_name'] . ' ' . $leader['last_name']); ?>" class="card-image" style="height: 350px; object-fit: cover;">
            <?php else: ?>
            <div style="height: 350px; background-color: var(--maroon); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-user-tie" style="font-size: 5rem; color: var(--cream); opacity: 0.5;"></i>
            </div>
            <?php endif; ?>
            <div class="card-body">
                <h3 class="card-title"><?php echo esc_html($leader['first_name'] . ' ' . $leader['last_name']); ?></h3>
                <p style="font-weight: 600; color: var(--maroon); margin-bottom: 1rem;"><?php echo esc_html($leader['position']); ?></p>
                <p class="card-text" style="font-size: 0.95rem; line-height: 1.6;">
                    <?php echo nl2br(esc_html($leader['bio'] ?? 'Dedicated to educational excellence')); ?>
                </p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Facilities Section -->
<section class="section container-lg">
    <h2 style="text-align: center; margin-bottom: 3rem;">Our Facilities</h2>
    
    <div class="row row-3">
        <div class="card">
            <div style="height: 200px; background-color: var(--maroon); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-flask" style="font-size: 3rem; color: var(--cream);"></i>
            </div>
            <div class="card-body">
                <h3 class="card-title">Modern Laboratories</h3>
                <p>State-of-the-art Physics, Chemistry, and Biology laboratories equipped with modern equipment for practical learning.</p>
            </div>
        </div>
        
        <div class="card">
            <div style="height: 200px; background-color: var(--maroon); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-book" style="font-size: 3rem; color: var(--cream);"></i>
            </div>
            <div class="card-body">
                <h3 class="card-title">Library & Resource Center</h3>
                <p>Comprehensive library with thousands of books, journals, and digital resources to support student learning.</p>
            </div>
        </div>
        
        <div class="card">
            <div style="height: 200px; background-color: var(--maroon); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-laptop" style="font-size: 3rem; color: var(--cream);"></i>
            </div>
            <div class="card-body">
                <h3 class="card-title">ICT Center</h3>
                <p>Modern computer laboratory with high-speed internet connectivity for digital literacy and programming skills.</p>
            </div>
        </div>
        
        <div class="card">
            <div style="height: 200px; background-color: var(--maroon); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-football-ball" style="font-size: 3rem; color: var(--cream);"></i>
            </div>
            <div class="card-body">
                <h3 class="card-title">Sports Facilities</h3>
                <p>Basketball courts, football field, tennis courts, and athletics track for sports development.</p>
            </div>
        </div>
        
        <div class="card">
            <div style="height: 200px; background-color: var(--maroon); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-music" style="font-size: 3rem; color: var(--cream);"></i>
            </div>
            <div class="card-body">
                <h3 class="card-title">Arts & Music Studio</h3>
                <p>Creative spaces for music, drama, and visual arts to nurture artistic talent and self-expression.</p>
            </div>
        </div>
        
        <div class="card">
            <div style="height: 200px; background-color: var(--maroon); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-hospital" style="font-size: 3rem; color: var(--cream);"></i>
            </div>
            <div class="card-body">
                <h3 class="card-title">Health Center</h3>
                <p>Full medical facility with trained health staff ensuring student and staff wellness and safety.</p>
            </div>
        </div>
    </div>
</section>

<!-- Achievements Section -->
<section class="section section-alt container-lg">
    <h2 style="text-align: center; margin-bottom: 3rem;">Key Achievements</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
        <div style="padding: 2rem; background-color: var(--background); border-radius: 8px; border-left: 4px solid var(--maroon);">
            <h4 style="color: var(--maroon); margin-bottom: 0.5rem;"><i class="fas fa-trophy"></i> Excellence Awards</h4>
            <p>Recognized as one of the top performing schools in national examinations for 15 consecutive years.</p>
        </div>
        
        <div style="padding: 2rem; background-color: var(--background); border-radius: 8px; border-left: 4px solid var(--maroon);">
            <h4 style="color: var(--maroon); margin-bottom: 0.5rem;"><i class="fas fa-medal"></i> Sports Excellence</h4>
            <p>Won multiple awards in inter-school sports competitions including athletics, football, and basketball.</p>
        </div>
        
        <div style="padding: 2rem; background-color: var(--background); border-radius: 8px; border-left: 4px solid var(--maroon);">
            <h4 style="color: var(--maroon); margin-bottom: 0.5rem;"><i class="fas fa-star"></i> National Recognition</h4>
            <p>Accredited by the Ministry of Education as a model secondary school with excellent standards.</p>
        </div>
        
        <div style="padding: 2rem; background-color: var(--background); border-radius: 8px; border-left: 4px solid var(--maroon);">
            <h4 style="color: var(--maroon); margin-bottom: 0.5rem;"><i class="fas fa-globe"></i> International Programs</h4>
            <p>Participates in international student exchange programs and partnerships with schools abroad.</p>
        </div>
        
        <div style="padding: 2rem; background-color: var(--background); border-radius: 8px; border-left: 4px solid var(--maroon);">
            <h4 style="color: var(--maroon); margin-bottom: 0.5rem;"><i class="fas fa-graduation-cap"></i> Alumni Success</h4>
            <p>Thousands of graduates pursuing successful careers in various professional fields globally.</p>
        </div>
        
        <div style="padding: 2rem; background-color: var(--background); border-radius: 8px; border-left: 4px solid var(--maroon);">
            <h4 style="color: var(--maroon); margin-bottom: 0.5rem;"><i class="fas fa-leaf"></i> Sustainability</h4>
            <p>Certified green school with programs promoting environmental conservation and sustainability.</p>
        </div>
    </div>
</section>

<!-- Extracurricular Activities Section -->
<section class="section container-lg">
    <h2 style="text-align: center; margin-bottom: 3rem;">Extracurricular Activities</h2>
    <p style="text-align: center; color: var(--text-light); margin-bottom: 2rem;">We believe in developing the whole student. Our comprehensive range of clubs and activities includes:</p>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <div style="padding: 1.5rem; background-color: var(--cream); border-radius: 8px; text-align: center;">
            <i class="fas fa-chess" style="font-size: 2rem; color: var(--maroon); margin-bottom: 0.5rem;"></i>
            <h4 style="color: var(--maroon);">Chess Club</h4>
        </div>
        <div style="padding: 1.5rem; background-color: var(--cream); border-radius: 8px; text-align: center;">
            <i class="fas fa-theater-masks" style="font-size: 2rem; color: var(--maroon); margin-bottom: 0.5rem;"></i>
            <h4 style="color: var(--maroon);">Drama & Theater</h4>
        </div>
        <div style="padding: 1.5rem; background-color: var(--cream); border-radius: 8px; text-align: center;">
            <i class="fas fa-music" style="font-size: 2rem; color: var(--maroon); margin-bottom: 0.5rem;"></i>
            <h4 style="color: var(--maroon);">Music & Band</h4>
        </div>
        <div style="padding: 1.5rem; background-color: var(--cream); border-radius: 8px; text-align: center;">
            <i class="fas fa-book-reader" style="font-size: 2rem; color: var(--maroon); margin-bottom: 0.5rem;"></i>
            <h4 style="color: var(--maroon);">Debate Club</h4>
        </div>
        <div style="padding: 1.5rem; background-color: var(--cream); border-radius: 8px; text-align: center;">
            <i class="fas fa-microscope" style="font-size: 2rem; color: var(--maroon); margin-bottom: 0.5rem;"></i>
            <h4 style="color: var(--maroon);">Science Club</h4>
        </div>
        <div style="padding: 1.5rem; background-color: var(--cream); border-radius: 8px; text-align: center;">
            <i class="fas fa-palette" style="font-size: 2rem; color: var(--maroon); margin-bottom: 0.5rem;"></i>
            <h4 style="color: var(--maroon);">Arts & Crafts</h4>
        </div>
        <div style="padding: 1.5rem; background-color: var(--cream); border-radius: 8px; text-align: center;">
            <i class="fas fa-newspaper" style="font-size: 2rem; color: var(--maroon); margin-bottom: 0.5rem;"></i>
            <h4 style="color: var(--maroon);">School Magazine</h4>
        </div>
        <div style="padding: 1.5rem; background-color: var(--cream); border-radius: 8px; text-align: center;">
            <i class="fas fa-hand-holding-heart" style="font-size: 2rem; color: var(--maroon); margin-bottom: 0.5rem;"></i>
            <h4 style="color: var(--maroon);">Community Service</h4>
        </div>
    </div>
</section>

<?php include '../components/footer.php'; ?>
