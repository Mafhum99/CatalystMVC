<?php
/**
 * Authentication Controller
 * Handle login, register, logout
 */

class AuthController {
    
    /**
     * Show login page
     */
    public function showLogin(): void {
        if (isLoggedIn()) {
            redirect('/admin/dashboard');
            return;
        }
        
        $title = 'Login';
        $basePath = basePath();
        $content = 'app/views/auth/login.php';
        include 'app/views/layouts/auth.php';
    }
    
    /**
     * Process login
     */
    public function login(): void {
        if (isLoggedIn()) {
            redirect('/admin/dashboard');
            return;
        }
        
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            setFlash('error', 'Email and password are required');
            redirect('/login');
            return;
        }
        
        $userModel = new User();
        $user = $userModel->findByEmail($email);
        
        if (!$user || !password_verify($password, $user['password'])) {
            setFlash('error', 'Invalid email or password');
            redirect('/login');
            return;
        }
        
        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        
        setFlash('success', 'Welcome back, ' . $user['name'] . '!');
        redirect('/admin/dashboard');
    }
    
    /**
     * Show register page
     */
    public function showRegister(): void {
        if (isLoggedIn()) {
            redirect('/admin/dashboard');
            return;
        }
        
        $title = 'Register';
        $basePath = basePath();
        $content = 'app/views/auth/register.php';
        include 'app/views/layouts/auth.php';
    }
    
    /**
     * Process registration
     */
    public function register(): void {
        if (isLoggedIn()) {
            redirect('/admin/dashboard');
            return;
        }
        
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';
        
        // Validation
        if (empty($name) || empty($email) || empty($password)) {
            setFlash('error', 'All fields are required');
            redirect('/register');
            return;
        }
        
        if ($password !== $passwordConfirm) {
            setFlash('error', 'Passwords do not match');
            redirect('/register');
            return;
        }
        
        $userModel = new User();
        
        if ($userModel->findByEmail($email)) {
            setFlash('error', 'Email already registered');
            redirect('/register');
            return;
        }
        
        // Create user
        $userId = $userModel->create([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'user'
        ]);
        
        if ($userId) {
            setFlash('success', 'Registration successful! Please login.');
            redirect('/login');
        } else {
            setFlash('error', 'Registration failed. Please try again.');
            redirect('/register');
        }
    }
    
    /**
     * Logout
     */
    public function logout(): void {
        session_destroy();
        session_start(); // Start new session
        setFlash('success', 'You have been logged out');
        redirect('/');
    }
}
