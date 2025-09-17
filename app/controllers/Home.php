<?php

//controller class in included in init.php
class Home extends Controller {

    public function index() {
        // echo "Welcome to the Home Page controller <br/>";

        // $user = new User;

        //you can write to an array like this
        // $array["username"] = "user 1"; //OR  ["username"=>"user 6"];
        
        
        // $result = $user->getAllDataFromDatabaseTable();

        // displayArray($result);
        // echo "[SQL QUERY RESULT] = ".$result;

        // if ($result == 1) {
        //     $keys = array_keys($array);
        //     //this function is defined in functions.php file
        //     displayMessageFor2Seconds(implode(",", $keys)." Added to database successful");
        // }else {
        //     $keys = array_keys($array);
        //     echo "Failed to add ".implode(",", $keys)." To database";
        // }

        $this->view("home");
    }

    public function edit(){
        displayArray("Edit function");
    }
}

