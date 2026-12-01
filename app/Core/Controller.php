<?php
declare(strict_types=1);

namespace App\Core;

class Controller
{
    /**
     * Render a view file.
     * 
     * @param string $view The view path relative to app/View (e.g. 'index')
     * @param array $data Data to pass to the view
     */
    protected function view(string $view, array $data = [])
    {
        extract($data);
        $viewFile = APP_ROOT . '/app/View/' . $view . '.php';

        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View does not exist: {$viewFile}");
        }
    }
}
