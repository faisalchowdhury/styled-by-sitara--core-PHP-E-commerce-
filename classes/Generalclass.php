<?php 
$filepath = realpath(dirname(__FILE__));
require_once ($filepath . "/../database/Config.php");

use database\Db;

class Generalclass {
    private $db;

    public function __construct() {
        // Properly instantiate Db and store the connection
        $dbObj = new Db();
        $this->db = $dbObj->dbcon();
    }

    /** Get General Settings Data */
    public function getgeneral() {
        $select = "SELECT * FROM wg_general WHERE generalid='1'";
        return mysqli_query($this->db, $select);
    }

    /** Update General */
    public function updategeneral($data, $file) {
        $title = $data['title'];
        $heading = $data['heading'];
        $permitted = array('jpg', 'png', 'jpeg', 'jfif');

        $fileicon = $file['flaticon'];
        $flaticonname = $fileicon['name'];
        $flaticontmp = $fileicon['tmp_name'];

        $filelogo = $file['logo'];
        $logoname = $filelogo['name'];
        $logotmp = $filelogo['tmp_name'];

        $productmsg = '';

        if (empty($flaticonname) && empty($logoname)) {
            $update = "UPDATE wg_general SET title='$title', heading='$heading' WHERE generalid='1'";
            mysqli_query($this->db, $update);

        } elseif (empty($logoname)) {
            $div = explode('.', $flaticonname);
            $ext = strtolower(end($div));
            if (in_array($ext, $permitted)) {
                $uniqueName = md5(time()) . $flaticonname;
                $upload = "upload/" . $uniqueName;
                move_uploaded_file($flaticontmp, $upload);
                $update = "UPDATE wg_general SET title='$title', flaticon='$uniqueName', heading='$heading' WHERE generalid='1'";
                mysqli_query($this->db, $update);
            } else {
                return "This file is not 'jpg', 'png', or 'jpeg'";
            }

        } elseif (empty($flaticonname)) {
            $div = explode('.', $logoname);
            $ext = strtolower(end($div));
            if (in_array($ext, $permitted)) {
                $uniqueName = md5(time()) . $logoname;
                $upload = "upload/" . $uniqueName;
                move_uploaded_file($logotmp, $upload);
                $update = "UPDATE wg_general SET title='$title', logo='$uniqueName', heading='$heading' WHERE generalid='1'";
                mysqli_query($this->db, $update);
            } else {
                return "This file is not 'jpg', 'png', or 'jpeg'";
            }

        } else {
            $div1 = explode('.', $flaticonname);
            $ext1 = strtolower(end($div1));
            $div2 = explode('.', $logoname);
            $ext2 = strtolower(end($div2));
            if (in_array($ext1, $permitted) && in_array($ext2, $permitted)) {
                $uniqueIcon = md5(time()) . $flaticonname;
                $uploadIcon = "upload/" . $uniqueIcon;
                move_uploaded_file($flaticontmp, $uploadIcon);

                $uniqueLogo = md5(time()) . $logoname;
                $uploadLogo = "upload/" . $uniqueLogo;
                move_uploaded_file($logotmp, $uploadLogo);

                $update = "UPDATE wg_general SET flaticon='$uniqueIcon', logo='$uniqueLogo', title='$title', heading='$heading' WHERE generalid='1'";
                mysqli_query($this->db, $update);
            } else {
                return "This file is not 'jpg', 'png', or 'jpeg'";
            }
        }
    }

    /** Get Social */
    public function getsocial() {
        $select = "SELECT * FROM wg_social WHERE socialid='1'";
        return mysqli_query($this->db, $select);
    }

    /** Update Social */
    public function updatesocial($data) {
        $facebook = $data['facebook'];
        $instagram = $data['instagram'];
        $youtube = $data['youtube'];
        $update = "UPDATE wg_social SET facebook='$facebook', instagram='$instagram', youtube='$youtube' WHERE socialid='1'";
        mysqli_query($this->db, $update);
    }

    /** Search Product */
    public function searchproduct($search) {
        $select = "SELECT * FROM wg_product WHERE productname LIKE '%$search%' OR description LIKE '%$search%'";
        return mysqli_query($this->db, $select);
    }

    /** Subscribe */
    public function subscribe($data) {
        $email = mysqli_real_escape_string($this->db, $data['email']);
        $select = "SELECT * FROM wg_subscribe WHERE email='$email'";
        $result = mysqli_query($this->db, $select);
        if (mysqli_num_rows($result) > 0) {
            return "<span style='color:white'> You Already Subscribed! </span>";
        } else {
            $insert = "INSERT INTO wg_subscribe (email) VALUES ('$email')";
            mysqli_query($this->db, $insert);
            return "<span style='color:#fff'> Thanks for subscribing! </span>";
        }
    }

    /** Get Subscribers */
    public function subscriber() {
        $select = "SELECT * FROM wg_subscribe";
        return mysqli_query($this->db, $select);
    }

    /** Delete Subscriber */
    public function delsubscriber($subid) {
        $delete = "DELETE FROM wg_subscribe WHERE subscriberid='$subid'";
        mysqli_query($this->db, $delete);
    }

    /** Get Slider */
    public function getslider() {
        $select = "SELECT * FROM wg_slider WHERE sliderid='1'";
        return mysqli_query($this->db, $select);
    }

    /** Update Slider */
    public function updateslider($data, $file) {
        $slidertext = mysqli_real_escape_string($this->db, $data['slidertext']);
        $description = mysqli_real_escape_string($this->db, $data['description']);
        $permitted = array('jpg', 'png', 'jpeg', 'jfif');

        $slider1 = $file['slider1'];
        $slider2 = $file['slider2'];
        $slider3 = $file['slider3'];

        $files = [$slider1, $slider2, $slider3];
        $uploads = [];

        foreach ($files as $file) {
            $name = $file['name'];
            $tmp = $file['tmp_name'];
            $div = explode('.', $name);
            $ext = strtolower(end($div));
            if (!in_array($ext, $permitted) || empty($name)) {
                return "File must not be empty and must be jpg, png, or jpeg";
            }
            $uniqueName = md5(time()) . $name;
            $uploadPath = "upload/" . $uniqueName;
            move_uploaded_file($tmp, $uploadPath);
            $uploads[] = $uniqueName;
        }

        $update = "UPDATE wg_slider SET slidertext='$slidertext', description='$description',
                    slider1='{$uploads[0]}', slider2='{$uploads[1]}', slider3='{$uploads[2]}' WHERE sliderid='1'";
        mysqli_query($this->db, $update);
        return "Slider updated successfully!";
    }

    /** Get Bkash */
    public function getbkash() {
        $select = "SELECT * FROM wg_bkash WHERE id='1'";
        return mysqli_query($this->db, $select);
    }

    /** Update Bkash */
    public function updatebkash($data) {
        $bkash = $data['bkash'];
        $update = "UPDATE wg_bkash SET bkash='$bkash'";
        mysqli_query($this->db, $update);
        header('Location: bkash.php');
    }

    /** Get Footer */
    public function getfooter() {
        $select = "SELECT * FROM wg_footer WHERE id='1'";
        return mysqli_query($this->db, $select);
    }

    /** Update Footer */
    public function updatefooter($data) {
        $aboutus = $data['aboutus'];
        $contactus = $data['contactus'];
        $update = "UPDATE wg_footer SET aboutus='$aboutus', contactus='$contactus' WHERE id='1'";
        mysqli_query($this->db, $update);
        return "<span style='color:green;'>Updated Successfully</span>";
    }

    /** Get Services */
    public function getservice1() {
        $select = "SELECT * FROM wg_service WHERE serviceid='1'";
        return mysqli_query($this->db, $select);
    }
    public function getservice2() {
        $select = "SELECT * FROM wg_service WHERE serviceid='2'";
        return mysqli_query($this->db, $select);
    }
    public function getservice3() {
        $select = "SELECT * FROM wg_service WHERE serviceid='3'";
        return mysqli_query($this->db, $select);
    }

    /** Update Services */
    public function updateservice1($data) {
        $heading = $data['service1heading'];
        $text = $data['service1text'];
        $update = "UPDATE wg_service SET serviceheading='$heading', servicetext='$text' WHERE serviceid='1'";
        mysqli_query($this->db, $update);
    }

    public function updateservice2($data) {
        $heading = $data['service2heading'];
        $text = $data['service2text'];
        $update = "UPDATE wg_service SET serviceheading='$heading', servicetext='$text' WHERE serviceid='2'";
        mysqli_query($this->db, $update);
    }

    public function updateservice3($data) {
        $heading = $data['service3heading'];
        $text = $data['service3text'];
        $update = "UPDATE wg_service SET serviceheading='$heading', servicetext='$text' WHERE serviceid='3'";
        mysqli_query($this->db, $update);
    }

    /** Privacy Policy */
    public function getprivacypage() {
        $select = "SELECT * FROM wg_privacypolicy WHERE id='1'";
        return mysqli_query($this->db, $select);
    }

    public function updateprivacy($data) {
        $headline = $data['headline'];
        $description = $data['description'];
        $update = "UPDATE wg_privacypolicy SET headline='$headline', description='$description'";
        mysqli_query($this->db, $update);
        return "Privacy Policy Page Updated Successfully";
    }
}