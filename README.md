# Insight Blog

A PHP and MySQL editorial blog application built as a local development and portfolio project. It includes a responsive public website and a custom administrative dashboard for publishing and managing content.

## Overview

Insight Blog uses PHP for server-side application logic and MySQL for content storage. Public pages render database-driven articles by category, while the administrator area provides tools for posts, categories, comments, visitors, media, profile, and site branding.

## Features

### Public website

- Category-based News, Music, Weddings, Style, Relationship, and Events pages.
- Database-driven post listings and individual article pages.
- Functional post search across article titles, content, kickers, and categories.
- Load-more pagination for additional articles.
- Article comments and likes.
- Sticky public header and responsive layouts.
- Related posts and recent-trend sections.

### Administration

- Session-based administrator login and logout.
- Passwords stored with PHP password hashing.
- Post and category creation, editing, and deletion.
- Featured image and logo/favicon management.
- Comment, visitor, media, profile, and dashboard views.
- CKEditor-based rich-text content editing.
- Dashboard charts for posts, visits, comments, and likes.

### Security and data handling

- Session-based authentication for protected admin pages.
- CSRF tokens on logout and sensitive forms.
- Prepared MySQLi statements for request data.
- HTMLPurifier sanitization before publishing rich-text content.
- Server-side image MIME, size, and dimension validation.
- Public database configuration kept in an ignored local file.
- CLI-only database bootstrap scripts.
- Traffic analytics store daily page-view totals by page only. Raw IP addresses, browser user-agent strings, and individual visit timestamps are not stored for analytics.
- Like state is associated with a random session token rather than an IP address; existing IP-keyed likes are cleared by the privacy migration.

## Screenshots

> Screenshots show the local development environment and sample content.

### Desktop home page

![Insight Blog desktop home page](docs/screenshots/desktop-home.jpeg)

### Desktop Music page

![Insight Blog Music page on desktop](docs/screenshots/desktop-music.jpeg)

### Mobile Viral Insights

![Insight Blog Viral Insights page displayed on a phone](docs/screenshots/mobile-viral-insights.jpeg)

### Article detail page

![Insight Blog article detail with comments and related content](docs/screenshots/desktop-article.jpeg)

## Technologies

| Technology | Purpose |
| --- | --- |
| PHP | Server-side application logic |
| MySQL / MariaDB | Relational data storage |
| MySQLi | Database communication |
| JavaScript | Frontend interactions and load-more behavior |
| HTML5 / CSS3 | Page structure and styling |
| Bootstrap 4 | Responsive layout |
| HTMLPurifier | Rich-text HTML sanitization |
| Composer | PHP dependency management |
| CKEditor 4.0.1 | Administrative rich-text editing |
| Git / GitHub | Version control and source sharing |

## Technical highlights

- Uses separate public and administrator PHP interfaces.
- Uses prepared MySQLi statements for database operations involving request data.
- Implements CSRF protection for authentication and state-changing forms.
- Uses `password_hash()` and `password_verify()` for administrator credentials.
- Separates database credentials from tracked source code.
- Uses HTMLPurifier before storing and rendering rich-text article content.
- Validates uploaded images before saving generated filenames.
- Uses progressive load-more behavior instead of reloading full category pages.
- Includes responsive layouts and sticky public navigation.

## Project structure

- `admin/` - Administrative pages and upload/authentication helpers.
- `includes/` - Shared public header, footer, sidebar, tracking, and session helpers.
- `css/` and `js/` - Shared frontend assets.
- `images/` - Project image assets.
- `database/` - Tracked database schema and migration scripts.
- `docs/screenshots/` - README screenshots.
- `vendor/` - Composer-managed dependencies.

## Requirements

- PHP 7.2 or newer with `mysqli` and `fileinfo` extensions.
- MySQL or MariaDB.
- Composer.
- A local PHP/Apache environment such as XAMPP.
- Write access to `admin/pictures/` for application uploads.

## Local setup

1. Clone the repository:

   ```bash
   git clone https://github.com/Joy-dev15/Bellanaija-clone.git
   cd Bellanaija-clone
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Copy `admin/db_config.example.php` to `admin/db_config.php`, then enter the local database host, username, password, and database name.

   `admin/db_config.php` is ignored by Git and must not be committed.

4. Create the configured database from a terminal:

   ```bash
   php admin/create_db.php
   ```

5. Import `database/schema.sql` into the database.

   For an existing database that predates the current article content field, also run:

   ```text
   mysql -u YOUR_DATABASE_USER -p insight_blog < database/migrations/001_expand_news_content.sql
   ```

   Replace `YOUR_DATABASE_USER` and `insight_blog` with the values from `admin/db_config.php`. A migration runner is not currently included.

   For an existing database created before aggregate-only traffic tracking, also run `database/migrations/002_anonymize_traffic_and_likes.sql`. This intentionally deletes the old visitor records and IP-keyed like rows because they contain identifying data.

6. Create or reset a local administrator account:

   ```bash
   php admin/setup_admin.php
   ```

   The script prompts for a username and password. It does not create a default account.

7. Start Apache and MySQL through XAMPP, then open the project folder through the local web server, for example:

   ```text
   http://localhost/JOY/Blog_App/
   ```

The database bootstrap scripts are restricted to command-line execution. Do not expose or copy local database credentials in tracked files.

## Validation

There is not yet an automated application test suite. The project can be checked locally with:

```bash
php -l index.php
composer validate --no-check-publish
composer audit
```

To perform a broader PHP syntax check on Windows PowerShell:

```powershell
Get-ChildItem -Path . -Filter *.php -Recurse |
  Where-Object { $_.FullName -notmatch '\\vendor\\' } |
  ForEach-Object { php -l $_.FullName }
```

## Notes

- The bundled CKEditor 4.0.1 is legacy software. It is retained for this practice project and should be reviewed or upgraded before deploying the application.
- CKEditor sample pages are restricted to CLI/web-server denial where applicable.
- Uploaded images and sample media may be copyrighted or locally generated. Replace or verify ownership before redistribution.
- Page-view analytics are aggregate counts by date and page path; the app does not collect IP addresses or browser user-agent strings for analytics. Comment submissions still collect the email address entered by the commenter.
- Administrator sessions have no custom inactivity timeout. The PHP session cookie expires when the browser session ends; server session settings may also recycle session data.
- This repository intentionally has no license. No permission is granted to reuse or redistribute the project code.
- This project is intended for local learning and portfolio demonstration, not public production deployment.

## Project status

Completed as a local development project and actively used for portfolio demonstrations. It has no hosted deployment configuration or automated test suite.
