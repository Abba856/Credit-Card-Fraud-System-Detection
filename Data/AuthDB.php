<?php 

require_once '../Business/Person.php';
require_once '../Data/Database.php';
require_once '../Business/Admin.php';
require_once '../Business/User.php';


class AuthDB
{
    protected $db;

    public function login(Person $person)
    {
        $this->db = new Database;

        if($this->db->openConnection())
        {   $u = $person->getUsername();
            $p = $person->getPassword();
            $query="select * from login where Username=?";
            $result=$this->db->select($query, [$u]);
            
            // If a user is found, verify the password
            if(count($result) > 0) {
                if(!password_verify($p, $result[0]["Password"])) {
                    $result = false; // Set result to false to trigger the wrong password logic
                }
            }

            if($result===false)
            {
                echo "Error in Query";
                return false;
            }
            else
            {
              
                if(count($result)==0)
                {
                    if(!isset($_SESSION))
                    {
                        session_start();
                    }
                    $_SESSION["errMsg"]="You have entered wrong Username or Password";
                    $this->db->closeConnection();
                    return false;
                }
                else
                {
                    if(!isset($_SESSION))
                    {
                        session_start();
                    }
                    $_SESSION["id"]=$result[0]["LoginID"];
                    $_SESSION["username"]=$result[0]["Username"];
                    $lid=$_SESSION["id"];
                    $query2="select UserID from user where Login_id=?";
                    $userid=$this->db->select($query2, [$lid]);
                    $_SESSION["userid"]=$userid[0]["UserID"];
                    $_SESSION["block"]=$result[0]["blocked"];

                    $query2="select AdminID from admin where Login_id=?";
                    $adminid=$this->db->select($query2, [$lid]);
                    $_SESSION["adminid"]=$adminid[0]["AdminID"];

                    if($result[0]["Type"]==0)
                    {
                        $_SESSION["type"]="Admin";
                    }
                    else
                    {
                        $_SESSION["type"]="User";
                    }
                    $this->db->closeConnection();
                    return true;
                }
            }
        }
        else
        {
            echo "Error in Database Connection";
            return false;
        }
    }

    public function register(User $user)
    {
        $this->db=new Database;
        if($this->db->openConnection())
        {   $un=$user->getUsername();
            $up=password_hash($user->getPassword(), PASSWORD_DEFAULT);
            $fn=$user->getFirstName();
            $ln=$user->getLastName();
            $em=$user->getEmail();
            $avg=$user->getAverage();
            $l=$user->getLocation();
            $cdn = $user->creditcard->getCDnumber();
            $cdp = $user->creditcard->getCDpassword();
            $cvv = $user->creditcard->getCvv();
            $cdb = $user->creditcard->getBalance();
            $cdd = $user->creditcard->getExpiryDate();
            $q1 = $user->security->getQ1();
            $q2 = $user->security->getQ2();
            $q3 = $user->security->getQ3();
            $ans1 = $user->security->getAns1();
            $ans2 = $user->security->getAns2();
            $ans3 = $user->security->getAns3();
            
        
            $qr="select * from login where Username=?";
            $qr2="select * from cd where CDnumber=?";
            $r1=$this->db->select($qr, [$un]);
            $r2=$this->db->select($qr2, [$cdn]);
        if (!is_numeric($cdn) || !is_numeric($cvv) || !is_numeric($avg)
          || !is_numeric($cdb) || !is_numeric($cdd) || !is_numeric($cdp) 
          || count($r1)!=0 || count($r2)!=0 || $cdd <= 2022)    
            {
                $_SESSION["errMsg"]="invalid information";
                $this->db->closeConnection();
                return false;
            }
        
    
        else{
            $query="INSERT INTO login (Username, Password, Type, blocked) VALUES (?, ?, 1, 0)";
            $loginid=$this->db->insert($query, [$un, $up]);
            $query1="INSERT INTO user (Firstname, Lastname, Email, AverageWithdraw, Location, Login_id) VALUES (?, ?, ?, ?, ?, ?)";
            $userid=$this->db->insert($query1, [$fn, $ln, $em, $avg, $l, $loginid]);
            $query2="INSERT INTO cd (CDnumber, CDpassword, cvvNumber, expiryDate, Balance, User_id) VALUES (?, ?, ?, ?, ?, ?)";
            $result=$this->db->insert($query2, [$cdn, $cdp, $cvv, $cdd, $cdb, $userid]);
            $query3="INSERT INTO security (Q1, Ans1, Q2, Ans2, Q3, Ans3, User_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $result=$this->db->insert($query3, [$q1, $ans1, $q2, $ans2, $q3, $ans3, $userid]);

            if($loginid!=false)

            {
                // Set the session data for use by the calling script
                $_SESSION["id"]=$loginid;
                $_SESSION["userid"]=$userid;
                $_SESSION["username"]=$user->getUsername();
                $_SESSION["type"]="User";
                $_SESSION["block"]=0;
                $this->db->closeConnection();
                return true;
            }

            else
            {
                $_SESSION["errMsg"]="Somthing went wrong... try again later";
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
    public function forgotPassword($u)
    {
        $this->db = new Database;

        if($this->db->openConnection())
        {  
            $query="select * from login where Username=?";
            $result=$this->db->select($query, [$u]);
            if($result===false || count($result) == 0)
            {
                echo "Error in Query";
                return false;
            }
            else
            {
                $loginid = $result[0]["LoginID"];
                    if($result[0]["Type"]==0)
                    {   $admin = new Admin();
                        $admin->setPassword($result[0]["Password"]); // Still return the hashed password for comparison
                        $query="select * from admin where Login_id=?";
                        $result1=$this->db->select($query, [$loginid]);
                        $admin->setAdminID($result1[0]["AdminID"]);
                        return $admin;
                    }
                    else
                    {   $arr=array();
                        $query="select * from user where Login_id=?";
                        $result1=$this->db->select($query, [$loginid]);
                        $arr[0]=$result1[0]["UserID"];
                        $arr[1]=$loginid;
                        return $arr;
                    }
                    $this->db->closeConnection();
                    return true;
                
            }
        }
        else
        {
            echo "Error in Database Connection";
            return false;
        }
    }

    public function checkUsername($u)
    {
        $this->db = new Database;

        if($this->db->openConnection())
        {  
            $query="select * from login where Username=?";
            $result=$this->db->select($query, [$u]);

            if($result===false)
            {
                echo "Error in Query";
                return false;
            }
            else
            {
              
                if(count($result)==0)
                {
                    
                    return "You have entered wrong Username";
                }
                else
                {
                    if($result[0]["Type"]==0)
                    {$this->db->closeConnection();
                      return"Admin";
                    }
                    else
                    {$this->db->closeConnection();
                        return"User";
                    }
                    
                    
                }
            }
        }
        else
        {
            echo "Error in Database Connection";
            return false;
        }
    }

    public function checkSecurity(User $user , $userid)
    {
        $this->db = new Database;

        if($this->db->openConnection())
        {   $q1 = $user->security->getQ1();
            $q2 = $user->security->getQ2();
            $q3 = $user->security->getQ3();
            $ans1 = $user->security->getAns1();
            $ans2 = $user->security->getAns2();
            $ans3 = $user->security->getAns3();

            $query="select * from security where Q1=? and Q2=? and Q3=? and Ans1=? and Ans2=? and Ans3=? and User_id=?";
            $result=$this->db->select($query, [$q1, $q2, $q3, $ans1, $ans2, $ans3, $userid]);

            if($result===false)
            {
                echo "Error in Query";
                return false;
            }
            else
            {
              
                if(count($result)==1)
                {
                  
                    $this->db->closeConnection();
                    return true;
                }
                else
                {
                    if(!isset($_SESSION))
                    {
                        session_start();
                    }
                    $_SESSION["errMsg"]="wrong answers";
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

}

?>