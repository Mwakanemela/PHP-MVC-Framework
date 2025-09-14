<?php

//controller class in included in init.php
class Home extends Controller {

    public function index() {
        echo "Welcome to the Home Page controller <br/>";

        $user = new User;
        $array["username"] = "user 6";

        $result = $user->addDataToDatabase($array);
        //echo "[SQL QUERY RESULT] = ".$result;

        if ($result == 1) {
            $keys = array_keys($array);
            //this function is defined in functions.php file
            displayMessageFor2Seconds(implode(",", $keys)." Added to database successful");
        }else {
            echo "Failed to add ".implode(",", $keys)." To database";
        }

        $this->view("home");
    }
}

