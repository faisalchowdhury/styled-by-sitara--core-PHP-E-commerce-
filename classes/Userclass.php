<?php
$filepath = realpath(dirname(__FILE__));
require_once ($filepath . "/../database/Config.php");

use database\Db;

class Userclass {
    private $db;

    public function __construct() {
        // Create a Db object and get the connection
        $dbObj = new Db();
        $this->db = $dbObj->dbcon();
    }

    public function adduser() {
        $userid = session_id();
        $select = "SELECT * FROM wg_siteuser WHERE sessionid = '$userid'";
        $selectquery = mysqli_query($this->db, $select);

        if (mysqli_num_rows($selectquery) < 1) {
            $insert = "INSERT INTO wg_siteuser (sessionid) VALUES ('$userid')";
            $insertquery = mysqli_query($this->db, $insert);
        }
    }

    // TOTAL USER
    public function totaluser() {
        $select = "SELECT * FROM wg_siteuser";
        $query = mysqli_query($this->db, $select);
        return mysqli_num_rows($query);
    }

    // Filter User
    public function filteruser($data) {
        $form = $data['from-date'];
        $to = $data['to-date'];
        $select = "SELECT * FROM wg_siteuser WHERE date BETWEEN '$form' AND '$to'";
        $query = mysqli_query($this->db, $select);

        $filtertotal = mysqli_num_rows($query);
        return "Visitor Between " . $form . ' to ' . $to . ' total : ' . $filtertotal;
    }
}