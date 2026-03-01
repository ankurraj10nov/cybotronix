<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Internship;
use App\Models\Application;

class InternshipController extends Controller
{
    public function index(): void
    {
        $internships = Internship::all();
        $this->view->render('internship/index', [
            'title' => 'Internship Programs | Cybotronix',
            'internships' => $internships,
        ]);
    }

    public function apply(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $program = trim($_POST['program'] ?? '');
        $college = trim($_POST['college'] ?? '');

        $errors = [];
        if ($name === '') $errors[] = 'Name is required';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
        if ($phone === '') $errors[] = 'Phone is required';
        if ($program === '') $errors[] = 'Program is required';

        if ($errors) {
            $internships = Internship::all();
            $this->view->render('internship/index', [
                'title' => 'Internship Programs | Cybotronix',
                'internships' => $internships,
                'errors' => $errors,
                'old' => $_POST,
            ]);
            return;
        }

        Application::create([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'program' => $program,
            'college' => $college,
        ]);

        if (MAIL_ENABLED) {
            @mail(MAIL_TO, 'New Internship Application', "Name: $name\nEmail: $email\nPhone: $phone\nProgram: $program\nCollege: $college", "From: " . MAIL_FROM);
        }

        header('Location: ' . BASE_URL . '/internship?submitted=1');
    }
}
