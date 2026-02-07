# Quick Start Guide - Architect Portfolio Theme

## 🚀 Fast Setup (5 Minutes)

### 1. Activate Theme
```
WordPress Admin → Appearance → Themes → Activate "Architect Portfolio"
```

### 2. Fix Permalinks
```
Settings → Permalinks → Select "Post name" → Save Changes
```

### 3. Set Homepage
```
Settings → Reading → Static page → Choose "Home" (create if needed) → Save
```

### 4. Configure Hero (Customize)
```
Appearance → Customize → Hero Section
- Title: "Architecture & Design Portfolio"
- Subtitle: "Crafting spaces that inspire"
- Button 1 URL: /projects/
- Button 2 URL: [Upload CV, paste link]
→ Publish
```

### 5. Add First Project
```
Projects → Add New
- Title: "Modern Villa Design"
- Content: Write with headings (Concept, Process, etc.)
- Featured Image: Upload main image
- Project Details: Fill year, location, role, tools
- Categories: Check category
- Excerpt: Short description
→ Publish
```

**Done!** View your site.

---

## 📁 Theme Files Overview

### Core
- `style.css` - All theme styles (blueprint hero, cards, etc.)
- `functions.php` - CPT, taxonomy, meta boxes, customizer
- `header.php` - Navigation and header
- `footer.php` - Footer with social links

### Templates
- `front-page.php` - Homepage with hero + featured projects
- `archive-project.php` - All projects page
- `single-project.php` - Project case study with sidebar
- `taxonomy-project_category.php` - Filtered by category
- `page-about.php` - About page template
- `page-contact.php` - Contact page template
- `page.php` - Default page template

### JavaScript
- `js/theme.js` - Category tabs (AJAX), lightbox, mobile menu

### Template Parts
- `template-parts/content-project-card.php` - Project card component

---

## 🎨 Key Features

### ✅ No Plugins Required
- Custom Post Type (Projects) - built-in
- Custom Taxonomy (Categories) - built-in
- Custom Fields (Meta Box) - built-in
- Lightbox Gallery - built-in JS
- Category Filtering - AJAX built-in

### ✅ Bootstrap 5
- CDN loaded (v5.3.2)
- Responsive grid system
- Cards, buttons, navigation
- Mobile-first design

### ✅ Classic Editor
- Write content normally
- Use headings (H2, H3) for structure
- Insert images with "Add Media"
- Create galleries easily

### ✅ Category Tabs
- Auto-generated from categories
- AJAX filtering (smooth)
- Fallback to normal links (no JS)
- Accessible keyboard nav

### ✅ Lightbox Gallery
- Vanilla JS (no plugins)
- Works with WP galleries
- Keyboard navigation (arrows, ESC)
- Mobile friendly

### ✅ Blueprint Hero
- Animated grid background
- CSS-only animation
- Customizable via Customizer
- Responsive design

---

## 📝 Content Workflow

### Adding a Project (Step-by-Step)

1. **Go to Projects → Add New**

2. **Enter Title**
   ```
   Modern Villa Design
   ```

3. **Write Content** (Use headings!)
   ```
   ## Concept
   Design philosophy and inspiration...

   ## Process
   Design methodology and approach...

   ## Drawings
   [Insert gallery or images]

   ## Final Renders
   [Insert gallery]
   ```

4. **Add Images**
   - Single: "Add Media" → Upload → Insert
   - Gallery: "Add Media" → "Create Gallery" → Select images → Insert

5. **Set Featured Image**
   - Right sidebar → "Set featured image"
   - Upload or choose image

6. **Fill Project Details**
   ```
   Year: 2023
   Location: New York, USA
   Typology: Residential
   Role: Lead Designer
   Tools: Revit, AutoCAD, SketchUp, Photoshop
   Status: Completed
   ```

7. **Select Category**
   - Right sidebar → Check category

8. **Add Excerpt**
   ```
   A modern villa featuring sustainable design...
   ```

9. **Publish!**

---

## 🎯 Customizer Settings

### Access
```
Appearance → Customize
```

### Hero Section
```
Title: Main headline
Subtitle: Tagline
CTA Button 1 Text: "View Portfolio"
CTA Button 1 URL: /projects/
CTA Button 2 Text: "Download CV"
CTA Button 2 URL: [CV PDF link]
```

### Contact Info
```
Email: your@email.com
Phone: +1 234 567 8900
Location: City, Country
```

### Social Links
```
LinkedIn: https://linkedin.com/in/you
Instagram: https://instagram.com/you
Behance: https://behance.net/you
```

---

## 🎨 Customization Tips

### Change Colors
Edit `style.css` lines 17-23:
```css
:root {
  --primary-color: #1a1a1a;     /* Text */
  --accent-color: #0066cc;      /* Links */
  --light-bg: #f8f9fa;          /* Backgrounds */
}
```

### Change Font
Edit `functions.php` line ~420, then update CSS.

### Add Logo
```
Appearance → Customize → Site Identity → Select Logo
```

---

## 🐛 Troubleshooting

### Projects show 404
```
Fix: Settings → Permalinks → Save Changes
```

### Images not showing
```
Fix: Set featured image on each project
Fix: Check Media Library uploads
```

### Tabs not filtering
```
Fix: Clear browser cache
Fix: Check JS console (F12) for errors
```

### Lightbox not working
```
Fix: Ensure gallery uses "Link to: Media File"
Fix: Clear browser cache
```

---

## 📱 Mobile Testing

- Menu toggles correctly
- Hero is readable
- Project cards stack nicely
- Tabs scroll horizontally (if many)
- Lightbox works with touch
- Footer links accessible

---

## ✨ Best Practices

### Images
- Resize before upload (max 2000px)
- Compress (TinyPNG.com)
- Use JPG for photos
- Add alt text (accessibility)

### Projects
- 6-12 images per project (performance)
- Clear headings (Concept, Process, etc.)
- Short excerpts (2-3 sentences)
- Consistent categories

### Content
- Use H2 for main sections
- Use H3 for subsections
- Break text into paragraphs
- Add galleries for visuals

---

## 📚 Documentation Files

- `README.md` - Full documentation
- `INSTALLATION.md` - Detailed setup guide
- `CHANGELOG.md` - Version history
- This file - Quick reference

---

## 🎓 Learning Resources

- **WordPress**: https://wordpress.org/support/
- **Classic Editor**: https://wordpress.org/support/article/writing-posts/
- **Bootstrap 5**: https://getbootstrap.com/docs/5.3/
- **Theme Files**: Read inline comments in code

---

## ⚡ Performance

After setup, install:
1. **WP Super Cache** - Caching
2. **Autoptimize** - Minify CSS/JS
3. **Smush** - Image optimization
4. **UpdraftPlus** - Backups

---

## 🎉 You're Ready!

Your architecture portfolio theme is complete and ready to use!

**Next Steps:**
1. Add 6-8 projects
2. Write About page
3. Add Contact info
4. Upload CV
5. Share your portfolio! 🏛️

---

**Theme Version**: 1.0.0  
**Last Updated**: February 2026

For detailed documentation, see `README.md`
