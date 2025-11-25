# WRITERS Content Management System (CMS)

## Overview

The WRITERS system now includes a comprehensive Content Management System that allows administrators to manage static page content without requiring code changes. This lightweight CMS enables easy editing of homepage, about us, contact, and services pages through a user-friendly interface.

## Features

### 🎯 Core Functionality
- **Page Content Management**: Manage content for Homepage, About Us, Contact, and Services pages
- **Content Types**: Support for text, images, lists, and HTML content
- **Drag & Drop Reordering**: Easy content organization with visual reordering
- **Real-time Preview**: See changes immediately on the frontend
- **Version Control**: Track content changes and updates
- **Role-based Access**: Only administrators can manage content

### 📝 Content Types Supported

1. **Text Content**: Simple text blocks for titles, descriptions, and paragraphs
2. **Image Content**: Images with alt text for accessibility
3. **List Content**: Structured lists with customizable items
4. **HTML Content**: Rich HTML content for advanced formatting

### 🎨 Admin Interface Features

- **Intuitive Dashboard**: Clean, organized interface for content management
- **Bulk Operations**: Manage multiple content items efficiently
- **Search & Filter**: Quickly find specific content sections
- **Status Management**: Activate/deactivate content items
- **Metadata Support**: Additional structured data for content

## Database Structure

### Page Contents Table

```sql
CREATE TABLE page_contents (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    page_type VARCHAR(255) NOT NULL,           -- 'homepage', 'about', 'contact', 'services'
    section_key VARCHAR(255) NOT NULL,         -- 'hero', 'mission', 'values', etc.
    content_type VARCHAR(255) NOT NULL,        -- 'text', 'image', 'list', 'html'
    content TEXT NULL,                         -- Main content
    title VARCHAR(255) NULL,                   -- Content title
    subtitle VARCHAR(255) NULL,                -- Content subtitle
    image_url VARCHAR(255) NULL,               -- Image URL
    image_alt VARCHAR(255) NULL,               -- Image alt text
    metadata JSON NULL,                        -- Additional structured data
    sort_order INT DEFAULT 0,                 -- Display order
    is_active BOOLEAN DEFAULT TRUE,           -- Visibility status
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    UNIQUE KEY unique_page_section (page_type, section_key),
    KEY idx_page_active_sort (page_type, is_active, sort_order)
);
```

## API Endpoints

### Admin Routes (Protected)

```
GET    /admin/page-content              - List all page content
GET    /admin/page-content/create       - Create new content form
POST   /admin/page-content              - Store new content
GET    /admin/page-content/{id}/edit    - Edit content form
PUT    /admin/page-content/{id}         - Update content
DELETE /admin/page-content/{id}         - Delete content
POST   /admin/page-content/reorder      - Reorder content items
PATCH  /admin/page-content/{id}/toggle-status - Toggle active status
```

### Public Routes

```
GET    /services                        - Services page with CMS content
GET    /about                          - About page with CMS content
GET    /contact                        - Contact page with CMS content
```

## Usage Guide

### For Administrators

1. **Accessing the CMS**
   - Log in as an administrator
   - Navigate to Admin Dashboard
   - Click on "Page Content" in Quick Actions

2. **Managing Content**
   - View all content organized by page type
   - Use the reorder feature to organize content
   - Toggle content visibility with the eye icon
   - Edit content by clicking the edit button

3. **Creating New Content**
   - Click "Add Content" button
   - Select page type (homepage, about, contact, services)
   - Choose content type (text, image, list, html)
   - Fill in the required fields
   - Set sort order for display sequence
   - Save the content

4. **Content Types Explained**
   - **Text**: Simple text content for titles and descriptions
   - **Image**: Images with URL and alt text for accessibility
   - **List**: Structured lists with multiple items
   - **HTML**: Rich HTML content for advanced formatting

### For Developers

#### Using CMS Content in Vue Components

```vue
<script setup lang="ts">
const props = defineProps<{
    pageContent?: any[];
}>();

// Get content by section key
const getContent = (sectionKey: string) => {
    if (!props.pageContent) return null;
    return props.pageContent.find(content => content.section_key === sectionKey);
};

// Get content value or fallback
const getContentValue = (sectionKey: string, fallback: string = '') => {
    const content = getContent(sectionKey);
    return content?.content || fallback;
};

// Get content title or fallback
const getContentTitle = (sectionKey: string, fallback: string = '') => {
    const content = getContent(sectionKey);
    return content?.title || fallback;
};
</script>

<template>
    <h1>{{ getContentTitle('hero_title', 'Default Title') }}</h1>
    <p>{{ getContentValue('hero_subtitle', 'Default subtitle') }}</p>
</template>
```

#### Using CMS Content in Controllers

```php
use App\Models\PageContent;

// Get all content for a page
$content = PageContent::getPageContent('homepage');

// Get specific content by section
$heroContent = PageContent::getContent('homepage', 'hero_title');

// Pass to view
return Inertia::render('Welcome', [
    'pageContent' => $content,
]);
```

## Content Structure Examples

### Homepage Content
- `hero_title`: Main headline
- `hero_subtitle`: Supporting text
- `services_intro`: Services section introduction

### About Page Content
- `hero_title`: Page title
- `mission_title`: Mission statement
- `values_title`: Values section title
- `values_list`: List of core values
- `stats_title`: Statistics section title

### Contact Page Content
- `hero_title`: Contact page title
- `contact_info_title`: Contact information section
- `contact_details`: Contact details list
- `faq_title`: FAQ section title

### Services Page Content
- `hero_title`: Services page title
- `services_intro`: Services introduction
- `cta_title`: Call-to-action title

## Security Features

- **Role-based Access**: Only administrators can manage content
- **Input Validation**: All content is validated before storage
- **XSS Protection**: HTML content is sanitized
- **CSRF Protection**: All forms include CSRF tokens
- **SQL Injection Prevention**: Using Eloquent ORM with parameterized queries

## Performance Considerations

- **Database Indexing**: Optimized queries with proper indexes
- **Caching**: Content can be cached for better performance
- **Image Optimization**: Images should be optimized before upload
- **Content Compression**: Large content blocks are handled efficiently

## Troubleshooting

### Common Issues

1. **Content Not Displaying**
   - Check if content is marked as active
   - Verify the section_key matches exactly
   - Ensure the page is using the CMS content

2. **Images Not Loading**
   - Verify image URLs are correct and accessible
   - Check if images are properly uploaded
   - Ensure alt text is provided for accessibility

3. **Content Not Saving**
   - Check form validation errors
   - Ensure all required fields are filled
   - Verify user has admin permissions

### Debug Mode

Enable debug mode in Laravel to see detailed error messages:

```php
// In .env file
APP_DEBUG=true
```

## Future Enhancements

- **Rich Text Editor**: WYSIWYG editor for HTML content
- **Image Upload**: Direct image upload functionality
- **Content Templates**: Pre-built content templates
- **Version History**: Track all content changes
- **Multi-language Support**: Content in multiple languages
- **Content Scheduling**: Schedule content publication
- **Analytics Integration**: Track content performance

## Support

For technical support or questions about the CMS:

1. Check this documentation first
2. Review the Laravel logs for errors
3. Contact the development team
4. Create an issue in the project repository

---

**Note**: This CMS is designed to be lightweight and easy to use while providing powerful content management capabilities. Regular backups of the database are recommended to prevent data loss.
