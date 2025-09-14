<?php

//controller class in included in init.php
class Home extends Controller {

    public function index() {
        echo "Welcome to the Home Page controller <br/>";

        $this->view("home");
    }
}

