<?php

//controller class in included in init.php
class _404 extends Controller {

    public function index() {
        echo "404: Page not found";
        $this->view("404");
    }
}

