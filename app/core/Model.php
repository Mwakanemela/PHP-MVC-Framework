<?php

Trait Model {

    use Database;

    protected $table = "users";
    protected $limit = 10;
    protected $offset = 0;


    public function first($data, $data_not = []) {

        $keys = array_keys($data);
        $keys_not = array_keys($data_not);
        $query = "SELECT * FROM $this->table WHERE ";

        foreach($keys as $key) {
            $query .= $key . " =:".$key." && ";
        }

        foreach($keys_not as $key) {
            $query .= $key . " !=:".$key." && ";
        }
        
        $query  = trim($query, " && ");

        $query .= " LIMIT $this->limit OFFSET $this->offset";

        echo $query;
        $data = array_merge($data, $data_not);

        $result = $this->findAll($query, $data);

        if($result)
            return $result[0];
        return false;
    }

    public function where($data, $data_not = []) {

        $keys = array_keys($data);
        $keys_not = array_keys($data_not);
        $query = "SELECT * FROM $this->table WHERE ";

        foreach($keys as $key) {
            $query .= $key . " =:".$key." && ";
        }

        foreach($keys_not as $key) {
            $query .= $key . " !=:".$key." && ";
        }
        
        $query  = trim($query, " && ");

        $query .= " LIMIT $this->limit OFFSET $this->offset";

        echo $query;
        $data = array_merge($data, $data_not);

        return $this->findAll($query, $data);
    }
  
    public function insert($data) {
        $keys = array_keys($data);
        $query = "INSERT INTO $this->table (".implode(",", $keys).") VALUES (:".implode(",:", $keys).") ";

        $this->insertOne($query, $data);
        // $db = $this->dabatase_connect();
        // $stmt = $db->prepare($query);
        // $success = $stmt->execute($data);

        // echo $success;
        // return $success;
        // return false;
    }

    public function update($id, $data, $id_column = "id") {
        $keys = array_keys($data);
        $query = "UPDATE $this->table SET ";

        foreach($keys as $key) {
            $query .= $key . " =:".$key.", ";
        }

        $query  = trim($query, ", ");

        $query .= " WHERE $id_column = :$id_column";

        $data[$id_column] = $id;
        $this->findAll($query, $data);
    }

    //id_column is for another field you want to use by to delete instead of id
    public function delete($id, $id_column = "id") {
        $data[$id_column] = $id;
        $query = "DELETE FROM $this->table WHERE $id_column = :$id_column";

    
        // echo $query;

        $this->findAll($query, $data);
    }
}