<?php

Trait Model {

    use Database;

    protected $limit = 10;
    protected $offset = 0;
    protected $order_type = "desc";
    protected $order_column = "id";

    public function getAllDataFromDatabaseTable() {

        $query = "SELECT * FROM $this->table order by $this->order_column $this->order_type LIMIT $this->limit OFFSET $this->offset";

        return $returnValueFromSqlQueryExecutor =  $this->sqlQueryExecutor($query);
    }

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

    public function getDataFromDatabaseWhere($data, $data_not = []) {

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

        $query .= " order by $this->order_column $this->order_by LIMIT $this->limit OFFSET $this->offset";

        // echo $query;
        $data = array_merge($data, $data_not);

        return $returnValueFromSqlQueryExecutor =  $this->sqlQueryExecutor($query, $data);

    }
  
    public function addDataToDatabase($data) {

        //remove unwanted data
            //manipulatableTableColumns is defined in models class
        if(!empty($this->manipulatableTableColumns)) {
            foreach($data as $key => $value) {
                if(!in_array($key, $this->manipulatableTableColumns)) {
                    unset($data[$key]);
                }
            }
        }
        $keys = array_keys($data);

        $query = "INSERT INTO $this->table (".implode(",", $keys).") VALUES (:".implode(",:", $keys).") ";

       return $this->addDataToDatabaseAsOne($query, $data);
    }

    public function update($id, $data, $id_column = "id") {

        //remove unwanted data (cleaning data)
            //manipulatableTableColumns is defined in models class
        if(!empty($this->manipulatableTableColumns)) {
            foreach($data as $key => $value) {
                if(!in_array($key, $this->manipulatableTableColumns)) {
                    unset($data[$key]);
                }
            }
        }

        $keys = array_keys($data);
        $query = "UPDATE $this->table SET ";

        foreach($keys as $key) {
            $query .= $key . " =:".$key.", ";
        }

        $query  = trim($query, ", ");

        $query .= " WHERE $id_column = :$id_column";

        $data[$id_column] = $id;
        $this->sqlQueryExecutor($query, $data);
    }

    //id_column is for another field you want to use by to delete instead of id
    public function delete($id, $id_column = "id") {
        $data[$id_column] = $id;
        $query = "DELETE FROM $this->table WHERE $id_column = :$id_column";

    
        // echo $query;

        $this->sqlQueryExecutor($query, $data);
    }
}