<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Course;
use App\Models\Testimonial;
use App\Models\Video;
use App\Models\GalleryImage;

class HomeController extends Controller
{
    public function index(): void
    {
        $courses = Course::all(5);
        $testimonials = Testimonial::all(5);
        $gallery = GalleryImage::latest(12);
        $videos = Video::all(3);

        $this->view->render('home/index', [
            'title' => 'Industry-Oriented Robotics Training & Government-Ready Internships',
            'courses' => $courses,
            'testimonials' => $testimonials,
            'gallery' => $gallery,
            'videos' => $videos,
        ]);
    }
}
