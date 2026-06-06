// File: components/header.php
// School Website Header with Navigation

<?php
/**
 * Header Component
 * Displays the main header with navigation menu
 * This file should be included at the top of every page
 */

// Get current page for active menu indication
$current_page = basename($_SERVER['PHP_SELF']);
$current_page_name = str_replace('.php', '', $current_page);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="St. Lawrence Secondary School Sonde Namugongo - Excellence in Education, Character in Life">
    <meta name="keywords" content="secondary school, education, Uganda, Namugongo">
    <meta name="author" content="St. Lawrence S.S">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph Meta Tags for Social Sharing -->
    <meta property="og:title" content="St. Lawrence Secondary School">
    <meta property="og:description" content="Excellence in Education, Character in Life">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo SITE_URL; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo SITE_URL; ?>assets/favicon.ico">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/responsive.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>css/animations.css">
    
    <!-- Google Fonts for better typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital@0;1&family=Segoe+UI:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <title><?php echo isset($page_title) ? esc_html($page_title) . ' | ' . SITE_NAME : SITE_NAME . ' - Excellence in Education'; ?></title>
</head>
<body>
    <!-- Skip to main content link for accessibility -->
    <a href="#main-content" class="sr-only">Skip to main content</a>
    
    <!-- Header Top Bar with Contact Info -->
    <div class="header-top">
        <div class="header-top-content">
            <div class="header-contact">
                <div class="header-contact-item">
                    <i class="fas fa-phone"></i>
                    <span>+256-XXX-XXX-XXX</span>
                </div>
                <div class="header-contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>info@stlawrence.edu.ug</span>
                </div>
                <div class="header-contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Sonde, Namugongo</span>
                </div>
            </div>
            <div class="header-social">
                <a href="https://facebook.com/stlawrence" title="Facebook" aria-label="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://twitter.com/stlawrence" title="Twitter" aria-label="Twitter">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="https://instagram.com/stlawrence" title="Instagram" aria-label="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://youtube.com/stlawrence" title="YouTube" aria-label="YouTube">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Main Header -->
    <header role="banner">
        <div class="header-main container-lg">
            <!-- Logo -->
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div>
                    <div style="font-size: 0.8em; letter-spacing: 1px;">ST. LAWRENCE</div>
                    <div>S.S</div>
                </div>
            </div>
            
            <!-- Mobile Menu Button -->
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle mobile menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <!-- Main Navigation Menu -->
            <nav role="navigation" aria-label="Main navigation">
                <ul id="mainMenu">
                    <li>
                        <a href="<?php echo SITE_URL; ?>index.php" 
                           class="<?php echo ($current_page_name === 'index' || $current_page === '') ? 'active' : ''; ?>">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="<?php echo SITE_URL; ?>pages/about.php"
                           class="<?php echo $current_page_name === 'about' ? 'active' : ''; ?>">
                            <i class="fas fa-info-circle"></i> About
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="<?php echo SITE_URL; ?>pages/about.php#history">School History</a></li>
                            <li><a href="<?php echo SITE_URL; ?>pages/about.php#mission">Mission & Vision</a></li>
                            <li><a href="<?php echo SITE_URL; ?>pages/about.php#leadership">Leadership</a></li>
                            <li><a href="<?php echo SITE_URL; ?>pages/staff.php">Staff Directory</a></li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="<?php echo SITE_URL; ?>pages/academics.php"
                           class="<?php echo $current_page_name === 'academics' ? 'active' : ''; ?>">
                            <i class="fas fa-book"></i> Academics
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="<?php echo SITE_URL; ?>pages/academics.php#programmes">Programmes</a></li>
                            <li><a href="<?php echo SITE_URL; ?>pages/academics.php#departments">Departments</a></li>
                            <li><a href="<?php echo SITE_URL; ?>pages/academics.php#achievements">Achievements</a></li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="<?php echo SITE_URL; ?>pages/admissions.php"
                           class="<?php echo $current_page_name === 'admissions' ? 'active' : ''; ?>">
                            <i class="fas fa-user-graduate"></i> Admissions
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="<?php echo SITE_URL; ?>pages/admissions.php#requirements">Requirements</a></li>
                            <li><a href="<?php echo SITE_URL; ?>pages/admissions.php#process">Process</a></li>
                            <li><a href="<?php echo SITE_URL; ?>pages/admissions.php#fees">Fees</a></li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="<?php echo SITE_URL; ?>pages/news.php"
                           class="<?php echo $current_page_name === 'news' ? 'active' : ''; ?>">
                            <i class="fas fa-newspaper"></i> News & Events
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="<?php echo SITE_URL; ?>pages/news.php">Latest News</a></li>
                            <li><a href="<?php echo SITE_URL; ?>pages/news.php?filter=events">Events</a></li>
                            <li><a href="<?php echo SITE_URL; ?>pages/news.php?filter=announcements">Announcements</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>pages/gallery.php"
                           class="<?php echo $current_page_name === 'gallery' ? 'active' : ''; ?>">
                            <i class="fas fa-images"></i> Gallery
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>pages/contact.php"
                           class="<?php echo $current_page_name === 'contact' ? 'active' : ''; ?>">
                            <i class="fas fa-envelope"></i> Contact
                        </a>
                    </li>
                    <?php if (is_admin()): ?>
                    <li>
                        <a href="<?php echo SITE_URL; ?>admin/dashboard.php"
                           style="color: #D4A574; font-weight: 700;">
                            <i class="fas fa-lock"></i> Admin
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>api/logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    
    <!-- Main Content Area -->
    <main id="main-content" role="main">
