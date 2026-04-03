# 🚀 Catalyst - PHP Native MVC Framework

Framework PHP Native MVC yang **simple, fast, dan reusable** untuk pembelajaran dan project kecil-menengah.

## ✨ Features

- 🏗️ **MVC Architecture** - Separation of concerns
- 🚀 **Lightweight** - No framework overhead
- 🔒 **Secure** - XSS protection, prepared statements
- 📦 **Simple Routing** - Easy to understand
- 🎨 **Multiple Layouts** - Public, Admin, Auth
- 🛠️ **Helper Functions** - Reusable utilities
- 💾 **MySQLi** - Native database operations

## 📋 Requirements

- PHP 8.4+
- MySQL / MariaDB
- Apache with mod_rewrite

## 🚀 Quick Start

### 1. Installation

```bash
# Clone atau copy ke folder project
cd /home/mafhum/Program/🦾 Catalyst-core-fullstack/php-native-noframework

# Atau symlink ke web server
ln -s /home/mafhum/Program/🦾 Catalyst-core-fullstack/php-native-noframework /var/www/html/catalyst
```

### 2. Database Setup

```bash
# Buat database
mysql -u root -p -e "CREATE DATABASE catalyst_db;"

# Import schema
mysql -u root -p catalyst_db < database/schema.sql
```

### 3. Configuration

Edit `config/Database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
define('DB_NAME', 'catalyst_db');
```

### 4. Run

```bash
# Jika menggunakan built-in PHP server
php -S localhost:8000

# Atau akses via Apache
http://localhost/CatalystMVC
```

## 📁 Project Structure

```
project/
├── app/
│   ├── controllers/      # Handle requests & business logic
│   │   ├── PageController.php
│   │   ├── AuthController.php
│   │   └── AdminController.php
│   ├── models/           # Database operations
│   │   └── User.php
│   └── views/            # UI templates
│       ├── layouts/      # Template wrappers
│       ├── pages/        # Public pages
│       ├── auth/         # Login/Register
│       ├── admin/        # Admin pages
│       └── errors/       # Error pages
├── config/               # Configuration files
│   └── Database.php
├── core/                 # Core classes
│   ├── Router.php
│   └── functions.php
├── public/assets/        # Static files
│   ├── css/
│   ├── js/
│   └── img/
├── database/             # SQL scripts
│   └── schema.sql
├── .htaccess             # URL rewriting
├── index.php             # Entry point
└── README.md
```

## 📖 Documentation

### Routing

```php
// GET route dengan closure
$router->get('/', function() {
    $title = 'Home';
    $content = 'app/views/home/index.php';
    include 'app/views/layouts/main.php';
});

// GET route dengan controller
$router->get('/about', 'PageController@about');

// POST route
$router->post('/login', 'AuthController@login');
```

### Controllers

```php
class PageController {
    public function home(): void {
        $title = 'Home';
        $content = 'app/views/home/index.php';
        include 'app/views/layouts/main.php';
    }
}
```

### Models

```php
class User {
    private mysqli $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }
}
```

### Helper Functions

```php
redirect('/home');           // Redirect
abort(404);                  // Show error page
e($data);                    // Escape XSS
isLoggedIn();                // Check login
setFlash('success', 'OK');   // Flash message
dd($var);                    // Debug
```

## 🔐 Default Admin Account

Setelah import schema, login dengan:

- **Email:** admin@catalyst.local.dev
- **Password:** admin123

## 📝 License

Open Source - Free to use for learning and production.

---

**Catalyst** - Simple. Fast. Reusable.
