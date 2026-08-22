# IN2120 Web Programming - Blog Application

A responsive, clean, and secure blog application built using HTML, CSS, JavaScript (Frontend), PHP (Backend), and MySQL (Database) for the Take Home Assignment.

---

## Features Implemented

1. **User Authentication & Authorization:**
   - User registration and login forms with validations.
   - Secure password hashing using `PASSWORD_BCRYPT`.
   - Session-based authentication.
   - strict authorization rules ensuring users can only edit or delete their own posts.
   - CSRF protection on forms.

2. **Blog Management:**
   - Create new blog posts using a Markdown editor.
   - Live side-by-side Markdown preview in the editor.
   - Excerpt formatting on the home feed.
   - Full article view page with markdown rendering using `marked.js`.
   - Update and Delete capabilities for authorized post owners.

3. **Responsive UI/UX:**
   - Clean, modern layout (Inter font, grid cards, unified styling variables).
   - Fully responsive navigation bar with a mobile hamburger toggle.
   - Interactive components (delete confirmations, mobile menu animations).

---

## Directory Structure

```
blog-app/
├── config/
│   └── db.php              # Secure database connection (PDO)
├── css/
│   └── style.css           # Clean, modern, responsive stylesheet
├── js/
│   └── main.js             # Live Markdown preview and client-side interactions
├── db/
│   └── schema.sql          # SQL schema for users and posts
├── includes/
│   ├── header.php          # Header layout & Navigation bar
│   └── footer.php          # Footer layout & javascript import
├── index.php               # Home page: list all blog posts
├── post.php                # View a single post (rendered Markdown)
├── login.php               # User login page & backend handler
├── register.php            # User registration page & backend handler
├── logout.php              # Clear session and redirect
├── editor.php              # Create / Edit blog posts
└── delete.php              # Delete blog post backend handler
```

---

## Local Setup Instructions

Follow these steps to run the blog application on your local machine using **XAMPP**, **WampServer**, or **Laragon**:

### 1. Database Configuration
1. Open your local database manager (e.g., `phpMyAdmin` at `http://localhost/phpmyadmin/`).
2. Create a new database named `blog_db` with collation `utf8mb4_unicode_ci` (or just run the schema).
3. Import the SQL schema file located at `db/schema.sql`. It will automatically:
   - Create the `user` table.
   - Create the `blogPost` table with proper foreign keys.
   - Insert two default accounts for testing:
     - **Admin Account**: Username `admin` | Password `password123`
     - **Standard Account**: Username `author1` | Password `password123`
     - **Sample Blog Post**: A post written by `author1` to show Markdown layout.

### 2. File Placement
1. Copy or move the entire `blog-app/` folder into your local server's document root directory:
   - **XAMPP**: `C:\xampp\htdocs\`
   - **WampServer**: `C:\wamp64\www\`
   - **Laragon**: `C:\laragon\www\`

### 3. Execution
1. Ensure Apache and MySQL modules are running in your control panel.
2. Open your web browser and navigate to:
   `http://localhost/blog-app/`
3. You can now register a new user, log in, view posts, write new blogs, edit, and delete them.

---

## Online Hosting Instructions (e.g. InfinityFree / 000WebHost)

The assignment requires hosting the application online. Below is the deployment procedure:

### 1. Create Webspace and MySQL Database
1. Register on a free hosting site (e.g., [InfinityFree](https://infinityfree.com/)).
2. Go to the hosting dashboard and create a new **MySQL Database** (write down the DB host, database name, username, and password).
3. Open the phpMyAdmin interface in your hosting account panel, select your new database, and import the SQL file: `db/schema.sql`.

### 2. Configure Database Credentials
1. Open the file `config/db.php` on your local environment.
2. Edit the database constants at the top of the file using your hosting database details:
   ```php
   define('DB_HOST', 'YOUR_HOSTING_DB_HOST'); // e.g., sql300.infinityfree.com
   define('DB_USER', 'YOUR_HOSTING_DB_USER'); // e.g., if0_3xxxxxx
   define('DB_PASS', 'YOUR_HOSTING_DB_PASS'); // e.g., your_hosting_password
   define('DB_NAME', 'YOUR_HOSTING_DB_NAME'); // e.g., if0_3xxxxxx_blog_db
   ```
3. Save the file.

### 3. Upload Project Files
1. Use the hosting provider's online file manager, or connect using an FTP client like **FileZilla**.
2. Upload all the contents of the `blog-app/` directory (including `css/`, `js/`, `includes/`, `config/`, etc.) into the public document root directory of your host:
   - **InfinityFree**: `/htdocs/`
   - **000webhost/others**: `/public_html/`
3. Access your public website URL (e.g. `http://yourdomain.infinityfreeapp.com/`) to verify it works exactly like the local version.

---

## Submission Checklist (University Requirements)

As per the assignment requirements:

- [ ] **Demonstration Video**: Record a 3-minute video showing:
  - User registration & login.
  - Creating a blog post (with markdown formatting).
  - Viewing the post in the home feed and single view.
  - Editing and deleting the post.
  - Navigating the hosted online website.
  - Save the video as an **MP4** file.
- [ ] **PDF Document**: Create a PDF document containing:
  - Your GitHub repository link.
  - Your hosted online website link (must be active).
- [ ] **Final Zip Archive**:
  1. Create a parent folder.
  2. Put the `blog-app/` source code folder, the PDF document, and the demonstration video (MP4) inside this parent folder.
  3. Rename the parent folder with your **Student Index Number** (e.g., `IT12345678`).
  4. Compress (zip) this folder and submit it before the deadline.
