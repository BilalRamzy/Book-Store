# 📚 Al-Manara Bookstore

A full-stack web application for browsing books, exploring categories, and submitting reader reviews. Built with **PHP**, **MySQL**, **HTML5**, **CSS3**, and **Vanilla JavaScript**, and deployed live online.

🌐 **Live Demo:** [https://almanara-bookstore.infinityfreeapp.com/index.php](https://almanara-bookstore.infinityfreeapp.com/index.php)

---

## 🎯 Key Features & Accomplishments

1. **Complete 5-Page Architecture:**
   - **Home (`index.php`):** Welcome hero section featuring a dynamic current date powered by JavaScript and a showcase of featured books fetched from the database.
   - **All Books (`books/books.php`):** Dynamic catalog table displaying cover images, titles, authors, categories, publication years, and prices, complete with instant **Live Search** filtering by title or author.
   - **Categories (`categories/categories.php`):** Organizes books by genre (*Programming*, *Databases*, *Self Development*, *Fiction*) with quick-jump anchor links from the navigation dropdown.
   - **Gallery (`gallery/gallery.php`):** Visual showcase of book covers equipped with an interactive **Lightbox** modal preview.
   - **Add Review (`add_review/add_review.php`):** Interactive review submission form with client-side validation and real-time display of the latest reader reviews from MySQL.

2. **Modular & Reusable Structure (`includes/`):**
   - Centralized database connection (`db.php`) and shared navigation bar (`navbar.php` & `navbar.css`) to keep the codebase clean and maintainable.
   - Responsive layout enhanced with CSS transitions, hover animations, and dropdown menus.

3. **Database Design & Security (`bookstore.sql`):**
   - Relational MySQL schema consisting of `books` and `reviews` tables.
   - Secured database queries using **MySQLi Prepared Statements** to prevent SQL injection.

4. **Live Cloud Deployment:**
   - Deployed and configured on **InfinityFree** hosting with a remote MySQL database (`sql105.infinityfree.com`), verified image paths, and production-ready file permissions.

---

## 📂 Project Directory Structure

```text
bookstore/
├── add_review/
│   ├── add_review.php      # Reader review form and recent reviews feed
│   ├── add_review.css
│   └── add_review.js       # Client-side form validation
├── books/
│   ├── books.php           # Full book catalog table
│   ├── books.css
│   └── books.js            # Instant live search filter
├── categories/
│   ├── categories.php      # Books grouped by category
│   └── categories.css
├── gallery/
│   ├── gallery.php         # Book cover gallery
│   ├── gallery.css
│   └── gallery.js          # Interactive Lightbox modal
├── images/                 # Book cover assets
├── includes/
│   ├── db.php              # MySQL database connection
│   ├── navbar.php          # Shared navigation bar
│   └── navbar.css
├── index.php               # Landing page
├── index.css
├── index.js                # Dynamic date display
├── bookstore.sql           # Database schema and seed data
└── README.md               # Project documentation
