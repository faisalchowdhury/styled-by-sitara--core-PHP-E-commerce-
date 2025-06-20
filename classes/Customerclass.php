<?php
$filepath = realpath(dirname(__FILE__));
require_once($filepath . "/../database/Config.php");

use database\Db;

class Customerclass {
    private $db;

    public function __construct() {
        $dbObj = new Db();
        $this->db = $dbObj->dbcon();
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Register Customer
    public function registercustomer($data) {
        $fname = mysqli_real_escape_string($this->db, trim($data['fname']));
        $lname = mysqli_real_escape_string($this->db, trim($data['lname']));
        $email = mysqli_real_escape_string($this->db, trim($data['email']));
        $password = trim($data['password']);
        $cpassword = trim($data['cpassword']);

        if (empty($fname) || empty($lname) || empty($email) || empty($password) || empty($cpassword)) {
            return "<span style='color:red'>Fields must not be empty</span>";
        }

        // Check if email already exists
        $select = "SELECT * FROM wg_customer WHERE email='$email'";
        $squery = mysqli_query($this->db, $select);
        if (mysqli_num_rows($squery) > 0) {
            return "<span style='color:red;'>Email Address Already Registered</span>";
        }

        if ($password !== $cpassword) {
            return "<span style='color:red'>Password and Confirm Password do not match</span>";
        }

        // Hash the password for security
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $insert = "INSERT INTO wg_customer (fname, lname, email, password) VALUES ('$fname', '$lname', '$email', '$hashedPassword')";
        $query = mysqli_query($this->db, $insert);

        if ($query) {
            return "<span style='color:green'>Successfully Registered</span>";
        } else {
            return "<span style='color:red'>Registration failed</span>";
        }
    }

    // Login Check
    public function logincheck($data) {
        $email = mysqli_real_escape_string($this->db, trim($data['email']));
        $password = trim($data['password']);

        $select = "SELECT * FROM wg_customer WHERE email='$email'";
        $query = mysqli_query($this->db, $select);

        if ($query && mysqli_num_rows($query) === 1) {
            $user = mysqli_fetch_assoc($query);
            // Verify password
            if (password_verify($password, $user['password'])) {
                $_SESSION['cmrid'] = $user['cmrid'];
                header("Location: index.php");
                exit;
            } else {
                return "<span style='color:red'>Email or Password not matching</span>";
            }
        } else {
            return "<span style='color:red'>Email or Password not matching</span>";
        }
    }

    // Get logged-in customer data
    public function getcmrdata() {
        if (!isset($_SESSION['cmrid'])) {
            return false;
        }
        $cmrid = mysqli_real_escape_string($this->db, $_SESSION['cmrid']);
        $select = "SELECT * FROM wg_customer WHERE cmrid='$cmrid'";
        return mysqli_query($this->db, $select);
    }

    // Get user by ID
    public function getuser($cmrid) {
        $cmrid = mysqli_real_escape_string($this->db, $cmrid);
        $select = "SELECT * FROM wg_customer WHERE cmrid='$cmrid'";
        return mysqli_query($this->db, $select);
    }
}
