<?php

    session_start();

    require "../app/core/init.php";

    //DEBUG ? ini_set("display_errors", 1) : ini_set("display_errors", 0);
    if(DEBUG) {
        ini_set("display_errors", 1);
    }else {
        ini_set("display_errors", 0);
    }
     
    $app = new App;
    
    
