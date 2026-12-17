# Tribbiani — Social Micro-Blogging Web App (PHP & MySQL)

A Twitter-style social network where users create a profile, post short messages ("tribs") with photos, follow friends and browse public and friends-only feeds with infinite scrolling.

![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=black)
![jQuery](https://img.shields.io/badge/jQuery-0769AD?logo=jquery&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)

---

## Features

- **Sign up / log in / log out** with hashed passwords (`password_hash`), PHP sessions and a 30-minute session timeout.
- **User profiles** – name, surname, date of birth, gender, phone, bio and profile photo, all editable later.
- **Posting "tribs"** – text up to 400 characters with an optional photo, published as **public** (everyone) or **private** (friends only).
- **Two feeds on the home page** – a public feed and a friends-only feed, newest first, both loaded with **AJAX infinite scroll** (jQuery).
- **Social graph** – search users by name or full name, view their profile and follow or unfollow them.
- **Manage posts** – view and delete your own public and private tribs.

## Security

- Every query uses **prepared statements** (a small `db_query()` helper in `db_conn.php`), so input such as `O'Brien` or `' OR '1'='1` is treated as plain text.
- Passwords are stored with `password_hash()` and checked with `password_verify()`. Older plain-text passwords are upgraded automatically at the next login.
- All user content is escaped with `htmlspecialchars()` before it is displayed, which blocks stored XSS.
- Users can only delete their own posts; follow endpoints require a login, and duplicate or self-follows are rejected.

## Database design (`trib_db.sql`)

| Table | Purpose |
|---|---|
| `users` | Login credentials and unique user ID |
| `userinfo` | Profile details and profile photo (BLOB) |
| `pb_tribs` | Public posts with optional photo and timestamp |
| `pr_tribs` | Friends-only posts |
| `friends` | Follower → followed relationships (unique per pair) |

The friends feed is built with a multi-table join across `pr_tribs`, `userinfo` and `friends`.

## Project structure

```
websites_blogs/
├── main.php / login.php / logout.php     # Landing, authentication, session handling
├── userform.php / user.php               # Profile creation and editing
├── home.php                              # Home page with both feeds and the post form
├── tribs_insert.php                      # Create public/private tribs
├── pb_tribs.php / pr_tribs.php           # Paginated feed endpoints for AJAX
├── scroll.js / scroll_pr.js / display.js # Infinite scroll and UI scripts
├── search.php / user_info_display.php    # Search and view other users
├── follow_user.php / friends.php         # Follow system
├── manage.php                            # Manage and delete own posts
├── db_conn.php                           # MySQL connection + query/escaping helpers
├── trib_db.sql                           # Database schema
├── migrate_v2.sql                        # One-time upgrade for databases created with the old schema
└── main.css                              # Styling
```

## How to run

1. Install PHP 8 and MySQL 8 or MariaDB (or use XAMPP / Docker).
2. Create the database:
   ```bash
   mysql -u root -p -e "CREATE DATABASE trib_db"
   mysql -u root -p trib_db < trib_db.sql
   ```
   Upgrading an existing database from the old schema? Run `migrate_v2.sql` once instead.
3. Set the connection with environment variables (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`) or edit the defaults in `db_conn.php`.
4. Serve the folder and open `http://localhost:8000/main.php`:
   ```bash
   DB_HOST=127.0.0.1 DB_USER=root DB_PASS=yourpassword php -S localhost:8000
   ```

## Tech stack

PHP 8 · MySQL / MariaDB (mysqli prepared statements) · JavaScript · jQuery (AJAX) · HTML5 · CSS3

## Skills demonstrated

`Full-stack web development` · `Server-side PHP` · `Relational database design` · `SQL joins & pagination` · `Web security (SQL injection, XSS, password hashing)` · `Session management` · `AJAX & infinite scroll` · `File/image uploads`

## Next steps

- Store images on disk or in object storage instead of BLOBs.
- Add CSRF tokens to forms and likes / comments on tribs.

## Author

**Bhavesh Baviskar** · [GitHub](https://github.com/BhaveshBaviskar21)
