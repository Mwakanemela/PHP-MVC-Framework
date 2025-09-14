<?php
//An auto load
//loads class you want you cant find
spl_autoload_register(function($classname) {
    //require the file
    require "../app/models/".ucfirst($classname).".php";
    //echo $filename = "../app/models/".ucfirst($classname).".php";
});


//Load all files in the core folder
require_once "config.php";
require_once "functions.php";
require_once "Database.php";
require_once "Model.php";
require_once "Controller.php";
require_once "App.php";