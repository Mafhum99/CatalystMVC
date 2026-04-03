# 📘 Catalyst Manual - Panduan Lengkap

Panduan point-by-point untuk framework PHP Native MVC Catalyst.

---

## 📑 Table of Contents

1. [Setup & Installation](#1-setup--installation)
2. [Folder Structure](#2-folder-structure)
3. [Routing](#3-routing)
4. [Controllers](#4-controllers)
5. [Models & Database](#5-models--database)
6. [Views & Layouts](#6-views--layouts)
7. [Helper Functions](#7-helper-functions)
8. [Authentication](#8-authentication)
9. [Error Handling](#9-error-handling)
10. [Best Practices](#10-best-practices)

---

## 1. Setup & Installation

### 1.1 Requirements

| Software | Version | Keterangan |
|----------|---------|------------|
| PHP | 8.4+ | Wajib (menggunakan typed properties) |
| MySQL | 5.7+ / MariaDB 10.3+ | Database |
| Apache | 2.4+ | Dengan mod_rewrite |

### 1.2 Langkah Installation

```bash
# 1. Clone/Copy project
cp -r catalyst /var/www/html/

# 2. Buat database
mysql -u root -p
> CREATE DATABASE catalyst_db;
> EXIT;

# 3. Import schema
mysql -u root -p catalyst_db < database/schema.sql

# 4. Edit config
nano config/Database.php

# 5. Set permissions
chmod 755 -R /var/www/html/catalyst
chmod 644 /var/www/html/catalyst/.htaccess

# 6. Enable mod_rewrite (jika belum)
a2enmod rewrite
systemctl restart apache2
```

### 1.3 Testing

```bash
# Akses browser
http://localhost/catalyst

# Atau PHP built-in server
cd /var/www/html/catalyst
php -S localhost:8000
```

---

## 2. Folder Structure

### 2.1 Root Directory

```
project/
├── app/              # Application logic
├── config/           # Configuration
├── core/             # Framework core
├── public/           # Public assets
├── database/         # SQL scripts
├── index.php         # Entry point
└── .htaccess         # Apache config
```

### 2.2 App Directory

```
app/
├── controllers/      # Handle HTTP requests
│   ├── PageController.php    # Public pages
│   ├── AuthController.php    # Authentication
│   └── AdminController.php   # Admin panel
├── models/           # Database operations
│   └── User.php
└── views/            # UI templates
    ├── layouts/      # Template wrappers
    │   ├── main.php    # Public layout
    │   ├── admin.php   # Admin layout
    │   └── auth.php    # Auth layout
    ├── home/         # Home page
    ├── about/        # About page
    ├── auth/         # Login/Register
    ├── admin/        # Admin pages
    ├── errors/       # Error pages
    └── manual/       # Manual page
```

### 2.3 Kenapa Struktur Ini?

| Folder | Alasan |
|--------|--------|
| `controllers/` | Memisahkan logic request dari view |
| `models/` | Memisahkan logic database dari controller |
| `views/layouts/` | Reusable template wrapper |
| `views/{section}/` | Organized by feature, bukan type |

---

## 3. Routing

### 3.1 Definisi Route

File: `index.php`

```php
// Format dasar
$router->get('/path', 'Controller@method');

// Dengan closure
$router->get('/path', function() {
    // Handle request
});

// POST route
$router->post('/path', 'Controller@method');
```

### 3.2 Contoh Route

```php
// Public routes
$router->get('/', 'PageController@home');
$router->get('/about', 'PageController@about');

// Auth routes
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');

// Admin routes
$router->get('/admin/dashboard', 'AdminController@dashboard');
```

### 3.3 Cara Kerja Router

```
Request URL: /about
    ↓
Router parse URL
    ↓
Cari route yang match
    ↓
Execute callback / Controller method
    ↓
Return response
```

### 3.4 Menambah Route Baru

```php
// 1. Tambah di index.php
$router->get('/contact', 'PageController@contact');

// 2. Buat method di controller
// app/controllers/PageController.php
public function contact(): void {
    $title = 'Contact';
    $content = 'app/views/contact/index.php';
    include 'app/views/layouts/main.php';
}

// 3. Buat view
// app/views/contact/index.php
<h1>Contact Us</h1>
```

---

## 4. Controllers

### 4.1 Struktur Controller

```php
<?php
class PageController {
    
    public function home(): void {
        // Logic disini
    }
}
```

### 4.2 Controller dengan Model

```php
class PageController {
    public function users(): void {
        // Load model
        $userModel = new User();
        
        // Get data
        $users = $userModel->getAll();
        
        // Pass to view
        $title = 'Users';
        $content = 'app/views/users/index.php';
        include 'app/views/layouts/main.php';
    }
}
```

### 4.3 Controller dengan Redirect

```php
class AuthController {
    public function login(): void {
        // Validate
        if (!$this->validate()) {
            redirect('/login');
            return;
        }
        
        // Process login
        // ...
        
        redirect('/dashboard');
    }
}
```

### 4.4 Best Practices

✅ **DO:**
- Satu controller per feature area
- Method name sesuai action (show, create, store, update, delete)
- Thin controller, thick model

❌ **DON'T:**
- Business logic di controller (pindah ke model)
- HTML generation di controller (pindah ke view)
- Direct SQL query di controller

---

## 5. Models & Database

### 5.1 Database Connection

```php
// config/Database.php
class Database {
    private static ?Database $instance = null;
    private mysqli $connection;
    
    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection(): mysqli {
        return $this->connection;
    }
}
```

### 5.2 Model Structure

```php
class User {
    private mysqli $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll(): array {
        $result = $this->db->query("SELECT * FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
```

### 5.3 Prepared Statements (WAJIB!)

```php
// ✅ BENAR - Menggunakan prepared statement
public function findByEmail(string $email): ?array {
    $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc() ?: null;
}

// ❌ SALAH - SQL Injection risk
public function findByEmail(string $email): ?array {
    return $this->db->query("SELECT * FROM users WHERE email = '$email'")
        ->fetch_assoc();
}
```

### 5.4 CRUD Operations

```php
class User {
    // CREATE
    public function create(array $data): int|false {
        $stmt = $this->db->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $data['name'], $data['email']);
        $stmt->execute();
        return $stmt->get_result() ? $this->db->insert_id : false;
    }
    
    // READ
    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }
    
    // UPDATE
    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("UPDATE users SET name = ? WHERE id = ?");
        $stmt->bind_param("si", $data['name'], $id);
        return $stmt->execute();
    }
    
    // DELETE
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
```

---

## 6. Views & Layouts

### 6.1 Layout Structure

```
views/
├── layouts/
│   ├── main.php      # Public pages (header + footer)
│   ├── admin.php     # Admin (sidebar + header)
│   └── auth.php      # Auth (simple, centered)
└── pages/
    └── home/
        └── index.php # Content only
```

### 6.2 Cara Render View

```php
// Di controller
public function home(): void {
    $title = 'Home';
    $content = 'app/views/home/index.php';
    include 'app/views/layouts/main.php';
}
```

### 6.3 Passing Data ke View

```php
// Controller
public function users(): void {
    $users = (new User())->getAll();
    
    $title = 'Users';
    $content = 'app/views/users/index.php';
    include 'app/views/layouts/main.php';
}

// View (app/views/users/index.php)
<?php foreach($users as $user): ?>
    <p><?= e($user['name']) ?></p>
<?php endforeach; ?>
```

### 6.4 Escape Output (WAJIB!)

```php
// ✅ BENAR
<p><?= e($user['name']) ?></p>

// ❌ SALAH - XSS risk
<p><?= $user['name'] ?></p>
```

---

## 7. Helper Functions

### 7.1 Available Functions

| Function | Description | Example |
|----------|-------------|---------|
| `redirect()` | Redirect URL | `redirect('/home')` |
| `abort()` | Show error page | `abort(404)` |
| `e()` | Escape XSS | `e($name)` |
| `isLoggedIn()` | Check login | `if (isLoggedIn())` |
| `isAdmin()` | Check admin | `if (isAdmin())` |
| `setFlash()` | Set flash message | `setFlash('success', 'OK')` |
| `getFlash()` | Get flash message | `$flash = getFlash()` |
| `dd()` | Debug dump | `dd($var)` |

### 7.2 Usage Examples

```php
// Redirect after action
public function store(): void {
    // Save data...
    redirect('/users');
}

// Check authentication
public function dashboard(): void {
    if (!isLoggedIn()) {
        redirect('/login');
        return;
    }
    // ...
}

// Flash message
setFlash('success', 'Data saved successfully!');
redirect('/users');

// In view
<?php if ($flash = getFlash()): ?>
    <div class="alert alert-<?= e($flash['type']) ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>
```

---

## 8. Authentication

### 8.1 Login Flow

```
User input email/password
    ↓
AuthController@login
    ↓
Validate input
    ↓
User::findByEmail()
    ↓
Verify password (password_verify)
    ↓
Set session ($_SESSION['user_id'])
    ↓
redirect('/dashboard')
```

### 8.2 Session Structure

```php
$_SESSION = [
    'user_id' => 1,
    'user_name' => 'John Doe',
    'user_email' => 'john@example.com',
    'user_role' => 'admin'
];
```

### 8.3 Protecting Routes

```php
public function dashboard(): void {
    if (!isLoggedIn()) {
        setFlash('error', 'Please login first');
        redirect('/login');
        return;
    }
    
    // Admin only
    if (!isAdmin()) {
        abort(403);
        return;
    }
    
    // Show dashboard
}
```

### 8.4 Password Hashing

```php
// Register - Hash password
$password = password_hash($inputPassword, PASSWORD_DEFAULT);

// Login - Verify password
if (password_verify($inputPassword, $user['password'])) {
    // Valid
}
```

---

## 9. Error Handling

### 9.1 Error Pages

```
app/views/errors/
├── 404.php    # Page not found
└── 500.php    # Server error
```

### 9.2 Trigger Error

```php
// Manual 404
if (!$user) {
    abort(404);
}

// Manual 403
if (!isAdmin()) {
    abort(403);
}
```

### 9.3 Global Error Handler

```php
// index.php
set_error_handler(function($errno, $errstr) {
    http_response_code(500);
    include 'app/views/errors/500.php';
    exit;
});

set_exception_handler(function($exception) {
    error_log($exception->getMessage());
    http_response_code(500);
    include 'app/views/errors/500.php';
    exit;
});
```

---

## 10. Best Practices

### 10.1 Security

```php
// ✅ ALWAYS
- Use prepared statements
- Escape output with e()
- Hash passwords with password_hash()
- Check isLoggedIn() for protected pages
- Validate all input

// ❌ NEVER
- Direct SQL with user input
- Echo user input without escaping
- Store plain text passwords
- Trust user input
```

### 10.2 Code Organization

```php
// ✅ GOOD
Controller → Model → Database
           ↓
        View

// ❌ BAD
Controller → Database (direct SQL)
           ↓
        HTML in controller
```

### 10.3 Naming Conventions

| Type | Convention | Example |
|------|------------|---------|
| Class | PascalCase | `UserController` |
| Method | camelCase | `getUserById()` |
| Variable | camelCase | `$userData` |
| File | PascalCase | `UserController.php` |
| Database | snake_case | `users`, `created_at` |

---

## 📞 Support

Untuk pertanyaan atau issue, silakan cek:
- README.md - Quick start guide
- `app/views/manual/index.php` - In-app manual

---

**Catalyst Manual** - Version 1.0 | PHP 8.4+
