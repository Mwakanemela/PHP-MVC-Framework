<?php


Trait Database {
    
    private function dabatase_connect(){
        $string = "mysql:hostname=".DATABASE_HOST_NAME.";dbname=".DATABASE_NAME;
        $db_connection = new PDO($string, DATABASE_USERNAME, DATABASE_PASSWORD);

        return $db_connection;
    }

    public function addDataToDatabaseAsOne($query, $data = []) {
        $db_connection = $this->dabatase_connect();
        $statement = $db_connection->prepare($query);
        $check = $statement->execute($data);

        return $check;
    }
    public function sqlQueryExecutor($query, $data = []) {
        $db_connection = $this->dabatase_connect();
        $statement = $db_connection->prepare($query);
        $check = $statement->execute($data);

        // echo $check;
        if($check){
            $result = $statement->fetchAll(PDO::FETCH_OBJ);
            //display($result);
            if(is_array($result) && count($result)) {
                return $result;
            }
        }

        return false;
        
    }

    // public function findOne($query, $data = []) {
    //     $db_connection = $this->dabatase_connect();
    //     $statement = $db_connection->prepare($query);
    //     $check = $statement->execute($data);

    //     if($check){
    //         $result = $statement->fetchAll(PDO::FETCH_OBJ);
    //         if(is_array($result) && count($result)) {
    //             return $result[0];
    //         }
    //     }

    //     return false;
        
    // }
}

