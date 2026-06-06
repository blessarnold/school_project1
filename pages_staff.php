// File: pages/staff.php
// St. Lawrence School Website - Staff Directory

<?php
require_once '../config.php';

$page_title = 'Staff Directory - St. Lawrence Secondary School';

// Pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = STAFF_PER_PAGE;
$offset = ($page - 1) * $per_page;

// Get total staff count
$countQuery = "SELECT COUNT(*) as total FROM staff WHERE status = 'active' AND display_on_website = TRUE";
$countResult = $conn->query($countQuery);
$totalStaff = $countResult->fetch_assoc()['total'];
$totalPages = ceil($totalStaff / $per_page);

// Get staff for current page
$staffQuery = "SELECT id, first_name, last_name, position, department, bio, profile_image, email, phone 
              FROM staff 
              WHERE status = 'active' AND display_on_website = TRUE 
              ORDER BY position, first_name 
              LIMIT $per_page OFFSET $offset";
$staffResult = $conn->query($staffQuery);
$staff = $staffResult->fetch_all(MYSQLI_ASSOC);

// Get departments for filter
$deptQuery = "SELECT DISTINCT department FROM staff WHERE status = 'active' AND display_on_website = TRUE ORDER BY department";
$deptResult = $conn->query($deptQuery);
$departments = $deptResult->fetch_all(MYSQLI_ASSOC);

include '../components/header.php';
?>

<!-- Page Header -->
<section style="background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon-dark) 100%); color: var(--cream); padding: 3rem 0;">
    <div class="container">
        <h1 style="color: var(--cream); margin-bottom: 0.5rem;">Staff Directory</h1>
        <p style="font-size: 1.1rem; opacity: 0.95;">Meet Our Dedicated Educators</p>
    </div>
</section>

<!-- Breadcrumb -->
<div class="container" style="padding: 1.5rem 0;">
    <div class="breadcrumb">
        <a href="<?php echo SITE_URL; ?>index.php">Home</a>
        <span class="separator">›</span>
        <span class="current">Staff Directory</span>
    </div>
</div>

<!-- Filter Section -->
<section class="section container-lg">
    <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 2rem;">
        <a href="?page=1" class="btn" style="background-color: var(--maroon); color: var(--cream);">All Staff</a>
        <?php foreach ($departments as $dept): ?>
        <a href="?dept=<?php echo urlencode($dept['department']); ?>&page=1" class="btn btn-outline">
            <?php echo esc_html($dept['department']); ?>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Staff Grid -->
<section class="section container-lg">
    <div class="row row-3">
        <?php foreach ($staff as $member): ?>
        <div class="card" style="text-align: center;">
            <?php if (!empty($member['profile_image'])): ?>
            <img src="<?php echo esc_attr(SITE_URL . 'uploads/staff/' . $member['profile_image']); ?>" 
                 alt="<?php echo esc_attr($member['first_name'] . ' ' . $member['last_name']); ?>" 
                 class="card-image" style="height: 300px; object-fit: cover;">
            <?php else: ?>
            <div style="height: 300px; background-color: var(--maroon); display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-user" style="font-size: 5rem; color: var(--cream); opacity: 0.5;"></i>
            </div>
            <?php endif; ?>
            <div class="card-body">
                <h3 class="card-title"><?php echo esc_html($member['first_name'] . ' ' . $member['last_name']); ?></h3>
                <p style="font-weight: 600; color: var(--maroon); margin-bottom: 0.5rem;">
                    <?php echo esc_html($member['position']); ?>
                </p>
                <p class="card-text" style="font-size: 0.95rem; margin-bottom: 1rem;">
                    <?php echo esc_html($member['department']); ?>
                </p>
                <?php if (!empty($member['bio'])): ?>
                <p class="card-text" style="font-size: 0.9rem;">
                    <?php echo esc_html(truncate_text($member['bio'], 80)); ?>
                </p>
                <?php endif; ?>
                <?php if (!empty($member['email']) || !empty($member['phone'])): ?>
                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-light);">
                    <?php if (!empty($member['email'])): ?>
                    <p style="font-size: 0.85rem; margin-bottom: 0.5rem;">
                        <i class="fas fa-envelope"></i> 
                        <a href="mailto:<?php echo esc_attr($member['email']); ?>" style="color: var(--maroon);">
                            <?php echo esc_html($member['email']); ?>
                        </a>
                    </p>
                    <?php endif; ?>
                    <?php if (!empty($member['phone'])): ?>
                    <p style="font-size: 0.85rem;">
                        <i class="fas fa-phone"></i> 
                        <a href="tel:<?php echo esc_attr($member['phone']); ?>" style="color: var(--maroon);">
                            <?php echo esc_html($member['phone']); ?>
                        </a>
                    </p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="pagination" style="margin-top: 3rem;">
        <?php if ($page > 1): ?>
        <a href="?page=<?php echo $page - 1; ?>">← Previous</a>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php if ($i == $page): ?>
            <span class="current"><?php echo $i; ?></span>
            <?php else: ?>
            <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        
        <?php if ($page < $totalPages): ?>
        <a href="?page=<?php echo $page + 1; ?>">Next →</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</section>

<?php include '../components/footer.php'; ?>
