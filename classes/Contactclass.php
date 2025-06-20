<?php
$filepath = realpath(dirname(__FILE__));
require_once($filepath . "/../database/Config.php");

use database\Db;

class Contactclass {
    private $db;

    public function __construct() {
        $dbObj = new Db();
        $this->db = $dbObj->dbcon();
    }

    // Insert Message
    public function insertmsg($data) {
        $name = mysqli_real_escape_string($this->db, $data['name']);
        $email = mysqli_real_escape_string($this->db, $data['email']);
        $mobile = mysqli_real_escape_string($this->db, $data['mobile']);
        $message = mysqli_real_escape_string($this->db, $data['message']);

        $insert = "INSERT INTO wg_contact (name, email, mobile, message) 
                   VALUES ('$name', '$email', '$mobile', '$message')";

        $query = mysqli_query($this->db, $insert);

        if ($query) {
            return "<h6 style='color:green; text-align:center;'>Thank You For Your Message!</h6>";
        } else {
            return "<h6 style='color:red; text-align:center;'>Failed to send your message.</h6>";
        }
    }

    // Get new contact messages
    public function getcontact() {
        $select = "SELECT * FROM wg_contact WHERE status='new'";
        return mysqli_query($this->db, $select);
    }

    // Get seen contact messages
    public function getseen() {
        $select = "SELECT * FROM wg_contact WHERE status='seen'";
        return mysqli_query($this->db, $select);
    }

    // View single contact message
    public function viewcontact($viewid) {
        $viewid = mysqli_real_escape_string($this->db, $viewid);
        $select = "SELECT * FROM wg_contact WHERE contactid='$viewid'";
        return mysqli_query($this->db, $select);
    }

    // Mark message as seen
    public function seencontact($seenid) {
        $seenid = mysqli_real_escape_string($this->db, $seenid);
        $update = "UPDATE wg_contact SET status='seen' WHERE contactid='$seenid'";
        return mysqli_query($this->db, $update);
    }
}
