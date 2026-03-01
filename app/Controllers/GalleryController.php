<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\GalleryImage;
use App\Models\Video;

class GalleryController extends Controller
{
    public function index(): void
    {
        $images = GalleryImage::all();
        $videos = Video::all();
        $this->view->render('gallery/index', [
            'title' => 'Gallery | Cybotronix',
            'images' => $images,
            'videos' => $videos,
        ]);
    }
}
