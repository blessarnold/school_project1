// File: index.php
// St. Lawrence School Website - Home Page

<?php
require_once 'config.php';

$page_title = 'Home - St. Lawrence Secondary School';

// Get latest news
$newsQuery = "SELECT id, title, slug, excerpt, featured_image, published_date FROM news 
             WHERE status = 'published' ORDER BY published_date DESC LIMIT 3";
$newsResult = $conn->query($newsQuery);
$latestNews = $newsResult->fetch_all(MYSQLI_ASSOC);

// Get upcoming events
$eventsQuery = "SELECT id, title, slug, description, event_date, location, featured_image FROM events 
               WHERE status IN ('upcoming', 'ongoing') ORDER BY event_date ASC LIMIT 3";
$eventsResult = $conn->query($eventsQuery);
$upcomingEvents = $eventsResult->fetch_all(MYSQLI_ASSOC);

// Get featured staff
$staffQuery = "SELECT id, first_name, last_name, position, department, profile_image FROM staff 
              WHERE status = 'active' AND display_on_website = TRUE LIMIT 4";
$staffResult = $conn->query($staffQuery);
$featuredStaff = $staffResult->fetch_all(MYSQLI_ASSOC);

include 'components/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Excellence in Education, Character in Life</h1>
        <p>Nurturing Academic Excellence and Moral Values Since Establishment</p>
        <div class="hero-buttons">
            <a href="pages/admissions.php" class="btn btn-secondary btn-large">Apply Now</a>
            <a href="pages/about.php" class="btn btn-outline btn-large">Learn More</a>
        </div>
    </div>
</section>

<!-- Key Statistics Section -->
<section class="section container-lg">
    <h2 style="text-align: center; margin-bottom: 3rem;">Why Choose St. Lawrence?</h2>
    <div class="row row-3" style="gap: 2rem;">
        <div class="stat-card" style="text-align: center; padding: 2rem;">
            <div style="font-size: 3rem; color: var(--maroon); margin-bottom: 1rem; font-weight: bold;">
                <span class="stat-number" data-target="50">0</span>+
            </div>
            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">Years of Excellence</h3>
            <p style="color: var(--text-light);">Serving the community with quality education</p>
        </div>
        <div class="stat-card" style="text-align: center; padding: 2rem;">
            <div style="font-size: 3rem; color: var(--maroon); margin-bottom: 1rem; font-weight: bold;">
                <span class="stat-number" data-target="1200">0</span>+
            </div>
            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">Students Enrolled</h3>
            <p style="color: var(--text-light);">Diverse student body from across the region</p>
        </div>
        <div class="stat-card" style="text-align: center; padding: 2rem;">
            <div style="font-size: 3rem; color: var(--maroon); margin-bottom: 1rem; font-weight: bold;">
                <span class="stat-number" data-target="85">0</span>%
            </div>
            <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">Pass Rate</h3>
            <p style="color: var(--text-light);">Consistent academic achievement and results</p>
        </div>
    </div>
</section>

<!-- Welcome Message Section -->
<section class="section section-alt container-lg">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center;">
        <div>
            <img src="https://via.placeholder.com/500x400?text=School+Facilities" alt="School Facilities" style="width: 100%; border-radius: 12px; box-shadow: 0 10px 30px rgba(139, 58, 58, 0.2);">
        </div>
        <div>
            <h2>Welcome to St. Lawrence Secondary School</h2>
            <p>St. Lawrence Secondary School is a leading educational institution dedicated to providing world-class education that develops students academically, socially, and morally. Our commitment is to nurture young minds to become responsible leaders and contributing members of society.</p>
            <p>With state-of-the-art facilities, experienced faculty, and a comprehensive curriculum, we ensure that every student receives quality education tailored to their needs and aspirations.</p>
            <div style="margin-top: 2rem;">
                <a href="pages/about.php" class="btn btn-primary">About Our School</a>
            </div>
        </div>
    </div>
</section>

<!-- Academics Section -->
<section class="section container-lg">
    <h2 style="text-align: center; margin-bottom: 3rem;">Academic Excellence</h2>
    <div class="row row-3">
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-book" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3>Science Programme</h3>
            </div>
            <div class="card-body">
                <p>Comprehensive science education with modern laboratories and experienced tutors in Physics, Chemistry, and Biology.</p>
                <a href="pages/academics.php" class="btn btn-small btn-primary">Learn More</a>
            </div>
        </div>
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-calculator" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3>Mathematics Programme</h3>
            </div>
            <div class="card-body">
                <p>Problem-solving skills and mathematical reasoning are developed through practical applications and real-world scenarios.</p>
                <a href="pages/academics.php" class="btn btn-small btn-primary">Learn More</a>
            </div>
        </div>
        <div class="card">
            <div style="background-color: var(--maroon); color: var(--cream); padding: 2rem; text-align: center;">
                <i class="fas fa-globe" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3>Languages & Humanities</h3>
            </div>
            <div class="card-body">
                <p>English, Literature, Social Studies, and African languages to develop communication and critical thinking skills.</p>
                <a href="pages/academics.php" class="btn btn-small btn-primary">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- Latest News Section -->
<?php if (!empty($latestNews)): ?>
<section class="section section-alt container-lg">
    <h2 style="text-align: center; margin-bottom: 3rem;">Latest News & Updates</h2>
    <div class="row row-3">
        <?php foreach ($latestNews as $news): ?>
        <div class="card">
            <?php if (!empty($news['featured_image'])): ?>
            <img src="<?php echo esc_attr(SITE_URL . 'uploads/news/' . $news['featured_image']); ?>" alt="<?php echo esc_attr($news['title']); ?>" class="card-image">
            <?php else: ?>
            <div style="height: 250px; background-color: var(--background-alt); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-newspaper" style="font-size: 3rem; color: var(--maroon); opacity: 0.3;"></i>
            </div>
            <?php endif; ?>
            <div class="card-body">
                <h3 class="card-title"><?php echo esc_html($news['title']); ?></h3>
                <p class="card-text"><?php echo esc_html(truncate_text($news['excerpt'] ?? $news['title'], 120)); ?></p>
            </div>
            <div class="card-footer">
                <span class="card-meta"><?php echo format_date($news['published_date']); ?></span>
                <a href="pages/news.php?id=<?php echo $news['id']; ?>" class="btn btn-small btn-primary">Read More</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div style="text-align: center; margin-top: 2rem;">
        <a href="pages/news.php" class="btn btn-outline">View All News</a>
    </div>
</section>
<?php endif; ?>

<!-- Upcoming Events Section -->
<?php if (!empty($upcomingEvents)): ?>
<section class="section container-lg">
    <h2 style="text-align: center; margin-bottom: 3rem;">Upcoming Events</h2>
    <div class="row row-3">
        <?php foreach ($upcomingEvents as $event): ?>
        <div class="card">
            <?php if (!empty($event['featured_image'])): ?>
            <img src="<?php echo esc_attr(SITE_URL . 'uploads/events/' . $event['featured_image']); ?>" alt="<?php echo esc_attr($event['title']); ?>" class="card-image">
            <?php else: ?>
            <div style="height: 250px; background-color: var(--maroon); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-calendar-alt" style="font-size: 3rem; color: var(--cream);"></i>
            </div>
            <?php endif; ?>
            <div class="card-body">
                <h3 class="card-title"><?php echo esc_html($event['title']); ?></h3>
                <p class="card-text">
                    <i class="fas fa-calendar" style="color: var(--maroon); margin-right: 0.5rem;"></i>
                    <?php echo format_date($event['event_date']); ?>
                </p>
                <p class="card-text">
                    <i class="fas fa-map-marker-alt" style="color: var(--maroon); margin-right: 0.5rem;"></i>
                    <?php echo esc_html($event['location']); ?>
                </p>
                <p class="card-text"><?php echo esc_html(truncate_text($event['description'], 100)); ?></p>
            </div>
            <div class="card-footer">
                <a href="pages/news.php?id=<?php echo $event['id']; ?>" class="btn btn-small btn-primary">Details</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Featured Staff Section -->
<?php if (!empty($featuredStaff)): ?>
<section class="section section-alt container-lg">
    <h2 style="text-align: center; margin-bottom: 3rem;">Meet Our Team</h2>
    <div class="row row-3">
        <?php foreach ($featuredStaff as $staff): ?>
        <div class="card" style="text-align: center;">
            <?php if (!empty($staff['profile_image'])): ?>
            <img src="<?php echo esc_attr(SITE_URL . 'uploads/staff/' . $staff['profile_image']); ?>" alt="<?php echo esc_attr($staff['first_name'] . ' ' . $staff['last_name']); ?>" class="card-image" style="height: 300px; object-fit: cover;">
            <?php else: ?>
            <div style="height: 300px; background-color: var(--maroon); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-user-tie" style="font-size: 5rem; color: var(--cream); opacity: 0.5;"></i>
            </div>
            <?php endif; ?>
            <div class="card-body">
                <h3 class="card-title"><?php echo esc_html($staff['first_name'] . ' ' . $staff['last_name']); ?></h3>
                <p style="font-weight: 600; color: var(--maroon); margin-bottom: 0.5rem;"><?php echo esc_html($staff['position']); ?></p>
                <p class="card-text"><?php echo esc_html($staff['department']); ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div style="text-align: center; margin-top: 2rem;">
        <a href="pages/staff.php" class="btn btn-outline">View All Staff</a>
    </div>
</section>
<?php endif; ?>

<!-- Testimonials Section -->
<section class="section container-lg">
    <h2 style="text-align: center; margin-bottom: 3rem;">What Parents & Students Say</h2>
    <div class="row row-3">
        <div class="testimonial">
            <p class="testimonial-quote">"St. Lawrence has been instrumental in shaping my child's future. The quality of education and pastoral care is outstanding."</p>
            <p class="testimonial-author">Ms. Mary Kiprotich</p>
            <p class="testimonial-role">Parent</p>
        </div>
        <div class="testimonial">
            <p class="testimonial-quote">"The teachers are dedicated and supportive. I've grown academically and personally during my time here."</p>
            <p class="testimonial-author">John Musana</p>
            <p class="testimonial-role">Senior Four Student</p>
        </div>
        <div class="testimonial">
            <p class="testimonial-quote">"The facilities are excellent and the curriculum prepares students well for university. Highly recommended!"</p>
            <p class="testimonial-author">Dr. Samuel Kamau</p>
            <p class="testimonial-role">Alumni</p>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="section section-alt" style="background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%); color: var(--cream); text-align: center;">
    <div class="container">
        <h2 style="color: var(--cream); margin-bottom: 1rem;">Ready to Join St. Lawrence?</h2>
        <p style="font-size: 1.1rem; margin-bottom: 2rem; opacity: 0.95;">Take the first step towards excellence. Apply to our school today.</p>
        <a href="pages/admissions.php" class="btn btn-secondary btn-large">Start Your Application</a>
    </div>
</section>

<!-- Newsletter Section -->
<section class="section container-lg">
    <div style="max-width: 600px; margin: 0 auto; text-align: center;">
        <h2 style="margin-bottom: 1rem;">Subscribe to Our Newsletter</h2>
        <p style="margin-bottom: 2rem; color: var(--text-light);">Get the latest updates on school news, events, and academic achievements.</p>
        <form id="newsletterForm" method="POST">
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <input type="email" name="email" placeholder="Enter your email" required style="flex: 1; min-width: 250px;">
                <button type="submit" class="btn btn-primary">Subscribe</button>
            </div>
        </form>
        <div id="newsletterMessage"></div>
    </div>
</section>

<?php include 'components/footer.php'; ?>
