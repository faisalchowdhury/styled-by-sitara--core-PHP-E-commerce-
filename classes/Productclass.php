<?php 
$filepath = realpath(dirname(__FILE__));
require_once ($filepath . "/../database/Config.php");

use database\Db;

class Productclass {
    private $db;

    public function __construct() {
        $dbObj = new Db();
        $this->db = $dbObj->dbcon();
    }

    // Add Product Category
    public function productcategoryadd($data) {
        $category = mysqli_real_escape_string($this->db, $data['category']);
        $select = "SELECT * FROM wg_product_category WHERE category='$category'";
        $selectquery = mysqli_query($this->db, $select);

        if (mysqli_num_rows($selectquery) > 0) {
            return "<span style='color:red;'>'Category' already added</span>";
        } else {
            $insert = "INSERT INTO wg_product_category (category) VALUES('$category')";
            mysqli_query($this->db, $insert);
            return "<span style='color:green;'>Category Added</span>";
        }
    }

    // Get Product Categories
    public function getproductcategory() {
        $select = "SELECT * FROM wg_product_category";
        return mysqli_query($this->db, $select);
    }

    // Get Category for Edit
    public function getforedit($catid) {
        $select = "SELECT * FROM wg_product_category WHERE catid='$catid'";
        return mysqli_query($this->db, $select);
    }

    // Update Category
    public function updatecategory($data) {
        $catid = mysqli_real_escape_string($this->db, $data['catid']);
        $category = mysqli_real_escape_string($this->db, $data['category']);
        $update = "UPDATE wg_product_category SET category='$category' WHERE catid='$catid'";
        mysqli_query($this->db, $update);
        return "<span style='color:green;'>Category Updated</span>";
    }

    // Delete Product Category
    public function delproductcat($catid) {
        $delete = "DELETE FROM wg_product_category WHERE catid='$catid'";
        mysqli_query($this->db, $delete);
    }

    /////////////////////// Sub Category /////////////////////////////////

    // Add Subcategory
    public function subcategoryadd($data) {
        $category = mysqli_real_escape_string($this->db, $data['category']);
        $catid = mysqli_real_escape_string($this->db, $data['catid']);
        $select = "SELECT * FROM wg_subcategory WHERE category='$category' AND catid='$catid'";
        $selectquery = mysqli_query($this->db, $select);

        if (mysqli_num_rows($selectquery) > 0) {
            return "<span style='color:red;'>'Category' already added</span>";
        } else {
            $insert = "INSERT INTO wg_subcategory (catid, category) VALUES ('$catid', '$category')";
            mysqli_query($this->db, $insert);
            return "<span style='color:green;'>Subcategory Added</span>";
        }
    }

    // Get Subcategory by Main Category ID
    public function getsubcategory($id) {
        $select = "SELECT * FROM wg_subcategory WHERE catid='$id'";
        return mysqli_query($this->db, $select);
    }

    // Get Subcategory for Edit
    public function getsubforedit($subcatid) {
        $select = "SELECT * FROM wg_subcategory WHERE subcatid='$subcatid'";
        return mysqli_query($this->db, $select);
    }

    // Update Subcategory
    public function updatesubcategory($data) {
        $subcatid = mysqli_real_escape_string($this->db, $data['subcatid']);
        $category = mysqli_real_escape_string($this->db, $data['category']);
        $update = "UPDATE wg_subcategory SET category='$category' WHERE subcatid='$subcatid'";
        mysqli_query($this->db, $update);
        return "<span style='color:green;'>Subcategory Updated</span>";
    }

    // Delete Subcategory
    public function delsubcat($subcatid) {
        $delete = "DELETE FROM wg_subcategory WHERE subcatid='$subcatid'";
        mysqli_query($this->db, $delete);
        header('Location: subcategorylist.php?' . $_GET['subcatlist']);
    }

    // Select Categories
    public function selectcategory() {
        $select = "SELECT * FROM wg_product_category";
        return mysqli_query($this->db, $select);
    }

    // Get Subcategories by Product Main Category ID
    public function getproductsubcategory($maincatid) {
        $select = "SELECT * FROM wg_subcategory WHERE catid='$maincatid'";
        return mysqli_query($this->db, $select);
    }

    ////////////////////////// Product Section ////////////////////////////

    // Add Product
    public function productadd($data, $file) {
        $fields = ['promaincat', 'productname', 'subcatid', 'description', 'price', 'color1', 'color2', 'color3', 'color4', 'stock'];
        foreach ($fields as $field) {
            $$field = mysqli_real_escape_string($this->db, $data[$field]);
        }

        $permitted = ['jpg', 'png', 'jpeg', 'jfif'];

        $files = [
            'image1' => $file['image1'],
            'image2' => $file['image2'],
            'chart'  => $file['chart']
        ];

        $uploads = [];

        foreach ($files as $key => $fileItem) {
            if (!empty($fileItem['name'])) {
                $ext = strtolower(pathinfo($fileItem['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, $permitted)) {
                    return "File type not permitted.";
                }
                $uniqueName = md5(time()) . $fileItem['name'];
                $uploadPath = "upload/" . $uniqueName;
                move_uploaded_file($fileItem['tmp_name'], $uploadPath);
                $uploads[$key] = $uniqueName;
            } else {
                $uploads[$key] = '';
            }
        }

        if (empty($productname) || empty($subcatid) || empty($description) || empty($price) || empty($uploads['image1']) || empty($uploads['image2'])) {
            return "Field Must Not be Empty";
        }

        $chartColumn = $uploads['chart'] ? ', chart' : '';
        $chartValue  = $uploads['chart'] ? ", '{$uploads['chart']}'" : '';

        $insert = "INSERT INTO wg_product 
            (productname, maincatid, subcatid, description, price, image1, image2, color1, color2, color3, color4 $chartColumn, stock) 
            VALUES 
            ('$productname', '$promaincat', '$subcatid', '$description', '$price', '{$uploads['image1']}', '{$uploads['image2']}', '$color1', '$color2', '$color3', '$color4' $chartValue, '$stock')";

        if (mysqli_query($this->db, $insert)) {
            return "Data Inserted";
        } else {
            return "Data not Inserted";
        }
    }

    // Get All Products
    public function getproduct() {
        $select = "
            SELECT wg_product.*, wg_subcategory.category
            FROM wg_product
            INNER JOIN wg_subcategory ON wg_product.subcatid = wg_subcategory.subcatid
            ORDER BY wg_product.productid DESC";
        return mysqli_query($this->db, $select);
    }

    // Get Random Products
    public function randomproduct() {
        $select = "
            SELECT wg_product.*, wg_subcategory.category
            FROM wg_product
            INNER JOIN wg_subcategory ON wg_product.subcatid = wg_subcategory.subcatid
            ORDER BY RAND() LIMIT 3";
        return mysqli_query($this->db, $select);
    }

    // Get Product for Edit
    public function geteditproduct($proid) {
        $select = "
            SELECT wg_product.*, wg_subcategory.category
            FROM wg_product
            INNER JOIN wg_subcategory ON wg_product.subcatid = wg_subcategory.subcatid
            WHERE productid='$proid'";
        return mysqli_query($this->db, $select);
    }

    // Update Product
    public function productupdate($data, $file) {
        $producteditid = mysqli_real_escape_string($this->db, $data['producteditid']);
        $productname = mysqli_real_escape_string($this->db, $data['productname']);
        $description = mysqli_real_escape_string($this->db, $data['description']);
        $price = mysqli_real_escape_string($this->db, $data['price']);
        $color1 = mysqli_real_escape_string($this->db, $data['color1']);
        $color2 = mysqli_real_escape_string($this->db, $data['color2']);
        $color3 = mysqli_real_escape_string($this->db, $data['color3']);
        $color4 = mysqli_real_escape_string($this->db, $data['color4']);
        $stock = mysqli_real_escape_string($this->db, $data['stock']);

        $permitted = ['jpg', 'png', 'jpeg', 'jfif'];

        $file1 = $file['image1'];
        $file2 = $file['image2'];
        $filechart = $file['chart'];

        $uploads = [];

        foreach (['image1' => $file1, 'image2' => $file2, 'chart' => $filechart] as $key => $fileItem) {
            if (!empty($fileItem['name'])) {
                $ext = strtolower(pathinfo($fileItem['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, $permitted)) {
                    return "Invalid file type for $key.";
                }
                $uniqueName = md5(time()) . $fileItem['name'];
                move_uploaded_file($fileItem['tmp_name'], "upload/" . $uniqueName);
                $uploads[$key] = $uniqueName;
            }
        }

        $update = "UPDATE wg_product SET 
            productname='$productname',
            description='$description',
            price='$price',
            color1='$color1',
            color2='$color2',
            color3='$color3',
            color4='$color4',
            stock='$stock'";

        if (!empty($uploads['image1'])) $update .= ", image1='{$uploads['image1']}'";
        if (!empty($uploads['image2'])) $update .= ", image2='{$uploads['image2']}'";
        if (!empty($uploads['chart']))  $update .= ", chart='{$uploads['chart']}'";

        $update .= " WHERE productid='$producteditid'";

        if (mysqli_query($this->db, $update)) {
            return "Data Updated Successfully";
        } else {
            return "Data not Updated";
        }
    }

    // Delete Product
    public function delproduct($proid) {
        $select = "SELECT * FROM wg_product WHERE productid='$proid'";
        $result = mysqli_query($this->db, $select);
        $data = mysqli_fetch_array($result);

        foreach (['image1', 'image2', 'chart'] as $file) {
            if (!empty($data[$file])) {
                unlink('upload/' . $data[$file]);
            }
        }

        mysqli_query($this->db, "DELETE FROM wg_product WHERE productid='$proid'");
        header('Location: productlist.php');
    }

    // Get Frontend Products
    public function getfrontendproduct() {
        $select = "
            SELECT wg_product.*, wg_subcategory.category
            FROM wg_product
            INNER JOIN wg_subcategory ON wg_product.subcatid = wg_subcategory.subcatid
            ORDER BY wg_product.productid DESC LIMIT 8";
        return mysqli_query($this->db, $select);
    }

    // Get Product Details
    public function getproductdetails($proid) {
        $select = "
            SELECT wg_product.*, wg_subcategory.category
            FROM wg_product
            INNER JOIN wg_subcategory ON wg_product.subcatid = wg_subcategory.subcatid
            WHERE productid='$proid'";
        return mysqli_query($this->db, $select);
    }

    // Get All Products
    public function getallproduct() {
        $select = "SELECT * FROM wg_product";
        return mysqli_query($this->db, $select);
    }

    // Get Products by Category
    public function productbycat($catid) {
        $select = "
            SELECT wg_product.*, wg_subcategory.category
            FROM wg_product
            INNER JOIN wg_subcategory ON wg_product.subcatid = wg_subcategory.subcatid
            WHERE wg_product.subcatid='$catid'";
        return mysqli_query($this->db, $select);
    }

    // View all Main Category Products
    public function viewallmaincat($catid) {
        $select = "
            SELECT wg_product.*, wg_subcategory.category
            FROM wg_product
            INNER JOIN wg_subcategory ON wg_product.subcatid = wg_subcategory.subcatid
            WHERE wg_product.maincatid='$catid'";
        return mysqli_query($this->db, $select);
    }

    // Related Products
    public function relatedproduct($catid) {
        $select = "SELECT * FROM wg_product WHERE subcatid='$catid' LIMIT 4";
        return mysqli_query($this->db, $select);
    }
}