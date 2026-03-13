# ПремиумДома - Luxury Architecture Website

A stunning, modern luxury architectural firm website with video background, glassmorphism effects, and smooth animations. Built with pure HTML, CSS, and JavaScript - no frameworks required.

![Website Preview](https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1200&q=80)

---

## 🎯 Project Overview

This is a high-end, professional website for a luxury architectural firm that specializes in custom home design and construction. The website features a full-screen video background, interactive project gallery, and modern glassmorphism design elements.

### Key Features Implemented ✅

1. **Glassmorphism Navigation Header**
   - Transparent backdrop-blur effect
   - Sticky header with scroll animations
   - Mobile-responsive hamburger menu
   - Search functionality
   - "Выбрать проект" (Select Project) CTA button

2. **Hero Section with Video Background**
   - Full-screen video background (placeholder provided)
   - Parallax scrolling effect
   - Central headline: "Мы строим не дома, мы строим лучшую жизнь"
   - Interactive filter bar with dropdowns (Style, Area, Bedrooms, Floors)
   - Animated scroll indicator

3. **Project Gallery**
   - 8 project cards with high-quality images
   - Hover zoom-in effects on images
   - "Подробнее" (More details) button appears on hover
   - Project categories: Houses, Saunas, Gazebos
   - Tab filtering system (Все, Дома, Бани, Беседки)

4. **Split-Screen Alternative Layout**
   - Left side: Company message with contact information
   - Right side: Scrolling list of project categories
   - Phone number with call functionality: 8 800 755 32 45
   - Social media icons (Instagram, Facebook, YouTube, VK)

5. **Services Section**
   - 4 service cards with icons
   - Hover animations and transitions
   - Services: Проектирование, Строительство, Дизайн интерьера, Ландшафтный дизайн

6. **Footer**
   - 4-column layout with company info, navigation, contacts, and social links
   - Fully responsive design
   - Copyright information

---

## 🎨 Design Specifications

### Color Palette
- **Charcoal Grey**: `#2C2C2C` - Primary text and backgrounds
- **Deep Black**: `#0a0a0a` - Dark sections
- **Off-White**: `#f8f8f8` - Text on dark backgrounds
- **Light Grey**: `#e0e0e0` - Secondary text
- **Gold Accent**: `#d4af37` - Highlights and CTAs

### Typography
- **Font Family**: Montserrat (Google Fonts)
- **Weights Used**: 300, 400, 500, 600, 700

### Animations
- Smooth fade-in effects on scroll
- Hover zoom on project images (1.15x scale)
- Parallax effect on video background
- Glassmorphism blur effects
- Category items slide-in animations
- Service cards stagger animations

---

## 📁 File Structure

```
project-root/
│
├── index.html              # Main HTML file with all sections
├── css/
│   └── style.css          # Complete stylesheet with animations
├── js/
│   └── script.js          # Interactive functionality and animations
└── README.md              # This file
```

---

## 🚀 Functional Entry Points

### Main Navigation
- **Home**: `#home` - Hero section with video background
- **About**: `#about` - Split-screen section with company info
- **Services**: `#services` - Services showcase
- **Projects**: `#projects` - Project gallery
- **Blog**: `#blog` - (Placeholder for future blog section)
- **Contacts**: `#contacts` - Footer with contact information

### Interactive Elements
1. **Filter System**: Select style, area, bedrooms, and floors to filter projects
2. **Project Tabs**: Filter projects by category (All, Houses, Saunas, Gazebos)
3. **Project Cards**: Click "Подробнее" button for project details
4. **Search Button**: Header search functionality
5. **CTA Button**: "Выбрать проект" scrolls to projects section
6. **Phone Number**: Click to call 8 800 755 32 45
7. **Social Links**: Instagram, Facebook, YouTube, VK

---

## 🎬 Video Background Setup

### Current Video
The website uses a placeholder architectural video from Pixabay:
```html
<video autoplay muted loop playsinline webkit-playsinline id="heroVideo">
    <source src="https://cdn.pixabay.com/vimeo/464608307/architecture-48942.mp4?width=1280&hash=..." type="video/mp4">
</video>
```

### How to Replace with Your Own Video

1. **Locate the video tag** in `index.html` (around line 39)
2. **Replace the `src` URL** with your own MP4 video URL
3. **Video Requirements**:
   - Format: MP4 (H.264 codec recommended)
   - Aspect Ratio: 16:9 recommended
   - Resolution: 1920x1080 or higher
   - File Size: Under 50MB for best performance
   - Duration: 20-60 seconds (looped)

**Example:**
```html
<source src="https://your-domain.com/videos/your-video.mp4" type="video/mp4">
```

### Video Hosting Options
- **YouTube** (not recommended for background - no direct MP4 link)
- **Vimeo** (requires premium account for background video)
- **Self-hosted** on your server
- **CDN Services**: Cloudinary, AWS S3, Azure Blob Storage
- **Free CDN**: Pixabay, Pexels (limited selection)

---

## 📱 Responsive Breakpoints

- **Desktop**: 1024px and above
- **Tablet**: 768px - 1023px
- **Mobile**: 480px - 767px
- **Small Mobile**: Below 480px

---

## ✨ Animation Features

### Scroll Animations
- Elements fade in as you scroll
- Staggered animations for cards and services
- Parallax effect on hero video background

### Hover Effects
- Project images zoom in (1.15x scale)
- Buttons change color and lift up
- Social icons transform and change color
- Service icons rotate 360°

### Interactive Transitions
- Smooth scroll to sections
- Filter dropdown animations
- Mobile menu slide-in
- Header background change on scroll

---

## 🛠️ Technologies Used

- **HTML5**: Semantic structure
- **CSS3**: Modern styling with:
  - Flexbox & Grid layouts
  - Glassmorphism effects (backdrop-filter)
  - CSS animations and transitions
  - CSS variables for theming
- **JavaScript (ES6+)**:
  - Intersection Observer API for scroll animations
  - Event listeners for interactions
  - Smooth scrolling
  - Dynamic filtering
- **Font Awesome**: Icons (v6.4.0)
- **Google Fonts**: Montserrat typography

---

## 🌐 Browser Compatibility

✅ **Fully Supported:**
- Chrome 88+
- Firefox 94+
- Safari 15.4+
- Edge 88+

⚠️ **Partial Support:**
- Safari 9-15.3 (backdrop-filter may need -webkit- prefix)
- Older browsers may not support glassmorphism effects

---

## 📋 Features Not Yet Implemented

### Future Enhancements

1. **Blog Section** (`#blog`)
   - Blog post grid
   - Individual post pages
   - Categories and tags

2. **Enhanced Search**
   - Real-time search results
   - Search suggestions
   - Filter by multiple criteria

3. **Project Detail Pages**
   - Full project galleries
   - Floor plans
   - Specifications
   - Client testimonials

4. **Contact Form**
   - Working contact form with validation
   - Email integration
   - File upload for project inquiries

5. **Backend Integration**
   - Database for projects
   - Admin panel for content management
   - Form submissions handling

6. **Additional Features**
   - Image lightbox gallery
   - Virtual tours / 3D models
   - Price calculator
   - Online consultation booking
   - Multi-language support (currently Russian only)

---

## 🎯 Recommended Next Steps

### Phase 1: Content Enhancement
1. Replace placeholder video with actual company video
2. Add real project images and descriptions
3. Update contact information and address
4. Add actual social media links

### Phase 2: Functionality
1. Implement working contact form
2. Create individual project detail pages
3. Add blog section with CMS
4. Implement real search functionality

### Phase 3: Optimization
1. Optimize images (WebP format)
2. Implement lazy loading for all images
3. Add loading animations
4. Minify CSS and JavaScript

### Phase 4: Backend & Database
1. Set up database for projects
2. Create admin panel
3. Implement user authentication
4. Add content management system

### Phase 5: SEO & Performance
1. Add meta tags and structured data
2. Implement sitemap
3. Optimize for Core Web Vitals
4. Add analytics tracking

---

## 📞 Support & Contact

For questions or support regarding this website template:

- **Email**: info@premiumdoma.ru
- **Phone**: 8 800 755 32 45
- **Address**: Москва, ул. Примерная, д. 1

---

## 📄 License

This is a custom website template created for ПремиумДома. All rights reserved.

---

## 🙏 Credits

- **Design Inspiration**: Modern luxury architectural websites
- **Images**: Unsplash (placeholder images)
- **Video**: Pixabay (placeholder video)
- **Icons**: Font Awesome
- **Fonts**: Google Fonts (Montserrat)

---

**Built with ❤️ for ПремиумДома - Строим лучшую жизнь**

*Last Updated: 2024*
