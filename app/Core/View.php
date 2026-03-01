<?php
namespace App\Core;

class View
{
    public function render(string $template, array $data = [], string $layout = 'main'): void
    {
        $content = $this->renderPartial($template, $data);
        $layoutFile = BASE_PATH . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR . 'layouts' . DIRECTORY_SEPARATOR . $layout . '.php';
        if (file_exists($layoutFile)) {
            $title = $data['title'] ?? 'Cybotronix Robotics Training';
            include $layoutFile;
        } else {
            echo $content;
        }
    }

    public function renderPartial(string $template, array $data = []): string
    {
        $file = BASE_PATH . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Views' . DIRECTORY_SEPARATOR . $template . '.php';
        if (!file_exists($file)) {
            return '';
        }
        extract($data);
        ob_start();
        include $file;
        return ob_get_clean();
    }
}
