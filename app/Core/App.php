<?php
declare(strict_types=1);

namespace App\Core;

class App
{
    protected string $controller = 'App\\Controller\\HomeController';
    protected string $method = 'index';
    protected array $params = [];

    public function run()
    {
        $url = $this->parseUrl();

        if (isset($url[0])) {
            $controllerName = 'App\\Controller\\' . ucfirst($url[0]) . 'Controller';
            if (class_exists($controllerName)) {
                $this->controller = $controllerName;
                unset($url[0]);
            }
        }

        $controllerInstance = new $this->controller;

        if (isset($url[1])) {
            if (method_exists($controllerInstance, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        $this->params = $url ? array_values($url) : [];

        call_user_func_array([$controllerInstance, $this->method], $this->params);
    }

    protected function parseUrl(): array
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        $base = BASE_PATH;
        if (strpos($uri, $base) === 0) {
            $uri = substr($uri, strlen($base));
        }

        $uri = trim(parse_url($uri, PHP_URL_PATH) ?? '', '/');
        
        if (!empty($uri)) {
            return explode('/', filter_var($uri, FILTER_SANITIZE_URL));
        }
        
        return [];
    }
}
