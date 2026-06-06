-- St. Lawrence S.S School Website Database Schema
-- Create this database first, then run all statements

-- ============================================
-- CREATE DATABASE
-- ============================================
CREATE DATABASE IF NOT EXISTS st_lawrence_school;
USE st_lawrence_school;

-- ============================================
-- USERS TABLE (Admin & Staff Login)
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'teacher') DEFAULT 'staff',
    full_name VARCHAR(100) NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- NEWS ARTICLES TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS news (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    content LONGTEXT NOT NULL,
    excerpt VARCHAR(500),
    featured_image VARCHAR(255),
    author_id INT NOT NULL,
    category VARCHAR(50),
    status ENUM('published', 'draft') DEFAULT 'draft',
    featured BOOLEAN DEFAULT FALSE,
    views INT DEFAULT 0,
    published_date DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id),
    INDEX idx_status (status),
    INDEX idx_published_date (published_date),
    INDEX idx_slug (slug),
    INDEX idx_featured (featured),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- EVENTS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description LONGTEXT NOT NULL,
    event_date DATETIME NOT NULL,
    end_date DATETIME,
    location VARCHAR(255),
    featured_image VARCHAR(255),
    organizer_id INT NOT NULL,
    category VARCHAR(50),
    capacity INT,
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (organizer_id) REFERENCES users(id),
    INDEX idx_status (status),
    INDEX idx_event_date (event_date),
    INDEX idx_slug (slug),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- STAFF DIRECTORY TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS staff (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    position VARCHAR(100) NOT NULL,
    department VARCHAR(100),
    bio LONGTEXT,
    profile_image VARCHAR(255),
    qualifications TEXT,
    experience TEXT,
    office_number VARCHAR(20),
    status ENUM('active', 'inactive') DEFAULT 'active',
    display_on_website BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_email (email),
    INDEX idx_position (position),
    INDEX idx_department (department),
    INDEX idx_status (status),
    INDEX idx_display (display_on_website)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- GALLERY TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image_path VARCHAR(255) NOT NULL,
    thumbnail_path VARCHAR(255),
    category VARCHAR(100),
    uploaded_by_id INT NOT NULL,
    alt_text VARCHAR(255),
    display_order INT DEFAULT 0,
    status ENUM('published', 'draft') DEFAULT 'draft',
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by_id) REFERENCES users(id),
    INDEX idx_category (category),
    INDEX idx_status (status),
    INDEX idx_display_order (display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- ADMISSIONS APPLICATIONS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS admissions_applications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    application_number VARCHAR(50) UNIQUE NOT NULL,
    student_first_name VARCHAR(100) NOT NULL,
    student_last_name VARCHAR(100) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('male', 'female', 'other'),
    parent_name VARCHAR(100) NOT NULL,
    parent_email VARCHAR(100) NOT NULL,
    parent_phone VARCHAR(20) NOT NULL,
    parent_address TEXT,
    current_school VARCHAR(255),
    current_class VARCHAR(50),
    applying_for_class VARCHAR(50),
    academic_transcript VARCHAR(255),
    birth_certificate VARCHAR(255),
    medical_report VARCHAR(255),
    previous_reports VARCHAR(255),
    status ENUM('pending', 'under_review', 'approved', 'rejected', 'withdrawn') DEFAULT 'pending',
    notes TEXT,
    applied_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_by_id INT,
    reviewed_date DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (reviewed_by_id) REFERENCES users(id),
    INDEX idx_status (status),
    INDEX idx_parent_email (parent_email),
    INDEX idx_applied_date (applied_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- CONTACT FORM SUBMISSIONS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS contact_submissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(255) NOT NULL,
    message LONGTEXT NOT NULL,
    category VARCHAR(50),
    ip_address VARCHAR(45),
    user_agent TEXT,
    status ENUM('new', 'read', 'responded') DEFAULT 'new',
    response_message TEXT,
    responded_by_id INT,
    responded_date DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (responded_by_id) REFERENCES users(id),
    INDEX idx_status (status),
    INDEX idx_email (email),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- NEWSLETTER SUBSCRIBERS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) UNIQUE NOT NULL,
    first_name VARCHAR(100),
    status ENUM('subscribed', 'unsubscribed') DEFAULT 'subscribed',
    verification_token VARCHAR(64),
    verified BOOLEAN DEFAULT FALSE,
    verified_date DATETIME,
    subscribed_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    unsubscribed_date DATETIME,
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SETTINGS TABLE (Site Configuration)
-- ============================================
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value LONGTEXT,
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- DEFAULT SETTINGS
-- ============================================
INSERT INTO settings (setting_key, setting_value, description) VALUES
('site_name', 'St. Lawrence S.S', 'School name'),
('site_tagline', 'Excellence in Education, Character in Life', 'School tagline'),
('site_email', 'info@stlawrence.edu.ug', 'Contact email'),
('site_phone', '+256-XXX-XXX-XXX', 'Contact phone'),
('site_address', 'Sonde, Namugongo, Uganda', 'School address'),
('site_hours', 'Monday - Friday: 8:00 AM - 4:00 PM', 'Office hours'),
('facebook_url', 'https://facebook.com/stlawrence', 'Facebook page'),
('twitter_url', 'https://twitter.com/stlawrence', 'Twitter account'),
('instagram_url', 'https://instagram.com/stlawrence', 'Instagram account'),
('youtube_url', 'https://youtube.com/stlawrence', 'YouTube channel'),
('news_per_page', '10', 'News articles per page'),
('gallery_per_page', '12', 'Gallery items per page');

-- ============================================
-- DEFAULT ADMIN USER (Password: Change@123)
-- ============================================
INSERT INTO users (username, email, password, role, full_name) VALUES
('admin', 'admin@stlawrence.edu.ug', '$2y$10$m8VjfJKdD0PVlLlL5L6fJO4JlKf8P5Q8R9V7S3T1U0X2Y3Z4A5B6C7', 'admin', 'Administrator');

-- ============================================
-- SAMPLE STAFF DATA
-- ============================================
INSERT INTO staff (first_name, last_name, email, phone, position, department, bio, office_number, status, display_on_website) VALUES
('Dr. Kenneth', 'Mawanda', 'principal@stlawrence.edu.ug', '+256-701-XXX-XXX', 'Principal', 'Administration', 'Dr. Kenneth Mawanda is the principal with over 20 years of experience in educational leadership.', 'A001', 'active', TRUE),
('Ms. Sarah', 'Nakibuuka', 'vnc@stlawrence.edu.ug', '+256-702-XXX-XXX', 'Vice Principal', 'Administration', 'Ms. Sarah Nakibuuka assists in the management and coordination of school activities.', 'A002', 'active', TRUE),
('Mr. James', 'Okumu', 'science@stlawrence.edu.ug', '+256-703-XXX-XXX', 'Head of Science', 'Science Department', 'Head of the Science Department with specialization in Physics.', 'S101', 'active', TRUE),
('Mrs. Grace', 'Akello', 'mathematics@stlawrence.edu.ug', '+256-704-XXX-XXX', 'Head of Mathematics', 'Mathematics Department', 'Head of the Mathematics Department with passion for student success.', 'M101', 'active', TRUE),
('Mr. Peter', 'Ochieng', 'languages@stlawrence.edu.ug', '+256-705-XXX-XXX', 'Head of Languages', 'Languages Department', 'Head of the Languages Department teaching English and African languages.', 'L101', 'active', TRUE);

-- ============================================
-- SAMPLE NEWS DATA
-- ============================================
INSERT INTO news (title, slug, content, excerpt, author_id, category, status, featured, published_date) VALUES
('New Science Laboratory Opened', 'new-science-laboratory', '<p>We are delighted to announce the opening of our new state-of-the-art science laboratory equipped with modern equipment.</p>', 'Our school inaugurates new science lab', 1, 'Infrastructure', 'published', TRUE, NOW()),
('Academic Excellence Awards 2024', 'academic-excellence-awards-2024', '<p>Our students have excelled in their academics. We are proud to announce the top performers in various disciplines.</p>', 'Students recognized for outstanding performance', 1, 'Achievements', 'published', TRUE, NOW()),
('Sports Day Success', 'sports-day-2024', '<p>Our annual sports day was a great success with students showcasing their athletic talents.</p>', 'Students compete in various sporting events', 1, 'Sports', 'published', FALSE, NOW());

-- ============================================
-- SAMPLE EVENTS DATA
-- ============================================
INSERT INTO events (title, slug, description, event_date, location, organizer_id, category, status) VALUES
('Open Day', 'open-day-2024', 'Join us for our annual open day to explore our campus and meet our staff.', DATE_ADD(NOW(), INTERVAL 30 DAY), 'Main Campus', 1, 'Community', 'upcoming'),
('Graduation Ceremony', 'graduation-2024', 'Celebrate the achievements of our graduating students.', DATE_ADD(NOW(), INTERVAL 60 DAY), 'School Auditorium', 1, 'Academic', 'upcoming'),
('Science Fair', 'science-fair-2024', 'Students will showcase their science projects and innovations.', DATE_ADD(NOW(), INTERVAL 45 DAY), 'Science Block', 1, 'Academic', 'upcoming');

-- ============================================
-- CREATE INDEXES FOR PERFORMANCE
-- ============================================
CREATE INDEX idx_news_created_at ON news(created_at);
CREATE INDEX idx_events_event_date ON events(event_date);
CREATE INDEX idx_gallery_created_at ON gallery(created_at);
CREATE INDEX idx_staff_department ON staff(department);

-- ============================================
-- VERIFY DATABASE CREATION
-- ============================================
SHOW TABLES;
SELECT 'Database schema created successfully!' AS Status;
