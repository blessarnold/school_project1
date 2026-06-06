# St. Lawrence S.S School Website - Project Structure

## Complete Directory Architecture

```
st-lawrence-school/
│
├── index.php                          # Home page (entry point)
├── config.php                         # Database configuration
├── security.php                       # Security functions
├── .htaccess                          # URL rewriting and security
│
├── pages/
│   ├── home.php                       # Home page
│   ├── about.php                      # About Us
│   ├── academics.php                  # Academics
│   ├── admissions.php                 # Admissions
│   ├── news.php                       # News & Events
│   ├── gallery.php                    # Gallery
│   ├── staff.php                      # Staff Directory
│   └── contact.php                    # Contact Us
│
├── components/
│   ├── header.php                     # Navigation header
│   ├── footer.php                     # Footer
│   ├── navigation.php                 # Navigation menu
│   └── breadcrumb.php                 # Breadcrumb navigation
│
├── css/
│   ├── style.css                      # Main stylesheet
│   ├── responsive.css                 # Media queries
│   └── animations.css                 # Animation definitions
│
├── js/
│   ├── main.js                        # Main JavaScript
│   ├── navigation.js                  # Mobile menu handling
│   ├── forms.js                       # Form validation
│   ├── gallery.js                     # Gallery functionality
│   └── utility.js                     # Utility functions
│
├── api/
│   ├── contact-form.php               # Contact form handler
│   ├── newsletter.php                 # Newsletter subscription
│   ├── search.php                     # Search functionality
│   └── login.php                      # Admin login
│
├── admin/
│   ├── dashboard.php                  # Admin dashboard
│   ├── manage-news.php                # Manage news articles
│   ├── manage-events.php              # Manage events
│   ├── manage-staff.php               # Manage staff
│   ├── manage-gallery.php             # Manage gallery
│   └── manage-admissions.php          # View admission applications
│
├── uploads/
│   ├── news/                          # News article images
│   ├── gallery/                       # Gallery images
│   ├── staff/                         # Staff photos
│   └── documents/                     # Downloadable files
│
├── database/
│   ├── schema.sql                     # Database schema
│   ├── sample-data.sql                # Sample data
│   └── backup/                        # Database backups
│
└── docs/
    ├── SETUP.md                       # Setup instructions
    ├── SECURITY.md                    # Security recommendations
    ├── SEO.md                         # SEO implementation
    └── API_DOCUMENTATION.md           # API documentation
```

## Key Features

### Frontend
- **Responsive Design**: Mobile-first approach with breakpoints at 480px, 768px, 1024px
- **Color Scheme**: Maroon (#8B3A3A), Cream (#F5E6D3), with grays for text
- **Typography**: Professional, readable fonts with good hierarchy
- **Animations**: Smooth transitions and scroll effects
- **Accessibility**: WCAG 2.1 AA compliant

### Backend
- **PHP 7.4+**: Object-oriented design
- **MySQL**: Normalized database with relationships
- **Security**: Input validation, output escaping, prepared statements
- **Admin Panel**: Full CRUD operations for content management

### Database Tables
- news
- events
- staff
- contacts
- gallery
- admissions
- newsletter_subscribers
- users (admin)

## Setup Steps

1. Create database from schema.sql
2. Configure config.php with your database credentials
3. Upload files to web server
4. Set proper file permissions
5. Configure .htaccess for URL rewriting
6. Test all functionality

## Files Not Included

- Image assets (use placeholder service or your own images)
- SSL certificates (set up through your hosting)
- Email credentials (configure in config.php)
