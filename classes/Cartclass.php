<?php
$filepath = realpath(dirname(__FILE__));
require_once($filepath . "/../database/Config.php");

use database\Db;

class Cartclass {
    private $db;

    public function __construct() {
        $dbObj = new Db();
        $this->db = $dbObj->dbcon();
    }

    // Add to Cart
    public function addtocart($data, $proid) {
        if (isset($_SESSION['cmrid'])) {
            $cmrid = $_SESSION['cmrid'];
            $quantity = mysqli_real_escape_string($this->db, $data['quantity']);
            $color = mysqli_real_escape_string($this->db, $data['color']);

            $select = "SELECT * FROM wg_product WHERE productid='$proid'";
            $selectquery = mysqli_query($this->db, $select);
            $fetchproduct = mysqli_fetch_array($selectquery);

            if ($fetchproduct) {
                $productid = $fetchproduct['productid'];
                $productname = $fetchproduct['productname'];
                $price = $fetchproduct['price'];
                $image = $fetchproduct['image1'];

                $selectcart = "SELECT * FROM wg_cart WHERE productid='$proid' AND cmrid='$cmrid'";
                $cartquery = mysqli_query($this->db, $selectcart);

                if (mysqli_num_rows($cartquery) >= 1) {
                    return "Product Already Added";
                } else {
                    $insert = "INSERT INTO wg_cart (cmrid, productid, productname, price, quantity, image, color)
                               VALUES ('$cmrid', '$productid', '$productname', '$price', '$quantity', '$image', '$color')";
                    $insertquery = mysqli_query($this->db, $insert);

                    if ($insertquery) {
                        header('Location: cart.php');
                        exit;
                    }
                }
            }
        }
    }

    // Get Cart Items
    public function getcart($cmrid) {
        $select = "SELECT * FROM wg_cart WHERE cmrid = '$cmrid'";
        return mysqli_query($this->db, $select);
    }

    // Update Quantity
    public function updatequantity($data) {
        $cartid = mysqli_real_escape_string($this->db, $data['cartid']);
        $quantity = mysqli_real_escape_string($this->db, $data['quantity']);
        $cmrid = $_SESSION['cmrid'];

        if ($quantity <= 0) {
            return "<span style='color:red'>You can't set quantity to 0</span>";
        } else {
            $update = "UPDATE wg_cart SET quantity='$quantity' WHERE cartid='$cartid' AND cmrid='$cmrid'";
            $query = mysqli_query($this->db, $update);
            if ($query) {
                header("Location: cart.php");
                exit;
            }
        }
    }

    // Delete Cart Item
    public function deletecart($data) {
        $cartid = mysqli_real_escape_string($this->db, $data['delcartid']);

        $delete = "DELETE FROM wg_cart WHERE cartid='$cartid'";
        $query = mysqli_query($this->db, $delete);

        if ($query) {
            header("Location: cart.php");
            exit;
        }
    }

    // Count Cart Rows
    public function cartrow() {
        $cmrid = $_SESSION['cmrid'];
        $select = "SELECT * FROM wg_cart WHERE cmrid='$cmrid'";
        $query = mysqli_query($this->db, $select);
        return mysqli_num_rows($query);
    }
}