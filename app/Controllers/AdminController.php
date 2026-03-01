<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Course;
use App\Models\Internship;
use App\Models\Application;
use App\Models\GalleryImage;
use App\Models\Video;
use App\Models\Testimonial;
use App\Models\ContactMessage;

class AdminController extends Controller
{
    private function requireAuth(): void
    {
        if (empty($_SESSION['admin_id'])) {
            header('Location: ' . BASE_URL . '/admin');
            exit;
        }
    }

    public function dashboard(): void
    {
        $this->requireAuth();
        $stats = [
            'courses' => Course::count(),
            'internships' => Internship::count(),
            'applications' => Application::count(),
            'messages' => ContactMessage::count(),
        ];
        $this->view->render('admin/dashboard_clean', [
            'title' => 'Admin Dashboard',
            'stats' => $stats,
        ], 'admin');
    }

    public function courses(): void
    {
        $this->requireAuth();
        $courses = Course::all();
        $this->view->render('admin/courses', [
            'title' => 'Manage Courses',
            'courses' => $courses,
        ], 'admin');
    }

    public function saveCourse(): void
    {
        $this->requireAuth();
        \App\Models\Course::ensureThumbnailColumn();
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'duration' => trim($_POST['duration'] ?? ''),
            'tools' => trim($_POST['tools'] ?? ''),
            'outcomes' => trim($_POST['outcomes'] ?? ''),
        ];
        $currentThumb = trim($_POST['current_thumbnail'] ?? '');
        $thumbPath = $currentThumb;
        if (!empty($_FILES['thumbnail']['tmp_name']) && is_uploaded_file($_FILES['thumbnail']['tmp_name'])) {
            $f = $_FILES['thumbnail'];
            $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
            $mime = mime_content_type($f['tmp_name']);
            $ext = $allowed[$mime] ?? null;
            if (!$ext) {
                $fe = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
                if (in_array($fe, ['jpg','jpeg','png','webp','gif'], true)) {
                    $ext = $fe === 'jpeg' ? 'jpg' : $fe;
                }
            }
            if ($ext) {
                $dir = __DIR__ . '/../../assets/uploads/courses';
                if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
                $safeBase = preg_replace('/[^a-z0-9\-]+/i','-', strtolower(pathinfo($f['name'], PATHINFO_FILENAME)));
                $fileName = $safeBase . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
                $dest = $dir . '/' . $fileName;
                if (move_uploaded_file($f['tmp_name'], $dest)) {
                    $thumbPath = 'assets/uploads/courses/' . $fileName;
                }
            }
        }
        if ($thumbPath) {
            $data['thumbnail'] = $thumbPath;
        }
        if ($id > 0) {
            Course::update($id, $data);
        } else {
            Course::create($data);
        }
        header('Location: ' . BASE_URL . '/admin/courses');
    }

    public function deleteCourse(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        if ($id) Course::delete($id);
        header('Location: ' . BASE_URL . '/admin/courses');
    }

    public function internships(): void
    {
        $this->requireAuth();
        $items = Internship::all();
        $this->view->render('admin/internships', [
            'title' => 'Manage Internships',
            'internships' => $items,
        ], 'admin');
    }

    public function saveInternship(): void
    {
        $this->requireAuth();
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'type' => trim($_POST['type'] ?? ''),
            'duration' => trim($_POST['duration'] ?? ''),
            'eligibility' => trim($_POST['eligibility'] ?? ''),
            'certification' => trim($_POST['certification'] ?? ''),
        ];
        if ($id > 0) {
            Internship::update($id, $data);
        } else {
            Internship::create($data);
        }
        header('Location: ' . BASE_URL . '/admin/internships');
    }

    public function deleteInternship(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        if ($id) Internship::delete($id);
        header('Location: ' . BASE_URL . '/admin/internships');
    }

    public function applications(): void
    {
        $this->requireAuth();
        $items = Application::all();
        $this->view->render('admin/applications', [
            'title' => 'Student Applications',
            'applications' => $items,
        ], 'admin');
    }

    public function exportApplications(): void
    {
        $this->requireAuth();
        $items = Application::all();
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="applications.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID','Name','Email','Phone','Program','College','Created']);
        foreach ($items as $a) {
            fputcsv($out, [$a['id'],$a['name'],$a['email'],$a['phone'],$a['program'],$a['college'],$a['created_at']]);
        }
        fclose($out);
        exit;
    }

    public function gallery(): void
    {
        $this->requireAuth();
        $images = GalleryImage::all();
        $this->view->render('admin/gallery', [
            'title' => 'Manage Gallery',
            'images' => $images,
        ], 'admin');
    }

    public function uploadImage(): void
    {
        $this->requireAuth();
        $category = trim($_POST['category'] ?? 'general');
        if (isset($_FILES['images'])) {
            $files = $_FILES['images'];
            $count = is_array($files['name']) ? count($files['name']) : 0;
            for ($i = 0; $i < $count; $i++) {
                if (!empty($files['name'][$i]) && $files['error'][$i] === UPLOAD_ERR_OK) {
                    $orig = $files['name'][$i];
                    $name = time() . '_' . $i . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $orig);
                    $dest = UPLOAD_DIR . DIRECTORY_SEPARATOR . $name;
                    if (move_uploaded_file($files['tmp_name'][$i], $dest)) {
                        GalleryImage::create(['path' => 'uploads/' . $name, 'category' => $category]);
                    }
                }
            }
        } elseif (!empty($_FILES['image']['name'])) {
            $name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['image']['name']);
            $dest = UPLOAD_DIR . DIRECTORY_SEPARATOR . $name;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                GalleryImage::create(['path' => 'uploads/' . $name, 'category' => $category]);
            }
        }
        header('Location: ' . BASE_URL . '/admin/gallery');
    }

    public function deleteImage(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        if ($id) {
            $img = GalleryImage::find($id);
            if ($img) {
                $path = BASE_PATH . DIRECTORY_SEPARATOR . $img['path'];
                @unlink($path);
            }
            GalleryImage::delete($id);
        }
        header('Location: ' . BASE_URL . '/admin/gallery');
    }

    public function videos(): void
    {
        $this->requireAuth();
        $videos = Video::all();
        $this->view->render('admin/videos', [
            'title' => 'Manage Videos',
            'videos' => $videos,
        ], 'admin');
    }

    public function saveVideo(): void
    {
        $this->requireAuth();
        $id = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $platform = strtolower(trim($_POST['platform'] ?? 'youtube'));
        $url = trim($_POST['url'] ?? '');
        // Normalize embed URLs for common platforms
        $embedUrl = $url;
        if ($platform === 'youtube') {
            if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_\-]{6,})~', $url, $m)) {
                $embedUrl = 'https://www.youtube.com/embed/' . $m[1];
            }
        } elseif ($platform === 'vimeo') {
            if (preg_match('~vimeo\.com/(\d+)~', $url, $m)) {
                $embedUrl = 'https://player.vimeo.com/video/' . $m[1];
            }
        } elseif ($platform === 'facebook' || $platform === 'fb') {
            if (strpos($url, 'facebook.com/plugins/video.php') === false) {
                $embedUrl = 'https://www.facebook.com/plugins/video.php?href=' . rawurlencode($url) . '&show_text=0&width=560';
            }
            $platform = 'facebook';
        }
        $data = ['title' => $title, 'platform' => $platform, 'url' => $embedUrl];
        if ($id > 0) {
            Video::update($id, $data);
        } else {
            Video::create($data);
        }
        header('Location: ' . BASE_URL . '/admin/videos');
    }

    public function deleteVideo(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        if ($id) Video::delete($id);
        header('Location: ' . BASE_URL . '/admin/videos');
    }

    public function testimonials(): void
    {
        $this->requireAuth();
        $items = Testimonial::all();
        $this->view->render('admin/testimonials', [
            'title' => 'Manage Testimonials',
            'testimonials' => $items,
        ], 'admin');
    }

    public function saveTestimonial(): void
    {
        $this->requireAuth();
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'author' => trim($_POST['author'] ?? ''),
            'role' => trim($_POST['role'] ?? ''),
            'content' => trim($_POST['content'] ?? ''),
        ];
        if ($id > 0) {
            Testimonial::update($id, $data);
        } else {
            Testimonial::create($data);
        }
        header('Location: ' . BASE_URL . '/admin/testimonials');
    }

    public function deleteTestimonial(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        if ($id) Testimonial::delete($id);
        header('Location: ' . BASE_URL . '/admin/testimonials');
    }

    public function messages(): void
    {
        $this->requireAuth();
        $items = ContactMessage::all();
        $this->view->render('admin/messages', [
            'title' => 'Contact Messages',
            'messages' => $items,
        ], 'admin');
    }

    public function deleteMessage(): void
    {
        $this->requireAuth();
        $id = (int)($_GET['id'] ?? 0);
        if ($id) ContactMessage::delete($id);
        header('Location: ' . BASE_URL . '/admin/messages');
    }
}
