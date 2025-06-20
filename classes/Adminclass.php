<?php
$filepath = realpath(dirname(__FILE__));
require_once ($filepath . "/../database/Config.php");

use database\Db;

class Adminclass {
    private $db;

    public function __construct() {
        $dbObj = new Db();
        $this->db = $dbObj->dbcon();
    }

    // Get Admin Details
    public function getadmin() {
        $select = "SELECT * FROM wg_admin";
        return mysqli_query($this->db, $select);
    }

    // Update Admin
    public function updateadmin($data) {
        $id = mysqli_real_escape_string($this->db, $data['adminid']);
        $admin = mysqli_real_escape_string($this->db, $data['admin']);
        $email = mysqli_real_escape_string($this->db, $data['email']);
        $password = mysqli_real_escape_string($this->db, $data['password']);
        $cpassword = mysqli_real_escape_string($this->db, $data['cpassword']);

        if ($password === $cpassword) {
            $update = "UPDATE wg_admin SET admin='$admin', email='$email', password='$password' WHERE id='$id'";
            mysqli_query($this->db, $update);
            return "<span style='color:green;'>Admin Updated Successfully</span>";
        } else {
            return "<span style='color:red;'>Password and Confirm Password do not match</span>";
        }
    }

    // Admin Login
    public function adminlogin($data) {
        $email = mysqli_real_escape_string($this->db, $data['email']);
        $password = mysqli_real_escape_string($this->db, $data['password']);

        $select = "SELECT * FROM wg_admin WHERE email='$email' AND password='$password'";
        $query = mysqli_query($this->db, $select);

        if (mysqli_num_rows($query) === 1) {
            $fetchadmin = mysqli_fetch_array($query);
            $_SESSION['admin'] = $fetchadmin['email'];
            header('Location: index.php');
            exit;
        } else {
            return "<span style='color:red;'>Email or Password Not Matching</span>";
        }
    }
}