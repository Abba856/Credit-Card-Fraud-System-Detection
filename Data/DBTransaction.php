<?php 

require_once '../Business/Transactions.php';
require_once '../Data/Database.php';

class DBTransaction
{
    protected $db;
    public $connection;
    
    public function getTransactions($userid)
    {
       
        $this->db=new Database;
        if($this->db->openConnection())
        {
           
           $query="select * from transactions WHERE User_id =?";
           return $this->db->select($query, [$userid]);
        }
        else
        {
           echo "Error in Database Connection";
           return false; 
        }
        
    }
    private function detection($amount,$location)
    {
       
        $this->db=new Database;
        if($this->db->openConnection())
        {
           $userid = $_SESSION["userid"];
           $query="select AverageWithdraw,Location from user WHERE UserID = ?";
           $result = $this->db->select($query, [$userid]);
           if(count($result) == 0) {
               return false;
           }
           if((($result[0]["AverageWithdraw"]*1.3)<$amount) || ($result[0]["Location"]!=$location)){
              return false;
           }
           else 
              return true;

        }
        else
        {
           echo "Error in Database Connection";
           return false; 
        }
        
    }

    public function withdraw(Transactions $trans)
    {
      $this->db=new Database;
      if($this->db->openConnection())
      {
         $date = $trans->getDate();
         $amount = $trans->getAmount();
         $loc = $trans->getLocation();
         $userid = $_SESSION["userid"];
         if(!isset($_SESSION))
         {
            session_start();
         }
         $_SESSION["errMsg"]="";
         if($this->detection($amount,$loc)){
         
            $query="select Balance from cd WHERE User_id = ?";
            $result = $this->db->select($query, [$userid]);
        
            if(count($result) > 0 && $result[0]["Balance"] >= $amount){ 
               $query="INSERT INTO transactions (Date , Type , Amount ,Location , User_id) VALUES (?, 'Withdraw' , ?, ?, ?)";
               $this->db->insert($query, [$date, $amount, $loc, $userid]);
               $add= "UPDATE cd SET Balance = GREATEST(0, Balance - ?) WHERE User_id = ?";
               $this->db->update($add, [$amount, $userid]);
               return true;
                                                  }
           else{
           $_SESSION["errMsg"]="Not enough money in your account";
           return false;

             }
                                           }
         else 
         return false;
      
      }
        else
        {
           echo "Error in Database Connection";
           return false; 
        }


    }


    public function deposit(Transactions $trans)
    {
        $this->db=new Database;
        if($this->db->openConnection())
        {
           $date = $trans->getDate();
           $amount = $trans->getAmount();
           $loc = $trans->getLocation();
           $userid = $_SESSION ["userid"];
           $query="INSERT INTO transactions (Date , Type , Amount ,Location , User_id) VALUES (?, 'Deposit' , ?, ?, ?)";
           $this->db->insert($query, [$date, $amount, $loc, $userid]);
           $add= "UPDATE cd SET Balance =  (Balance + ?) WHERE User_id = ?";
           $this->db->update($add, [$amount, $userid]);
           return true;
        }
        else
        {
           echo "Error in Database Connection";
           return false; 
        }
    }
   
}

?>