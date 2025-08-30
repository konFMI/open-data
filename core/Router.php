<?php

class Router
{
    private $routes = [];

    public function get($pattern, $callback)
    {
        $this->add('GET', $pattern, $callback);
    }

    public function post($pattern, $callback)
    {
        $this->add('POST', $pattern, $callback);
    }

    public function dispatch($base_path = '')
    {
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];

        // Премахваме base path (напр. /open_data/public)
        $route = str_replace($base_path, '', $uri);

        if (isset($this->routes[$method])) {

            $action = $this->routes[$method][$route];

            if (is_array($action)) {
                [$controller, $method] = $action;
                $obj = new $controller;
                return $obj->$method();
            }

            return call_user_func($action);
        }

        http_response_code(404);
        echo "404 Not Found. Page not found.";
    }

    private function add($method, $pattern, $callback)
    {
        $this->routes[$method][$pattern] = $callback;
    }
}