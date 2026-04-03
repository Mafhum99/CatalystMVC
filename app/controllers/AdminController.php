<?php
/**
 * Admin Controller
 * Handle admin dashboard and management
 */

class AdminController {

    /**
     * Show dashboard
     */
    public function dashboard(): void {
        if (!isLoggedIn()) {
            setFlash('error', 'Please login to access admin panel');
            redirect('/login');
            return;
        }

        $userModel = new User();

        $title = 'Dashboard';
        $active = 'dashboard';
        $basePath = basePath();
        $totalUsers = $userModel->count();
        $activeSessions = 1; // Simplified
        $pendingTasks = 0;

        $content = 'app/views/admin/dashboard.php';
        include 'app/views/layouts/admin.php';
    }

    /**
     * Show users list
     */
    public function users(): void {
        if (!isAdmin()) {
            abort(403);
            return;
        }

        $userModel = new User();
        $users = $userModel->getAll();

        $title = 'Users';
        $active = 'users';
        $basePath = basePath();
        $content = 'app/views/admin/users.php';
        include 'app/views/layouts/admin.php';
    }
}
