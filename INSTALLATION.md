# Architect Portfolio Theme - Quick Installation Guide

## Installation Steps

### 1. Upload and Activate Theme

**Option A: WordPress Admin Panel**
```
1. Zip the 'architect-theme' folder
2. Go to WordPress Admin → Appearance → Themes
3. Click "Add New" → "Upload Theme"
4. Choose the ZIP file and click "Install Now"
5. Click "Activate"
```

**Option B: FTP/File Manager**
```
1. Upload the 'architect-theme' folder to /wp-content/themes/
2. Go to WordPress Admin → Appearance → Themes
3. Find "Architect Portfolio" and click "Activate"
```

### 2. Configure Permalinks (IMPORTANT!)

```
Go to: Settings → Permalinks
Select: "Post name" (or custom structure)
Click: "Save Changes"
```

**Why?** This enables pretty URLs for projects like `/projects/modern-villa/`

### 3. Create Required Pages

Create these pages (Pages → Add New):

| Page Title | Template | Content |
|------------|----------|---------|
| Home | Default | Leave blank or add intro text |
| About | About Page | Your bio, education, skills |
| Contact | Contact Page | Add contact form or info |

### 4. Set Static Homepage

```
Go to: Settings → Reading
Choose: "A static page"
Homepage: Select "Home"
Click: "Save Changes"
```

### 5. Create Navigation Menu

```
Go to: Appearance → Menus
1. Create new menu: "Primary Menu"
2. Add pages:
   - Home
   - Projects (Custom Link: /projects/)
   - About
   - Contact
3. Assign to: "Primary Menu" location
4. Save Menu
```

### 6. Configure Theme Settings

Go to **Appearance → Customize**:

#### Hero Section Settings
```
Hero Title: "Architecture & Design Portfolio"
Hero Subtitle: "Crafting spaces that inspire and innovate"

Button 1 Text: "View Portfolio"
Button 1 URL: /projects/

Button 2 Text: "Download CV"
Button 2 URL: [Upload CV to Media Library, paste URL]
```

#### Contact Information
```
Email: your@email.com
Phone: +1 (234) 567-8900
Location: New York, USA
```

#### Social Links
```
LinkedIn: https://linkedin.com/in/yourprofile
Instagram: https://instagram.com/yourprofile
Behance: https://behance.net/yourprofile
```

Click **"Publish"** to save.

### 7. Add Logo (Optional)

```
Go to: Appearance → Customize → Site Identity
Click: "Select Logo"
Upload: Your logo (PNG recommended, 200x60px)
Click: "Publish"
```

## Adding Your First Project

### Step 1: Create Categories

```
Go to: Projects → Categories
Add these categories:
  - Interior Design
  - Building Design
  - Urban Design
  - Landscape
  - Research/Thesis
```

### Step 2: Add Project

```
Go to: Projects → Add New
Title: "Modern Villa Design"
```

### Step 3: Write Content (Classic Editor)

Structure your content with headings:

```
## Concept

The Modern Villa project reimagines contemporary residential architecture 
through sustainable design principles and innovative spatial planning.

## Process

The design process began with extensive site analysis...
[Add your content here]

## Drawings

[Insert images or gallery here]

## Final Renders

[Insert gallery here]
```

### Step 4: Add Featured Image

```
Right sidebar → "Set featured image"
Upload or select image (minimum 800x600px)
```

### Step 5: Fill Project Details

Scroll to "Project Details" box:

```
Year: 2023
Location: New York, USA
Typology: Residential
Role: Lead Designer
Tools/Software: Revit, AutoCAD, SketchUp, Photoshop, V-Ray
Status: Completed
PDF Attachment URL: [Optional - upload PDF to Media, paste URL]
```

### Step 6: Select Category

```
Right sidebar → "Project Categories"
Check: Interior Design (or relevant category)
```

### Step 7: Add Excerpt

```
Excerpt box (below editor):
"A modern residential villa featuring sustainable design 
principles and innovative spatial planning."
```

### Step 8: Publish

```
Click: "Publish" button
```

## Adding Image Galleries

### Method 1: WordPress Gallery (Recommended)

```
1. Position cursor where you want the gallery
2. Click "Add Media" button
3. Click "Create Gallery" (left sidebar)
4. Select 6-12 images (Ctrl/Cmd + Click)
5. Click "Create New Gallery" button
6. Arrange images by dragging
7. Settings:
   - Columns: 3 or 4
   - Size: Large
   - Link to: Media File
8. Click "Insert Gallery"
```

**Lightbox works automatically!**

### Method 2: Individual Images

```
1. Click "Add Media"
2. Upload or select image
3. Alt Text: Describe the image
4. Alignment: None or Center
5. Size: Large or Full Size
6. Click "Insert into post"
```

## Testing Your Theme

### Checklist

- [ ] Homepage loads with hero section
- [ ] Hero buttons work correctly
- [ ] Projects page shows all projects
- [ ] Category tabs filter projects
- [ ] Single project page displays correctly
- [ ] Project details sidebar shows meta info
- [ ] Gallery images open in lightbox
- [ ] Lightbox navigation works (arrows, keyboard)
- [ ] Mobile menu toggles correctly
- [ ] Footer displays social links
- [ ] All pages (About, Contact) load correctly

### Test on Mobile

```
1. Open site on phone/tablet
2. Test menu toggle
3. Test project filtering
4. Test lightbox
5. Check image loading
```

## Common Setup Issues

### Issue: Projects show 404 error

**Solution:**
```
Go to: Settings → Permalinks
Click: "Save Changes" (flush rewrite rules)
```

### Issue: Category tabs don't filter

**Solution:**
1. Check JavaScript console (F12) for errors
2. Clear browser cache
3. Ensure jQuery is loaded

### Issue: Featured images not showing

**Solution:**
1. Set featured image on each project
2. Regenerate thumbnails (use "Regenerate Thumbnails" plugin)
3. Check upload permissions

### Issue: Lightbox doesn't open

**Solution:**
1. Clear browser cache
2. Ensure images in gallery use "Link to: Media File"
3. Check JavaScript console for errors

## Next Steps

### Populate Content

1. **Add 6-8 projects** to showcase your best work
2. **Write About page** with your background, education, skills
3. **Add Contact page** content with contact form or information
4. **Upload CV** to Media Library and link in Customizer

### Optimize Images

Before uploading:
```
- Resize to appropriate dimensions (max 2000px wide)
- Compress with TinyPNG.com or similar
- Use JPG for photos, PNG for graphics
- Keep file sizes under 500KB
```

### SEO Optimization

1. Install **Yoast SEO** or **Rank Math** plugin
2. Set meta descriptions for projects
3. Add alt text to all images
4. Create XML sitemap

### Performance

1. Install caching plugin (WP Super Cache or W3 Total Cache)
2. Enable lazy loading for images
3. Minify CSS/JS (Autoptimize plugin)
4. Use CDN (Cloudflare)

### Backup

1. Install **UpdraftPlus** backup plugin
2. Set automatic daily backups
3. Store backups off-site (Google Drive, Dropbox)

## File Structure Reference

```
architect-theme/
├── style.css                      # Main theme stylesheet
├── functions.php                  # Theme functions & features
├── header.php                     # Header & navigation
├── footer.php                     # Footer
├── front-page.php                 # Homepage template
├── archive-project.php            # Projects listing
├── single-project.php             # Project case study
├── taxonomy-project_category.php  # Category archive
├── page.php                       # Default page
├── page-about.php                 # About template
├── page-contact.php               # Contact template
├── index.php                      # Blog index
├── 404.php                        # Error page
├── sidebar.php                    # Sidebar
├── searchform.php                 # Search form
├── js/
│   └── theme.js                   # Theme JavaScript
├── template-parts/
│   ├── content.php                # Post template
│   ├── content-none.php           # No results
│   └── content-project-card.php   # Project card
└── README.md                      # Documentation
```

## Quick Reference: Admin URLs

```
Dashboard:        /wp-admin/
Add Project:      /wp-admin/post-new.php?post_type=project
Categories:       /wp-admin/edit-tags.php?taxonomy=project_category&post_type=project
Pages:            /wp-admin/edit.php?post_type=page
Menus:            /wp-admin/nav-menus.php
Customizer:       /wp-admin/customize.php
Permalinks:       /wp-admin/options-permalink.php
```

## Support Resources

- **WordPress Codex**: https://codex.wordpress.org/
- **Classic Editor Guide**: https://wordpress.org/support/article/writing-posts/
- **Bootstrap 5 Docs**: https://getbootstrap.com/docs/5.3/
- **Theme README**: See README.md in theme folder

---

**Installation Time**: ~15 minutes  
**Content Setup**: ~2-3 hours (depending on number of projects)

Need help? Check the full README.md for detailed documentation.
