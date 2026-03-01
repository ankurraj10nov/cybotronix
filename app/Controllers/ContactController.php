<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    public function index(): void
    {
        $this->view->render('contact/index', [
            'title' => 'Contact Us | Cybotronix',
        ]);
    }

    public function submit(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $message = trim($_POST['message'] ?? '');

        $errors = [];
        if ($name === '') $errors[] = 'Name is required';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
        if ($message === '') $errors[] = 'Message is required';

        if ($errors) {
            $this->view->render('contact/index', [
                'title' => 'Contact Us | Cybotronix',
                'errors' => $errors,
                'old' => $_POST,
            ]);
            return;
        }

        ContactMessage::create([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'message' => $message,
        ]);

        if (MAIL_ENABLED) {
            @mail(MAIL_TO, 'New Contact Message', "Name: $name\nEmail: $email\nPhone: $phone\nMessage: $message", "From: " . MAIL_FROM);
        }

        header('Location: ' . BASE_URL . '/contact?sent=1');
    }
}
