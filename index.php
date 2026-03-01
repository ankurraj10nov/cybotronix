<?php
declare(strict_types=1);

// Front controller (root)

// Base paths
define('BASE_PATH', __DIR__);
define('APP_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'app');
define('PUBLIC_PATH', BASE_PATH);

// Autoload (simple PSR-4 style for App\ namespace)
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = APP_PATH . DIRECTORY_SEPARATOR;
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', DIRECTORY_SEPARATOR, $relative_class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Config
require APP_PATH . DIRECTORY_SEPARATOR . 'Config' . DIRECTORY_SEPARATOR . 'config.php';

use App\Core\Router;
use App\Controllers\HomeController;

// Initialize Router
$router = new Router();

// Public routes
$router->get('/', [HomeController::class, 'index']);
$router->get('/about', [\App\Controllers\AboutController::class, 'index']);
$router->get('/courses', [\App\Controllers\CoursesController::class, 'index']);
$router->get('/internship', [\App\Controllers\InternshipController::class, 'index']);
$router->post('/internship/apply', [\App\Controllers\InternshipController::class, 'apply']);
$router->get('/partnerships', [\App\Controllers\PartnershipsController::class, 'index']);
$router->get('/gallery', [\App\Controllers\GalleryController::class, 'index']);
$router->get('/contact', [\App\Controllers\ContactController::class, 'index']);
$router->post('/contact/submit', [\App\Controllers\ContactController::class, 'submit']);

// Admin routes
$router->get('/admin', [\App\Controllers\AdminAuthController::class, 'loginForm']);
$router->post('/admin/login', [\App\Controllers\AdminAuthController::class, 'login']);
$router->get('/admin/logout', [\App\Controllers\AdminAuthController::class, 'logout']);
$router->get('/admin/dashboard', [\App\Controllers\AdminController::class, 'dashboard']);
$router->get('/admin/courses', [\App\Controllers\AdminController::class, 'courses']);
$router->post('/admin/courses/save', [\App\Controllers\AdminController::class, 'saveCourse']);
$router->get('/admin/courses/delete', [\App\Controllers\AdminController::class, 'deleteCourse']);
$router->get('/admin/internships', [\App\Controllers\AdminController::class, 'internships']);
$router->post('/admin/internships/save', [\App\Controllers\AdminController::class, 'saveInternship']);
$router->get('/admin/internships/delete', [\App\Controllers\AdminController::class, 'deleteInternship']);
$router->get('/admin/applications', [\App\Controllers\AdminController::class, 'applications']);
$router->get('/admin/applications/export', [\App\Controllers\AdminController::class, 'exportApplications']);
$router->get('/admin/gallery', [\App\Controllers\AdminController::class, 'gallery']);
$router->post('/admin/gallery/upload', [\App\Controllers\AdminController::class, 'uploadImage']);
$router->get('/admin/gallery/delete', [\App\Controllers\AdminController::class, 'deleteImage']);
$router->get('/admin/videos', [\App\Controllers\AdminController::class, 'videos']);
$router->post('/admin/videos/save', [\App\Controllers\AdminController::class, 'saveVideo']);
$router->get('/admin/videos/delete', [\App\Controllers\AdminController::class, 'deleteVideo']);
$router->get('/admin/testimonials', [\App\Controllers\AdminController::class, 'testimonials']);
$router->post('/admin/testimonials/save', [\App\Controllers\AdminController::class, 'saveTestimonial']);
$router->get('/admin/testimonials/delete', [\App\Controllers\AdminController::class, 'deleteTestimonial']);
$router->get('/admin/messages', [\App\Controllers\AdminController::class, 'messages']);
$router->get('/admin/messages/delete', [\App\Controllers\AdminController::class, 'deleteMessage']);

// Dispatch
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
