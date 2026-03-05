# Piphan Rose Educational Center — Laravel Twill CMS

A production-ready School Website CMS built with **Laravel 11** and **Area17 Twill v3**.

---

## 🏗️ Architecture Overview

```
piphan-rose-cms/
├── app/
│   ├── Http/Controllers/
│   │   ├── Front/           ← Public website controllers
│   │   │   ├── HomeController.php
│   │   │   ├── NewsController.php
│   │   │   ├── ProgrammeController.php
│   │   │   └── EnquiryController.php
│   │   └── Twill/           ← CMS admin controllers (one per content type)
│   │       ├── NewsController.php
│   │       ├── EventController.php
│   │       ├── NoticeController.php
│   │       ├── ProgrammeController.php
│   │       ├── StaffMemberController.php
│   │       ├── TestimonialController.php
│   │       ├── GalleryItemController.php
│   │       └── EnquiryController.php
│   ├── Models/              ← Eloquent models with Twill traits
│   │   ├── Page.php
│   │   ├── News.php
│   │   ├── Event.php
│   │   ├── Notice.php
│   │   ├── Programme.php
│   │   ├── StaffMember.php
│   │   ├── Testimonial.php
│   │   ├── GalleryItem.php
│   │   └── Enquiry.php
│   └── Repositories/        ← Twill module repositories
├── config/
│   └── twill.php            ← CMS navigation & block config
├── database/
│   ├── migrations/          ← All table schemas
│   └── seeders/             ← Sample content seeders
├── resources/views/
│   ├── front/
│   │   ├── layouts/app.blade.php
│   │   ├── pages/
│   │   │   ├── home.blade.php
│   │   │   ├── news.blade.php
│   │   │   ├── news-single.blade.php
│   │   │   └── programmes.blade.php
│   │   └── partials/
│   │       ├── nav.blade.php
│   │       ├── footer.blade.php
│   │       └── top-banner.blade.php
│   └── twill/               ← Custom Twill view overrides
└── routes/
    ├── web.php              ← Public routes
    └── admin.php            ← Twill admin routes
```

---

## 🚀 Installation Guide

### 1. Clone & Install Dependencies

```bash
git clone https://github.com/your-org/piphan-rose-cms.git
cd piphan-rose-cms
composer install
npm install
```

### 2. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
APP_NAME="Piphan Rose Educational Center"
APP_URL=http://piphanrose.test

DB_CONNECTION=mysql
DB_DATABASE=piphan_rose_cms
DB_USERNAME=root
DB_PASSWORD=your_password

ADMIN_APP_PATH=admin
ADMIN_APP_URL=http://piphanrose.test/admin
```

### 3. Database Setup

```bash
# Create the database
mysql -u root -p -e "CREATE DATABASE piphan_rose_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Run all migrations (Laravel + Twill)
php artisan migrate

# Install Twill (creates super admin & publishes assets)
php artisan twill:superadmin

# Seed with sample school content
php artisan db:seed
```

### 4. Build Frontend Assets

```bash
npm run build
# or for development:
npm run dev
```

### 5. Storage & Symlink

```bash
php artisan storage:link
```

### 6. Run the Application

```bash
php artisan serve
# or with Laravel Valet: valet link piphan-rose
```

---

## 🖥️ CMS Access

Navigate to `/admin` and log in with the superadmin credentials created in step 3.

### The 4 CMS Hubs

| Hub | Purpose | Modules |
|-----|---------|---------|
| **Content Hub** | Manage all website text & media | Pages, News, Events, Notices |
| **Academic Hub** | Manage educational content | Programmes, Departments, Staff, Testimonials |
| **Admissions Hub** | Handle enquiries & admissions info | Admissions Settings, Enquiries |
| **Media Hub** | Photo gallery & file management | Gallery, Media Library |

---

## ✏️ What Can Be Edited in the CMS

### Homepage (Settings → Homepage)
- Hero headline and sub-headline
- CTA button label
- Stats (students enrolled, teachers, pass rate, years)
- These are live settings — changes appear immediately

### News & Blog
- Create articles with rich text editor
- Upload thumbnail images
- Categorise (Achievement, Academics, Sports, etc.)
- Set featured article for homepage
- Full revision history (restore any version)

### Events
- Add upcoming school events with date, time, venue
- Categorise (Sports, Academic, Parents, Community)
- Multi-day events supported
- Automatically sorted by date on the homepage

### School Notices
- Target specific audiences (All, Parents, Staff, Students)
- Set urgency level (Normal, Important, Urgent)
- Set expiry dates (auto-hide when expired)
- Active notices shown in homepage banner

### Programmes
- Edit ECD, Primary, Secondary, Co-Curricular descriptions
- Block editor for rich programme pages
- Add/edit features list per programme
- Upload cover images

### Staff & Teachers
- Add staff profiles with photo, bio, qualifications
- Mark as Leadership Team (shown in dedicated section)
- Assign to departments

### Testimonials
- Add parent/alumni/student testimonials
- Star rating, quote, author details
- Reorder via drag-and-drop

### Gallery
- Upload photos with captions
- Categorise (Campus, Sports, Arts, Academics, Events)
- Mark as featured for homepage gallery

### Contact Enquiries (Read-only)
- All contact form submissions appear here
- Mark as Read / Replied
- Add admin notes
- Never created manually — fed by the contact form

---

## 🔒 Roles & Permissions

Twill supports granular roles out of the box:

| Role | Access |
|------|--------|
| `SUPERADMIN` | Full access to everything |
| `ADMIN` | All modules, no system settings |
| `PUBLISHER` | Can publish/unpublish content |
| `CONTRIBUTOR` | Create & edit, cannot publish |
| `VIEWONLY` | Read-only access |

Create users via: **Settings → Users & Roles** in the CMS.

---

## 🔄 Content Publishing Workflow

Each content type uses Twill's built-in workflow:

```
Draft → Review → Published → (Archive)
```

- **Drafts** are never shown on the public site
- **Published** content goes live immediately
- **Revisions** are stored automatically — you can restore any past version
- **Scheduled publishing** supported (set a future publish date)

---

## 🛠️ Customising the Site Settings

Go to **Site Settings** in the CMS to update:
- School name, tagline, motto
- Contact details (phone, email, address)
- Social media links
- Footer text

These pull through to every page via the `twillSetting()` helper.

---

## 📱 Frontend Technology

- **Laravel Blade** templates — full server-side rendering
- **Tailwind CSS** — utility-first styling
- **Vite** — fast frontend bundling
- **Royal Blue & Grey** design system from the approved brand guide
- Fully responsive (mobile, tablet, desktop)
- SEO-friendly with meta tags, OG tags, semantic HTML

---

## 🗄️ Database Schema

| Table | Description |
|-------|-------------|
| `pages` + `_translations` + `_slugs` + `_revisions` | CMS pages with i18n |
| `news` + `_translations` + `_slugs` + `_revisions` | News articles |
| `events` + `_translations` + `_slugs` + `_revisions` | School events |
| `notices` + `_revisions` | School notices |
| `programmes` + `_translations` + `_slugs` + `_revisions` | Academic programmes |
| `staff_members` + `_revisions` | Staff & teachers |
| `testimonials` + `_revisions` | Parent/alumni testimonials |
| `gallery_items` + `_revisions` | Photo gallery |
| `enquiries` | Contact form submissions |
| `twill_settings` | Key-value site settings |
| `twill_users`, `twill_groups` | CMS users & permissions |
| `media_*` (Twill) | Media library |

---

## 📦 Key Dependencies

| Package | Version | Purpose |
|---------|---------|---------|
| `laravel/framework` | ^11.0 | PHP web framework |
| `area17/twill` | ^3.0 | Headless CMS for Laravel |
| `spatie/laravel-medialibrary` | ^11.0 | Media uploads & transformations |
| Tailwind CSS | ^3.4 | Frontend utility CSS |
| Vite | ^5.0 | Asset bundling |

---

## 💡 Tips for Content Editors

1. **Images**: Upload to Media Library first, then attach to content
2. **Slugs**: Auto-generated from title — only change if needed
3. **Ordering**: Drag-and-drop rows in any list to reorder
4. **Revisions**: Every save creates a revision — use "Revisions" button to restore
5. **Preview**: Use the "Preview" button to see how content looks before publishing
6. **Bulk operations**: Select multiple items to publish/unpublish/delete in bulk
7. **Search**: Use the search bar in any module to find content quickly

---

## 🌐 Deployment (Production)

```bash
# On your server:
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
npm run build
```

Set `APP_DEBUG=false` and `APP_ENV=production` in your production `.env`.

---

*Built for Piphan Rose Educational Center by [Your Agency Name]*  
*Powered by Laravel 11 + Area17 Twill v3*
