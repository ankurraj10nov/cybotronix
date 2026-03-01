<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Course;

class CoursesController extends Controller
{
    public function index(): void
    {
        $courses = Course::all();
        $this->view->render('courses/index', [
            'title' => 'Courses & Training | Cybotronix',
            'courses' => $courses,
        ]);
    }
}
