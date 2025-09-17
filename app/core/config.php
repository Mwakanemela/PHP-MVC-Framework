<?php

if($_SERVER["SERVER_NAME"] == "localhost") {
    define("ROOT_PATH", "http://localhost/MVC-Framework/public");

    //Database configuration
    define("DATABASE_NAME", "php_mvc_framework_db");
    define("DATABASE_HOST_NAME", "localhost");
    define("DATABASE_USERNAME", "root");
    define("DATABASE_PASSWORD", "");
    //define("DATABASE_DRIVER", ""); //you can set postgres

}else {
    define("ROOT_PATH", "https://www.yourserver.com");
}


define("APP_NAME", "Website Name");
define("APP_DESCRIPTION", "Website description");

/** true means show errors -> in coding(programmers) mode */
/** false -> users mode */
define("DEBUG", true);
