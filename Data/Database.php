<?php 

class Database
{
 
    public $DBhost = "localhost";
    public $DBuser = "root";
    public $DBpassword = "root";
    public $DBname = "bank";
    public $connection;

    public function openConnection()
    {
        $this->connection = new mysqli($this->DBhost, $this->DBuser, $this->DBpassword, $this->DBname);
        if($this->connection->connect_error)
        {
            error_log("Database Connection Error: " . $this->connection->connect_error);
            echo " Error in Connection : " . $this->connection->connect_error . ". Please check your database credentials and make sure MySQL is running.";
            return false;
        }
        else
        {
            return true;
        }
    }

    public function closeConnection()
    {
        if($this->connection)
        {
            $this->connection->close();
        }
        else
        {
            echo "Connection is not opened";
        }
    }

    
    public function select($qry, $params = [])
    {
        if (empty($params)) {
            $result = $this->connection->query($qry);
        } else {
            $stmt = $this->connection->prepare($qry);
            if (!$stmt) {
                echo "Error : " . $this->connection->error;
                return false;
            }
            
            $this->bindParams($stmt, $params);
            $stmt->execute();
            $result = $stmt->get_result();
        }
        
        if(!$result)
        {
            echo "Error : " . mysqli_error($this->connection);
            return false;
        }
        else
        {
             return $result->fetch_all(MYSQLI_ASSOC);
        }
    }

    public function update($qry, $params = [])
    {
        if (empty($params)) {
            $result = $this->connection->query($qry);
        } else {
            $stmt = $this->connection->prepare($qry);
            if (!$stmt) {
                echo "Error : " . $this->connection->error;
                return false;
            }
            
            $this->bindParams($stmt, $params);
            $result = $stmt->execute();
        }
        
        if(!$result)
        {
            echo "Error : " . mysqli_error($this->connection);
            return false;
        }
        else
        {
             return $result;
        }
    }
    
    public function insert($qry, $params = [])
    {
        if (empty($params)) {
            $result = $this->connection->query($qry);
        } else {
            $stmt = $this->connection->prepare($qry);
            if (!$stmt) {
                echo "Error : " . $this->connection->error;
                return false;
            }
            
            $this->bindParams($stmt, $params);
            $result = $stmt->execute();
        }
        
        if(!$result)
        {
            echo "Error : " . mysqli_error($this->connection);
            return false;
        }
        else
        {
             return $this->connection->insert_id;
             
        }
    }
    
    public function delete($qry, $params = [])
    {
        if (empty($params)) {
            $result = $this->connection->query($qry);
        } else {
            $stmt = $this->connection->prepare($qry);
            if (!$stmt) {
                echo "Error : " . $this->connection->error;
                return false;
            }
            
            $this->bindParams($stmt, $params);
            $result = $stmt->execute();
        }
        
        if(!$result)
        {
            echo "Error : " . mysqli_error($this->connection);
            return false;
        }
        else
        {
             return $result;
        }
    }
    
    private function bindParams($stmt, $params)
    {
        if (empty($params)) {
            return;
        }
        
        $types = '';
        $values = [];
        
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } elseif (is_string($param)) {
                $types .= 's';
            } else {
                $types .= 's'; // default to string
            }
            $values[] = $param;
        }
        
        $stmt->bind_param($types, ...$values);
    }
}
?>