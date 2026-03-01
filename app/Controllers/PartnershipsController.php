<?php
namespace App\Controllers;

use App\Core\Controller;

class PartnershipsController extends Controller
{
    public function index(): void
    {
        $this->view->render('partnerships/index', [
            'title' => 'Government & College Partnerships | Cybotronix',
        ]);
    }
}
