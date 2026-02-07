# Architect Portfolio WordPress Theme

A modern, minimal WordPress theme designed specifically for architecture graduate portfolios. Features a custom project post type, Bootstrap 5 integration, category filtering with AJAX, and a built-in lightbox gallery system.

## Features

- ✅ **Custom Post Type**: Projects with custom fields (no plugins required)
- ✅ **Custom Taxonomy**: Project categories (Interior Design, Building Design, Urban Design, etc.)
- ✅ **Bootstrap 5**: Modern, responsive layout system
- ✅ **Classic Editor**: All content editable using WordPress Classic Editor
- ✅ **Category Tabs**: Filter projects by category with smooth AJAX loading
- ✅ **Lightbox Gallery**: Built-in vanilla JavaScript lightbox for image galleries
- ✅ **Blueprint Hero**: Unique animated grid background on homepage
- ✅ **Customizer Settings**: Easy theme configuration without code
- ✅ **Mobile Responsive**: Perfect on all devices
- ✅ **No Plugins Required**: Everything built into the theme

## Requirements

- WordPress 5.8 or higher
- PHP 7.4 or higher
- MySQL 5.6 or higher

## Installation

### Method 1: Upload via WordPress Admin

1. Download the theme folder
2. Create a ZIP file of the `architect-theme` folder
3. Go to WordPress Admin → Appearance → Themes → Add New
4. Click "Upload Theme" and select your ZIP file
5. Click "Install Now" and then "Activate"

### Method 2: Manual Installation (FTP)

1. Download the theme folder
2. Upload the `architect-theme` folder to `/wp-content/themes/`
3. Go to WordPress Admin → Appearance → Themes
4. Activate "Architect Portfolio"

## Initial Setup

### Step 1: Configure Permalinks

1. Go to **Settings → Permalinks**
2. Select "Post name" or any custom structure
3. Click "Save Changes"

This ensures project URLs work correctly.

### Step 2: Create Pages

Create the following pages:

1. **Home** (Leave content blank or add welcome text)
2. **About** (Add your bio, education, experience)
3. **Contact** (Add contact information)

### Step 3: Set Homepage

1. Go to **Settings → Reading**
2. Select "A static page" for homepage displays
3. Choose "Home" as Homepage
4. Click "Save Changes"

### Step 4: Create Menus

1. Go to **Appearance → Menus**
2. Create a new menu named "Primary Menu"
3. Add pages: Home, Projects (auto-generated), About, Contact
4. Assign to "Primary Menu" location
5. Create another menu for "Footer Menu" (optional)
6. Save

### Step 5: Configure Theme Settings

Go to **Appearance → Customize**:

#### Hero Section
- **Hero Title**: Your main headline (e.g., "Architecture & Design Portfolio")
- **Hero Subtitle**: Tagline (e.g., "Crafting spaces that inspire and innovate")
- **CTA Button 1 Text**: First button text (e.g., "View Portfolio")
- **CTA Button 1 URL**: Link to projects page (e.g., `/projects/`)
- **CTA Button 2 Text**: Second button text (e.g., "Download CV")
- **CTA Button 2 URL**: Upload your CV to Media Library and paste URL here

#### Contact Information
- **Email Address**: Your email
- **Phone Number**: Your phone
- **Location**: Your city/country

#### Social Links
- **LinkedIn URL**: Your LinkedIn profile
- **Instagram URL**: Your Instagram
- **Behance URL**: Your Behance portfolio

Click "Publish" to save all changes.

## Adding Projects

### Step 1: Create Project Categories

1. Go to **Projects → Categories**
2. Add categories like:
   - Interior Design
   - Building Design
   - Urban Design
   - Landscape
   - Research/Thesis
3. Click "Add New Category" for each

### Step 2: Add a New Project

1. Go to **Projects → Add New**
2. Enter project title (e.g., "Modern Villa Design")

#### Content (Classic Editor)

Use the Classic Editor to write your project case study with headings:

```
## Concept
Write about the design concept and inspiration...

## Process
Describe the design process and methodology...

## Drawings
Add technical drawings and plans here...

## Final Renders
Show the final visualization...
```

#### Add Images

- **Featured Image**: Set a hero image (will show on cards and project header)
- **Gallery**: Use the "Add Media" button to insert galleries
  - Click "Create Gallery"
  - Select multiple images
  - Click "Create New Gallery"
  - Set columns (3-4 recommended)
  - Insert into post

The lightbox will automatically work with all gallery images.

#### Project Details (Meta Box)

Scroll down to the "Project Details" box and fill in:

- **Year**: 2023
- **Location**: New York, USA
- **Typology**: Residential
- **Role**: Lead Designer
- **Tools/Software**: Revit, AutoCAD, SketchUp, Photoshop, V-Ray
- **Status**: Completed (or In Progress, Concept, Academic)
- **PDF Attachment URL**: Upload a PDF portfolio/presentation to Media Library and paste URL

#### Categories

Select one or more categories from the "Project Categories" box on the right.

#### Excerpt

Add a short description (2-3 sentences) that will show on project cards.

Click "Publish".

## Using the Classic Editor

### Headings

Use headings to structure your content:

- Heading 2 (H2) for main sections: Concept, Process, Drawings, etc.
- Heading 3 (H3) for sub-sections

### Images

1. Click "Add Media"
2. Upload or select images
3. Set "Alt Text" for accessibility
4. Choose "Large" or "Full Size"
5. Insert into post

### Galleries

1. Click "Add Media"
2. Click "Create Gallery"
3. Select multiple images (hold Ctrl/Cmd)
4. Click "Create New Gallery"
5. Arrange images by dragging
6. Set columns: 3 or 4
7. Insert into post

**Lightbox will automatically work!**

### Text Formatting

- **Bold**: Select text and click B
- *Italic*: Select text and click I
- Lists: Click bullet or numbered list icons
- Links: Select text and click link icon

## Theme Structure

```
architect-theme/
├── style.css                 # Main stylesheet with all theme CSS
├── functions.php             # Theme functions, CPT, taxonomy, meta boxes
├── header.php                # Site header and navigation
├── footer.php                # Site footer
├── index.php                 # Blog index
├── front-page.php            # Homepage with hero and featured projects
├── page.php                  # Default page template
├── page-about.php            # About page template
├── page-contact.php          # Contact page template
├── archive-project.php       # Projects archive page
├── single-project.php        # Single project case study
├── taxonomy-project_category.php  # Category filtered view
├── 404.php                   # 404 error page
├── sidebar.php               # Sidebar (for blog)
├── searchform.php            # Search form
├── js/
│   └── theme.js              # JavaScript for tabs, lightbox, animations
├── template-parts/
│   ├── content.php           # Blog post template
│   ├── content-none.php      # No results template
│   └── content-project-card.php  # Project card component
└── README.md                 # This file
```

## Customization

### Colors

Edit `style.css` and modify the CSS variables:

```css
:root {
  --primary-color: #1a1a1a;      /* Main text color */
  --secondary-color: #666;        /* Secondary text */
  --accent-color: #0066cc;        /* Links and accents */
  --light-bg: #f8f9fa;            /* Light backgrounds */
  --border-color: #e0e0e0;        /* Borders */
  --blueprint-blue: #0066cc;      /* Blueprint grid color */
}
```

### Typography

Change fonts in the Google Fonts enqueue (functions.php line ~420):

```php
wp_enqueue_style( 
    'google-fonts', 
    'https://fonts.googleapis.com/css2?family=YOUR-FONT:wght@300;400;500;600;700&display=swap'
);
```

Then update CSS:

```css
body {
  font-family: 'YOUR-FONT', sans-serif;
}
```

### Logo

1. Go to **Appearance → Customize → Site Identity**
2. Click "Select Logo"
3. Upload your logo (PNG with transparency recommended)
4. Click "Publish"

## Features Guide

### Category Tabs

- Tabs automatically populate from your project categories
- Click a tab to filter projects
- AJAX loading for smooth experience
- Fallback to regular links if JavaScript disabled

### Lightbox Gallery

- Automatically works with WordPress galleries
- Click any gallery image to open lightbox
- Navigate with:
  - Arrow keys (←/→)
  - Navigation buttons
  - Escape key to close
- Fully keyboard accessible

### Sticky Sidebar

Project details sidebar automatically sticks when scrolling on single project pages.

### Mobile Menu

- Hamburger menu on mobile devices
- Smooth animations
- Click outside to close

### Blueprint Hero Background

Animated grid background with subtle movement. To disable animation, remove this CSS from style.css:

```css
@keyframes blueprintMove { ... }
```

## Troubleshooting

### Projects Don't Show

1. Make sure you've published projects (not drafts)
2. Go to Settings → Permalinks and click "Save Changes"
3. Clear browser cache

### Category Tabs Not Working

1. Check JavaScript is enabled in browser
2. Check browser console for errors (F12)
3. Ensure jQuery is loaded (should be by default)

### Images Not Showing

1. Check images are uploaded and attached to posts
2. Regenerate thumbnails (use plugin like "Regenerate Thumbnails")
3. Check file permissions on uploads folder

### Lightbox Not Opening

1. Clear browser cache
2. Check JavaScript console for errors
3. Ensure images are properly inserted in content

### 404 on Projects

Go to **Settings → Permalinks** and click "Save Changes" to flush rewrite rules.

## Performance Tips

1. **Optimize Images**: Use tools like TinyPNG before uploading
2. **Lazy Loading**: WordPress 5.5+ enables this by default
3. **Caching Plugin**: Install WP Super Cache or W3 Total Cache
4. **CDN**: Consider Cloudflare for faster asset delivery
5. **Limit Gallery Images**: Use 6-12 images per project for best performance

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile Safari (iOS 12+)
- Chrome Mobile (Android 8+)

## Accessibility

Theme follows WCAG 2.1 AA standards:

- ✅ Semantic HTML5 markup
- ✅ ARIA labels on interactive elements
- ✅ Keyboard navigation support
- ✅ Skip to content link
- ✅ Alt text on images (add when uploading)
- ✅ Color contrast compliance

## Credits

- **Bootstrap 5**: https://getbootstrap.com/
- **Font Awesome**: https://fontawesome.com/
- **Google Fonts (Inter)**: https://fonts.google.com/

## Support

For theme issues or questions:

1. Check this README
2. Review WordPress Codex: https://codex.wordpress.org/
3. Check theme files for inline comments

## License

This theme is licensed under GNU General Public License v2 or later.

---

**Theme Version**: 1.0.0  
**Last Updated**: February 2026  
**Author**: Architect Theme  

Enjoy building your architecture portfolio! 🏛️
