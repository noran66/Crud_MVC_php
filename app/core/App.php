<?php

class App {

    protected $controller = "HomeController"; // default
    protected $method = "index";             // default
    protected $params = [];

    public function __construct() {
        // ناخد الـ URL من query string
        $url = $this->parseUrl();

        // 1- controller
        if (!empty($url[0])) {
            $possibleController = ucfirst($url[0]) . "Controller";
            if (file_exists(CONTROLLERS . $possibleController . ".php")) {
                $this->controller = $possibleController;
                unset($url[0]);
            }
        }
        require_once CONTROLLERS . $this->controller . ".php";
        $this->controller = new $this->controller;

        // 2- method
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        // 3- باقي العناصر → params
        $this->params = $url ? array_values($url) : [];

        // 4- ننفذ
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseUrl() {
        if (isset($_SERVER['QUERY_STRING'])) {
            return explode('/', rtrim($_SERVER['QUERY_STRING'], '/'));
        }
        return [];
    }
}
