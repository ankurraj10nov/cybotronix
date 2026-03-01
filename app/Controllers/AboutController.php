<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Testimonial;

class AboutController extends Controller
{
    public function index(): void
    {
        $testimonials = Testimonial::all(6);
        $this->view->render('about/index', [
            'title' => 'About Us | Cybotronix',
            'testimonials' => $testimonials,
        ]);
    }
}
