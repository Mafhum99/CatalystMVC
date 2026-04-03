<section class="manual">
    <h1>Catalyst Manual</h1>
    <p class="lead">Panduan lengkap penggunaan framework PHP Native MVC</p>
    
    <nav class="manual-toc">
        <h2>Table of Contents</h2>
        <ul>
            <li><a href="#setup">1. Setup & Installation</a></li>
            <li><a href="#structure">2. Folder Structure</a></li>
            <li><a href="#routing">3. Routing</a></li>
            <li><a href="#controllers">4. Controllers</a></li>
            <li><a href="#models">5. Models & Database</a></li>
            <li><a href="#views">6. Views & Layouts</a></li>
            <li><a href="#helpers">7. Helper Functions</a></li>
            <li><a href="#auth">8. Authentication</a></li>
        </ul>
    </nav>
    
    <article id="setup">
        <h2>1. Setup & Installation</h2>
        <h3>Requirements</h3>
        <ul>
            <li>PHP 8.4+</li>
            <li>MySQL / MariaDB</li>
            <li>Apache with mod_rewrite</li>
        </ul>
        
        <h3>Steps</h3>
        <ol>
            <li>Clone atau copy project ke folder web server</li>
            <li>Import database schema (lihat <code>database/schema.sql</code>)</li>
            <li>Edit <code>config/Database.php</code> sesuai konfigurasi</li>
            <li>Pastikan <code>.htaccess</code> aktif</li>
            <li>Akses via browser</li>
        </ol>
    </article>
    
    <article id="structure">
        <h2>2. Folder Structure</h2>
        <pre><code>project/
├── app/
│   ├── controllers/    # Handle requests
│   ├── models/         # Database logic
│   └── views/          # Templates
├── config/             # Configuration
├── core/               # Core classes
├── public/assets/      # CSS, JS, images
├── index.php           # Entry point
└── .htaccess           # URL rewriting</code></pre>
    </article>
    
    <article id="routing">
        <h2>3. Routing</h2>
        <p>Routes didefinisikan di <code>index.php</code>:</p>
        <pre><code>// GET route
$router->get('/', function() {
    $title = 'Home';
    $content = 'app/views/home/index.php';
    include 'app/views/layouts/main.php';
});

// Controller route
$router->get('/about', 'PageController@about');

// POST route
$router->post('/login', 'AuthController@login');</code></pre>
    </article>
    
    <article id="controllers">
        <h2>4. Controllers</h2>
        <pre><code>class PageController {
    public function home() {
        $title = 'Home';
        $content = 'app/views/home/index.php';
        include 'app/views/layouts/main.php';
    }
}</code></pre>
    </article>
    
    <article id="models">
        <h2>5. Models & Database</h2>
        <pre><code>class User {
    private mysqli $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }
}</code></pre>
    </article>
    
    <article id="helpers">
        <h2>6. Helper Functions</h2>
        <pre><code>redirect('/home');      // Redirect
abort(404);              // Show error page
e($data);                // Escape XSS
isLoggedIn();            // Check login
setFlash('success', 'OK'); // Flash message
dd($var);                // Debug</code></pre>
    </article>
</section>
