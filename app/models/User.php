<?php 


class User {

    use Model;

    protected $table = "users";

    protected $manipulatableTableColumns = [
        "name"
    ];
}