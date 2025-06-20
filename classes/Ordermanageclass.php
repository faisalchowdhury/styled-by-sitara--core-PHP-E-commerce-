<?php 
$filepath = realpath(dirname(__FILE__));
require_once($filepath . "/../database/Config.php");

use database\Db;

class Ordermanageclass {
    private $db;

    public function __construct() {
        $dbObj = new Db();
        $this->db = $dbObj->dbcon();
    }

    public function updatecmr($data) {
        session_start();
        $cmrid = $_SESSION['cmrid'] ?? null;
        if (!$cmrid) return false;

        // Escape inputs
        $fname = mysqli_real_escape_string($this->db, $data['fname']);
        $lname = mysqli_real_escape_string($this->db, $data['lname']);
        $email = mysqli_real_escape_string($this->db, $data['email']);
        $mobile = mysqli_real_escape_string($this->db, $data['mobile']);
        $address = mysqli_real_escape_string($this->db, $data['address']);
        $address2 = mysqli_real_escape_string($this->db, $data['address2']);
        $country = mysqli_real_escape_string($this->db, $data['country']);
        $state = mysqli_real_escape_string($this->db, $data['state']);
        $zip = mysqli_real_escape_string($this->db, $data['zip']);

        $update = "UPDATE wg_customer SET 
            fname='$fname',
            lname='$lname',
            email='$email',
            mobile='$mobile',
            address='$address',
            address2='$address2',
            country='$country',
            state='$state',
            zip='$zip'
            WHERE cmrid='$cmrid'";

        $query = mysqli_query($this->db, $update);

        if ($query) {
            header("Location: checkout.php?cmrid=" . $cmrid);
            exit;
        }
    }

    // Order Manage
    public function ordermanage($data, $cmrid) {
        // Escape payment data
        $bkashno = mysqli_real_escape_string($this->db, $data['bkashno']);
        $bkashtid = mysqli_real_escape_string($this->db, $data['bkashtid']);
        $senttk = mysqli_real_escape_string($this->db, $data['senttk']);

        // Insert order session
        $insertorder = "INSERT INTO wg_order_session (cmrid, bkashno, bkashtid, senttk) VALUES ('$cmrid', '$bkashno', '$bkashtid', '$senttk')";
        $orderquery = mysqli_query($this->db, $insertorder);

        // Get last inserted order session ID
        $ordersessionid = mysqli_insert_id($this->db);
        if (!$ordersessionid) {
            // Handle error
            return false;
        }

        // Insert orders from cart
        $selectcart = "SELECT * FROM wg_cart WHERE cmrid='$cmrid'";
        $cartquery = mysqli_query($this->db, $selectcart);

        if (!$cartquery) return false;

        while ($getproduct = mysqli_fetch_assoc($cartquery)) {
            $productid = $getproduct['productid'];
            $productname = $getproduct['productname'];
            $quantity = $getproduct['quantity'];
            $color = $getproduct['color'];
            $price = $getproduct['price'] * $quantity;
            $image = $getproduct['image'];

            $insert = "INSERT INTO wg_order (cmrid, productid, productname, quantity, color, price, image, ordersessionid) VALUES ('$cmrid', '$productid', '$productname', '$quantity', '$color', '$price', '$image', '$ordersessionid')";
            $insertquery = mysqli_query($this->db, $insert);

            if ($insertquery) {
                // Send email notification to admin
                $subject = "You Got a New Order from Sitara. Visit Admin Panel for more info";
                $body = "Order Item >>> Id NO: $productid . Product Name: $productname";
                $sender = 'From: demo.com';
                $receiver = 'chowdhuryfaisal66@gmail.com';
                mail($receiver, $subject, $body, $sender);
            }
        }

        // Delete cart after order placed
        $deletecart = "DELETE FROM wg_cart WHERE cmrid='$cmrid'";
        mysqli_query($this->db, $deletecart);

        // Notify customer by email
        $selectcmr = "SELECT * FROM wg_customer WHERE cmrid='$cmrid'";
        $selectquery = mysqli_query($this->db, $selectcmr);
        $fetchcmr = mysqli_fetch_assoc($selectquery);
        $cmremail = $fetchcmr['email'] ?? '';

        if ($cmremail) {
            $subject = "Diet Ghor: You Placed An Order";
            $body = "Your order is pending now. We will check your payment and confirm your order soon. Please check your order page.";
            $sender = 'From: demo.com';
            mail($cmremail, $subject, $body, $sender);
        }

        header('Location: ordersuccess.php');
        exit;
    }

    // Get all order sessions
    public function getordersession() {
        $select = "SELECT * FROM wg_order_session ORDER BY ordersessionid DESC";
        return mysqli_query($this->db, $select);
    }

    // Get orders by session id
    public function getorder($id) {
        $select = "SELECT * FROM wg_order WHERE ordersessionid='$id'";
        return mysqli_query($this->db, $select);
    }

    // Get all orders
    public function getallorder() {
        $select = "SELECT * FROM wg_order ORDER BY orderid DESC";
        return mysqli_query($this->db, $select);
    }

    // Processing Order
    public function processing($orderid) {
        $updateSession = "UPDATE wg_order_session SET status='processing' WHERE ordersessionid='$orderid'";
        $updateOrder = "UPDATE wg_order SET status='processing' WHERE ordersessionid='$orderid'";

        $sessionQuery = mysqli_query($this->db, $updateSession);
        $orderQuery = mysqli_query($this->db, $updateOrder);

        if ($sessionQuery && $orderQuery) {
            header('Location: order.php');
            exit;
        }
    }

    // Delivered Order
    public function delivered($orderid) {
        $updateSession = "UPDATE wg_order_session SET status='delivered' WHERE ordersessionid='$orderid'";
        $updateOrder = "UPDATE wg_order SET status='delivered' WHERE ordersessionid='$orderid'";

        $sessionQuery = mysqli_query($this->db, $updateSession);
        $orderQuery = mysqli_query($this->db, $updateOrder);

        if ($sessionQuery && $orderQuery) {
            header('Location: order.php');
            exit;
        }
    }

    // Cancel Order
    public function cancel($orderid) {
        $updateSession = "UPDATE wg_order_session SET status='cancel' WHERE ordersessionid='$orderid'";
        $updateOrder = "UPDATE wg_order SET status='cancel' WHERE ordersessionid='$orderid'";

        $sessionQuery = mysqli_query($this->db, $updateSession);
        $orderQuery = mysqli_query($this->db, $updateOrder);

        if ($sessionQuery && $orderQuery) {
            header('Location: order.php');
            exit;
        }
    }

    // Frontend: Get orders by customer id
    public function getorderbycmr($cmrid) {
        $select = "SELECT * FROM wg_order WHERE cmrid='$cmrid' ORDER BY ordersessionid DESC";
        return mysqli_query($this->db, $select);
    }
}