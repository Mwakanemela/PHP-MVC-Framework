<?php

class App {

    private $controller = "Home";
    private $method = "index";

    //once App is called load the controller
    public function __construct() {
        $this->loadController();
    }


    private function splitURL() {
        //If the url is empty set it to home
        $URL = $_GET["url"] ?? "home"; // url from .htaccess
        $URL = explode("/", trim($URL, "/"));

        return $URL;
    }

    function loadController() {
        $URL = $this->splitURL();

        //selct controller
        //ucfirst = uppercase first letter of word
        $filename = "../app/controllers/".ucfirst($URL[0]).".php";

        if(file_exists($filename)){
            require $filename;
            $this->controller = ucfirst($URL[0]);
            unset($URL[0]);
        }else {
            require "../app/controllers/_404.php";
            $this->controller = "_404";
        }
        $controller = new $this->controller;

        //select method
        if(!empty($URL[1])) {
            if(method_exists($controller, $URL[1])) {
                $this->method = $URL[1];
                unset($URL[1]);
            }
        }

        call_user_func_array([$controller, $this->method], $URL);
    }


    }
