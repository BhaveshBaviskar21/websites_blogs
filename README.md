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

- **Sign up / log in / log out** with PHP sessions and a 30-minute session timeout.
- **User profiles** – name, surname, date of birth, gender, phone, bio and profile photo; editable later.
- **Posting "tribs"** – text up to 400 characters with an optional photo, published as **public** (everyone) or **private** (friends only).
- **Two feeds on the home page** – a public feed in random order and a friends-only feed, both loaded with **AJAX infinite scroll** (jQuery).
- **Social graph** – search users by name, view their profile and follow them.
- **Manage posts** – view and delete your own public and private tribs.

## Database design (`trib_db.sql`)

| Table | Purpose |
|---|---|
| `users` | Login credentials and unique user ID |
| `userinfo` | Profile details and profile photo (BLOB) |
| `pb_tribs` | Public posts with optional photo and timestamp |
| `pr_tribs` | Friends-only posts |
| `friends` | Follower → followed relationships |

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
├── db_conn.php                           # MySQL connection
├── trib_db.sql                           # Database schema
└── main.css                              # Styling
```

## How to run

1. Install PHP and MySQL (or use XAMPP / Docker).
2. Create the database: `mysql -u root -p < trib_db.sql`
3. Set your host, user and password in `db_conn.php`.
4. Serve the folder, e.g. `php -S localhost:8000`, and open `http://localhost:8000/main.php`.

## Tech stack

PHP · MySQL (mysqli) · JavaScript · jQuery (AJAX) · HTML5 · CSS3

## Skills demonstrated

`Full-stack web development` · `Server-side PHP` · `Relational database design` · `SQL joins & pagination` · `Session management` · `AJAX & infinite scroll` · `File/image uploads`

## Planned improvements

This was an early learning project. The next version would:

- Hash passwords with `password_hash()` / `password_verify()`.
- Use prepared statements (`mysqli` / PDO) for all queries to prevent SQL injection.
- Store images on disk or in object storage instead of BLOBs.
- Move database credentials into environment variables.

## Author

**Bhavesh Baviskar** · [GitHub](https://github.com/BhaveshBaviskar21)
