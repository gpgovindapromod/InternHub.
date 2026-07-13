<<<<<<< HEAD
# InternHub – Smart Internship Lifecycle Management System

> A complete, professional university internship management portal built with **Core PHP**, **Tailwind CSS**, **JavaScript**, and **Vite**.

---

## 🚀 Features

### Multi-Role System
| Role     | Capabilities                                                               |
|----------|---------------------------------------------------------------------------|
| Student  | Browse internships, apply, track status, manage profile                   |
| Company  | Post internships, view applicants, accept/reject, manage listings         |
| Faculty  | Review & approve student applications, monitor progress, view reports     |
| Admin    | Full platform control: users, companies, internships, analytics, settings |

### Platform Highlights
- **Unified Dashboard** – one `dashboard.php` auto-adapts to the logged-in role
- **Application Lifecycle** – Pending → Faculty Review → Company Review → Decision
- **Real-time Progress Tracking** – visual step-tracker per application
- **Smart Search & Filters** – filter by category, work type, stipend, deadline
- **Responsive Design** – desktop, tablet, mobile with collapsible sidebar
- **Reusable Components** – sidebar, navbar, cards, tables, modals, alerts
- **ShaktiDB Ready** – all data access abstracted for seamless DB integration

---

## 📁 Folder Structure

```
internhub/
├── public/           # Entry points (index, login, register, dashboard, logout)
├── student/          # Student portal pages
├── company/          # Company portal pages
├── faculty/          # Faculty coordinator pages
├── admin/            # Admin control panel
├── components/       # Reusable PHP UI components
├── config/           # Auth, DB, roles, config
├── data/             # PHP array dummy data (ShaktiDB placeholder)
├── assets/           # Images, icons, uploads
├── src/
│   ├── css/          # Tailwind CSS input
│   └── js/           # Source JavaScript
├── dist/             # Compiled CSS + JS
├── package.json
├── vite.config.js
├── tailwind.config.js
└── postcss.config.js
```

---

## ⚡ Quick Start

### Requirements
- PHP 8.0+
- Node.js 18+ and npm
- Web server (Apache / Nginx) or PHP built-in server

### 1. Clone & Install

```bash
git clone https://github.com/your-org/internhub.git
cd internhub
npm install
```

### 2. Build CSS (production)

```bash
npm run build
```

Or watch for development:

```bash
npx tailwindcss -i ./src/css/input.css -o ./dist/style.css --watch
```

### 3. Start PHP Dev Server

```bash
php -S localhost:8000 -t .
```

Then open: **http://localhost:8000/public/index.php**

---

## 🔐 Demo Login Credentials

| Role    | Email                        | Password     |
|---------|------------------------------|--------------|
| Student | arjun.sharma@college.edu     | student123   |
| Company | hr@technova.com              | company123   |
| Faculty | prof.mehta@college.edu       | faculty123   |
| Admin   | admin@internhub.edu          | admin123     |

---

## 🎨 Design System

### Colors
| Token     | Hex       | Usage                  |
|-----------|-----------|------------------------|
| Primary   | `#2563EB` | Buttons, links, active |
| Secondary | `#1E40AF` | Hover, gradient end    |
| Success   | `#22C55E` | Approved, green states |
| Warning   | `#F59E0B` | Pending, amber states  |
| Danger    | `#EF4444` | Rejected, error states |
| Surface   | `#F8FAFC` | Page background        |

### Typography
- **Font:** Poppins (Google Fonts)
- **Icons:** Custom inline Heroicons SVGs

### Components
```php
// Alert
echo renderAlert(['type' => 'success', 'message' => 'Saved!', 'auto' => 4000]);
echo alertSuccess('Done!');

// Stats Card
echo renderStatCard(['label' => 'Students', 'value' => 42, 'color' => 'blue', 'icon' => '...']);

// Internship Card
echo renderInternshipCard($internship, ['showApply' => true, 'rootPath' => '..']);

// Modal
echo renderModal(['id' => 'my-modal', 'title' => 'Title', 'body' => '<p>...</p>', 'size' => 'lg']);

// Table
echo renderTable(['Name', 'Email', 'Status'], $rows, ['searchable' => true]);
```

---

## 🗄️ ShaktiDB Integration Guide

The platform uses PHP arrays now. To switch to ShaktiDB:

### 1. Update `config/db.php`
```php
class Database {
    private $shaktidb;

    private function __construct() {
        $this->shaktidb = new ShaktiDB(DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS);
        $this->connected = true;
    }

    public function query(string $sql, array $params = []): array {
        return $this->shaktidb->query($sql, $params);
    }
    // ... insert, update, delete
}
```

### 2. Replace Data Functions in `data/*.php`

Example for `data/internships.php`:
```php
function getAllInternships(): array {
    // Old: return [ [...], [...] ];
    // New:
    return db()->query("SELECT * FROM internships ORDER BY posted_date DESC");
}

function getInternshipById(int $id): ?array {
    $results = db()->query("SELECT * FROM internships WHERE id = ?", [$id]);
    return $results[0] ?? null;
}
```

### 3. Database Schema (SQL)

```sql
CREATE TABLE users (
    id          INT PRIMARY KEY AUTO_INCREMENT,
    name        VARCHAR(200) NOT NULL,
    email       VARCHAR(200) UNIQUE NOT NULL,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('student','company','faculty','admin') NOT NULL,
    status      ENUM('active','inactive') DEFAULT 'active',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE companies (
    id              INT PRIMARY KEY AUTO_INCREMENT,
    user_id         INT REFERENCES users(id),
    name            VARCHAR(200),
    industry        VARCHAR(100),
    size            VARCHAR(50),
    location        VARCHAR(200),
    description     TEXT,
    website         VARCHAR(300),
    verified        BOOLEAN DEFAULT FALSE
);

CREATE TABLE internships (
    id          INT PRIMARY KEY AUTO_INCREMENT,
    company_id  INT REFERENCES companies(id),
    title       VARCHAR(200) NOT NULL,
    description TEXT,
    category    VARCHAR(100),
    type        ENUM('remote','hybrid','onsite'),
    location    VARCHAR(200),
    duration    VARCHAR(50),
    stipend     INT DEFAULT 0,
    openings    INT DEFAULT 1,
    deadline    DATE,
    status      ENUM('active','closed','draft') DEFAULT 'active',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE applications (
    id              INT PRIMARY KEY AUTO_INCREMENT,
    student_id      INT REFERENCES users(id),
    internship_id   INT REFERENCES internships(id),
    cover_letter    TEXT,
    status          ENUM('pending','under_review','approved','rejected','withdrawn') DEFAULT 'pending',
    faculty_status  ENUM('pending','approved','rejected') DEFAULT 'pending',
    applied_date    DATE DEFAULT CURRENT_DATE,
    UNIQUE(student_id, internship_id)
);
```

---

## 📜 Application Flow

```
Student Applies
      │
      ▼
Faculty Coordinator Reviews
      │
  ┌───┴───┐
Approve  Reject ──► Student notified
  │
  ▼
Company Reviews
  │
  ├── Schedule Interview
  ▼
Accept / Reject
  │
Student notified ──► Progress Tracking Begins
```

---

## 🔧 JavaScript API

```javascript
// Toast notification
showToast('Application submitted!', 'success'); // success | error | warning | info

// Confirm dialog with callback
confirmAction('Delete this?', () => { /* your action */ });

// Filter table rows
filterTable('search-input-id', 'table-id');
```

---

## 📦 Technology Stack

| Layer      | Tech                              |
|------------|-----------------------------------|
| Backend    | Core PHP 8.0+ (no framework)      |
| Frontend   | HTML5, Tailwind CSS 3.4, Vanilla JS |
| Build Tool | Vite 5 + PostCSS + Autoprefixer   |
| Icons      | Custom inline Heroicons SVGs      |
| Database   | PHP arrays → ShaktiDB (ready)     |
| Auth       | PHP Sessions + CSRF tokens        |

---

## 🌐 Deployment

### Apache (.htaccess)
```apache
RewriteEngine On
RewriteRule ^$ public/index.php [L]
RewriteRule ^login$ public/login.php [L]
RewriteRule ^dashboard$ public/dashboard.php [L]
```

### Nginx
```nginx
root /var/www/internhub;
index public/index.php;
location / {
    try_files $uri $uri/ /public/index.php?$query_string;
}
```

---

## 📄 License

MIT © 2025 InternHub. Built for academic internship management.
=======
# Internhub
>>>>>>> fdb2d858f41ce798c6f039d7aef66235eabe7a89
