<?php
/**
 * Page Controller
 * Handle public pages (home, about, manual)
 */

class PageController {
    
    public function home(): void {
        $title = 'Home';
        $basePath = basePath();
        $content = 'app/views/home/index.php';
        include 'app/views/layouts/main.php';
    }
    
    public function about(): void {
        $title = 'About';
        $basePath = basePath();
        $content = 'app/views/about/index.php';
        include 'app/views/layouts/main.php';
    }
    
    public function manual(): void {
        $title = 'Manual';
        $basePath = basePath();
        $content = 'app/views/manual/index.php';
        include 'app/views/layouts/main.php';
    }
}
