# Pulkit Khatri — Author Website & Admin Portal
## Full Project Plan

---

## Tech Stack
- **Frontend**: HTML5, CSS3 (custom + responsive), Vanilla JS
- **Backend**: PHP 8+
- **Database**: MySQL 8
- **Server**: Apache (XAMPP/WAMP) with `.htaccess` routing
- **WhatsApp Integration**: wa.me API (no SDK needed)
- **Analytics**: Custom PHP-based live tracker (session + DB)

---

## Directory Structure
```
/Ebook
├── TODO.md
├── index.php                  # Home page
├── about.php                  # About Author
├── releases.php               # All Books / Releases
├── book.php                   # Single Book Detail Page
├── contact.php                # Contact Author (WhatsApp form)
├── .htaccess                  # Clean URLs + routing
│
├── admin/
│   ├── index.php              # Admin login
│   ├── dashboard.php          # Admin dashboard + analytics
│   ├── books.php              # Manage ebooks (add/edit/delete)
│   ├── categories.php         # Manage categories
│   ├── reviews.php            # Manage reviews
│   ├── slideshow.php          # Manage homepage slideshow images
│   ├── featured.php           # Choose featured/recent publications
│   ├── analytics.php          # Live users, page visits, buy now clicks
│   └── logout.php
│
├── api/
│   ├── track.php              # Track page visits + live users
│   ├── track_buy.php          # Track buy now clicks
│   └── live_users.php         # AJAX endpoint: live user count
│
├── includes/
│   ├── db.php                 # DB connection (PDO)
│   ├── auth.php               # Admin session auth guard
│   ├── header.php             # Public site header/nav
│   ├── footer.php             # Public site footer
│   └── functions.php          # Shared helpers
│
├── assets/
│   ├── css/
│   │   ├── style.css          # Main public site styles
│   │   └── admin.css          # Admin portal styles
│   ├── js/
│   │   ├── main.js            # Public site JS (slider, animations)
│   │   └── admin.js           # Admin JS (charts, live updates)
│   └── images/
│       ├── author/            # Author bio/profile images
│       ├── covers/            # Uploaded book covers
│       └── slideshow/         # Uploaded slideshow images
│
└── db/
    └── schema.sql             # Full DB schema + seed data
```

---

## Database Tables
1. **books** — id, title, slug, category_id, description, cover_image, google_play_link, is_featured, is_latest, created_at
2. **categories** — id, name, slug, is_visible, sort_order
3. **reviews** — id, book_id, reviewer_name, rating, review_text, is_visible, created_at
4. **slideshow** — id, image_path, caption, link, sort_order, is_active
5. **featured_books** — id, book_id, display_type (latest/manual), sort_order
6. **page_visits** — id, page, ip, session_id, user_agent, visited_at
7. **buy_clicks** — id, book_id, ip, session_id, clicked_at
8. **admin_users** — id, username, password_hash, created_at
9. **live_sessions** — id, session_id, last_seen, page

---

## Pages & Features Checklist

### Public Site
- [x] Home: Hero/slideshow, New Releases bar, Category slider, Featured section, Newsletter CTA
- [x] About: Author bio, professional photos, awards/milestones timeline
- [x] Releases: Grid of ebook cards (cover + title + category filter)
- [x] Book Detail: Cover, title, description, reviews, Buy Now → Google Play
- [x] Contact: Form → WhatsApp (name, topic, description, send)

### Admin Portal
- [x] Login with hashed password
- [x] Dashboard: summary cards (total books, categories, reviews, clicks)
- [x] Books: CRUD with cover upload, Google Play link, category assign
- [x] Categories: CRUD, visibility toggle, sort order
- [x] Reviews: Add/approve/delete per book, star rating
- [x] Slideshow: Upload/remove/reorder images, captions
- [x] Featured: Pick books for homepage, toggle latest vs manual
- [x] Analytics: Live users, top pages, buy now clicks per book, daily chart

---

## Build Order
1. `db/schema.sql` — full schema + seed
2. `includes/db.php`, `includes/functions.php`, `includes/auth.php`
3. `includes/header.php`, `includes/footer.php`
4. `assets/css/style.css`, `assets/css/admin.css`
5. `assets/js/main.js`, `assets/js/admin.js`
6. Public pages: `index.php`, `about.php`, `releases.php`, `book.php`, `contact.php`
7. Admin pages: login, dashboard, books, categories, reviews, slideshow, featured, analytics
8. API endpoints: `track.php`, `track_buy.php`, `live_users.php`
9. `.htaccess`
