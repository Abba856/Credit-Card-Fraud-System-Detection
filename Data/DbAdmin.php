<?php 

require_once '../Business/Admin.php';
require_once '../Business/Person.php';
require_once '../Data/Database.php';
require_once '../Data/DBTransaction.php';

class DbAdmin
{
    protected $db;
    public $connection;
    
    public function getAdmins()
    {
       
        $this->db=new Database;
        if($this->db->openConnection())
        {
           $query="select * from admin";
           return $this->db->select($query);
        }
        else
        {
           echo "Error in Database Connection";
           return false; 
        }
        
    }
    public function getAdmin($adminId)
    {
       
        $this->db=new Database;
        if($this->db->openConnection())
        {
           $query="select * from admin where AdminID=?";
           return $this->db->select($query, [$adminId]);
        }
        else
        {
           echo "Error in Database Connection";
           return false; 
        }
        
    }
    public function getUserTransactions($userId)
    {
       $viewUser = new DBTransaction;
       $result=$viewUser-> getTransactions($userId);
       return $result;
        
    }
    public function getUsers()
    {
       
        $this->db=new Database;
        if($this->db->openConnection())
        {   
           $Fuser=array();
           $query="select * from user";  // Fixed table name to lowercase 'user'
           $users=$this->db->select($query);
           
           if($users !== false) {
               foreach($users as $us){
                   $userId=$us["UserID"];
                   $loginId=$us["Login_id"];
                   
                   // Get username from login table
                   $query1="select Username from login where LoginID=?";
                   $user1=$this->db->select($query1, [$loginId]);
                   
                   // Get credit card info
                   $query2="select CDnumber,Balance from cd where User_id=?";
                   $cad=$this->db->select($query2, [$userId]);
                   
                   // Safely merge the data
                   $merged_user = $us;
                   if($user1 !== false && count($user1) > 0) {
                       $merged_user = array_merge($merged_user, $user1[0]);
                   }
                   if($cad !== false && count($cad) > 0) {
                       $merged_user = array_merge($merged_user, $cad[0]);
                   }
                   
                   array_push($Fuser, $merged_user);
               }
           }
           return $Fuser;
        
        }
        else
        {
           error_log("Error in Database Connection in DbAdmin getUsers");
           return false; 
        }
        
    }
    public function addAdmin(Admin $admin)
    {
        $this->db = new Database;

        if($this->db->openConnection())
        {   $Fname = $admin->getFirstName();
            $Lname = $admin->getLastName();
            $username = $admin->getUsername();
            $password = password_hash($admin->getPassword(), PASSWORD_DEFAULT);
            $adminId = $admin->getAdminID();
            $query="select * from login where Username=?";
            $result=$this->db->select($query, [$username]);
            if($result===false)
            {
                echo "Error in Query";
                return false;
            }
            else
            {
              
                if(count($result)==0)
                {
                    $query="insert into login (Username, Password, Type, blocked) values (?, ?, 0, 0)";
                    $loginID=$this->db->insert($query, [$username, $password]);
                    $query="insert into admin (AdminID, FirstName, LastName, Login_id, User_id) values (?, ?, ?, ?, ?)";
                    $result=$this->db->insert($query, [$adminId, $Fname, $Lname, $loginID, $adminId]);
                    $this->db->closeConnection();
                    return true;
                }
                else
                {
                    if(!isset($_SESSION))
                    {
                        session_start();
                    }
                    $_SESSION["errMsg"]="Username Have Already Token";
                    $this->db->closeConnection();
                    return false;
                }
            }
        }
        else
        {
            echo "Error in Database Connection";
            return false;
        }
    }

    public function deleteAdmin($loginid,$adminId)
    {
        $this->db=new Database;
        if($this->db->openConnection())
        {  
            $query="delete FROM admin WHERE AdminID = ?";
            $result=$this->db->delete($query, [$adminId]);
            $query="delete FROM login WHERE LoginID = ?";
            $result=$this->db->delete($query, [$loginid]);
            $this->db->closeConnection();
            return $result;
            
        }
            
        
        else
        {
            echo "Error in Database Connection";
            return false;
        }
    }
}

?>