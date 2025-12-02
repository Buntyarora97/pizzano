# Pizzano - Luxury Restaurant Website

## Project Overview
A complete luxury restaurant website for Pizzano (Cafe, Bakery, Restaurant) built entirely in PHP with a stunning 3D design featuring animations, hover effects, and glassmorphism. The site includes a comprehensive admin panel for managing all content dynamically.

## Branch Locations
1. **Bathinda**: Mall Road, +91 82880-93880
2. **Dabwali**: Colony Road, Near PNB Bank, +91 98968-45577

## Admin Panel Access
- **URL**: /admin/login.php
- **Username**: admin
- **Password**: admin123

## Project Structure
```
/
├── config/
│   ├── config.php      # Main configuration with constants
│   ├── database.php    # Database connection
│   ├── init_db.php     # Database initialization
│   └── seed_data.php   # Sample data seeding
├── includes/
│   ├── functions.php   # Helper functions
│   ├── header.php      # Website header/navigation
│   └── footer.php      # Website footer
├── public/
│   ├── index.php       # Homepage (15+ sections)
│   ├── menu.php        # Menu page with category filters
│   ├── about.php       # About page (12 sections)
│   ├── contact.php     # Contact page with form
│   ├── franchise.php   # Franchise inquiry page
│   ├── gallery.php     # Photo gallery
│   └── assets/
│       ├── css/style.css  # Main CSS with 3D effects
│       ├── js/main.js     # JavaScript interactions
│       └── images/        # Product and gallery images
├── admin/
│   ├── index.php          # Dashboard
│   ├── login.php          # Admin login
│   ├── products.php       # Product management
│   ├── categories.php     # Category management
│   ├── homepage.php       # Homepage sections
│   ├── banners.php        # Banner management
│   ├── testimonials.php   # Testimonial management
│   ├── gallery.php        # Gallery management
│   ├── inquiries.php      # Contact inquiries
│   ├── franchise-leads.php # Franchise leads
│   ├── branches.php       # Branch management
│   └── seo.php            # SEO settings
└── replit.md              # Project documentation
```

## Database Schema
PostgreSQL database with tables:
- **users**: Admin panel users
- **branches**: Restaurant locations
- **categories**: Menu categories
- **products**: Food items with pricing
- **banners**: Hero and promotional banners
- **homepage_sections**: All homepage content sections
- **testimonials**: Customer reviews
- **gallery**: Photo and video gallery
- **contact_inquiries**: Contact form submissions
- **franchise_inquiries**: Franchise leads
- **offers**: Discount codes and promotions
- **seo_pages**: Meta tags for each page

## Design Features
- Glassmorphism effects with gradient overlays
- 3D hover transformations on cards
- Smooth CSS animations
- Orange/gold color scheme (#E85A1E, #D4AF37)
- Dark luxury theme background
- Responsive design for all devices
- WhatsApp floating button
- Search modal
- Mobile-friendly navigation

## Technical Details
- **Backend**: PHP 8.4
- **Database**: PostgreSQL
- **Server**: Built-in PHP development server
- **Port**: 5000

## Key Features
- Dynamic product management with categories
- Full SEO optimization with meta tags
- Franchise inquiry system
- Contact form with database storage
- Admin dashboard with statistics
- Responsive image gallery with lightbox
- Testimonial slider
- Branch location management with Google Maps links
- Newsletter subscription form

## Admin Panel Features
- **Dashboard**: Overview statistics and recent activity
- **Products**: Full CRUD with variants, pricing, images
- **Categories**: Menu organization with icons
- **Homepage**: Edit all section titles and content
- **Banners**: Hero and promotional banners
- **Testimonials**: Customer reviews management
- **Gallery**: Photo and video uploads
- **Inquiries**: Contact and franchise lead management
- **Branches**: Location details and hours
- **SEO**: Page-level meta tags and descriptions

## Recent Changes
- December 2025: Initial project setup
- Created complete website structure with 6 pages
- Implemented admin panel with 10+ modules
- Generated and integrated product images
- Seeded database with sample data
- Made homepage content fully dynamic from admin
