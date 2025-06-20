<?php include 'inc/header.php';?>
<?php include 'inc/sidebar.php';?>

<?php 

$product = new Productclass;



if(isset($_GET['proeditid'])){

    $geteditproduct = $product->geteditproduct($_GET['proeditid']);
    $fetchproduct = mysqli_fetch_array($geteditproduct);
}


if(isset($_POST['submit'])){

    $productupdate = $product->productupdate($_POST,$_FILES);

}

?>



<div class="grid_10">
    <div class="box round first grid">
        <h2>Product Update</h2>
      <p style='color:orange;text-align:center;padding-top:10px'>
      <?php 
        
        if(isset($productupdate)){
            echo $productupdate;
        }

        ?>
      </p>
        <div class="block">               
         <form action="" method="POST" enctype="multipart/form-data">
            <table class="form">

               
                <tr>
                    <td>
                        <label>Name</label>
                    </td>
                    <td>
                        <input type="hidden" name='producteditid' value='<?php echo $_GET['proeditid'] ; ?>'>
                        <input type="text" name='productname' placeholder="Enter Product Name..." class="medium" value="<?php echo $fetchproduct['productname'] ?>"/>
                    </td>
                </tr>
				
				
				 <tr>
                    <td style="vertical-align: top; padding-top: 9px;">
                        <label>Description</label>
                    </td>
                    <td>
                        <textarea class="tinymce" name='description'><?php echo $fetchproduct['description'] ?></textarea>
                    </td>
                </tr>
				<tr>
                    <td>
                        <label>Price</label>
                    </td>
                    <td>
                        <input type="text" name='price' placeholder="Enter Price..." class="medium" value="<?php echo $fetchproduct['price'] ?>" />
                    </td>
                </tr>
            
                <tr>
                    <td>
                        <label>Upload Image 1</label>
                    </td>
                    <td>
                        <input type="file" name='image1'  />
                        <img style="width: 100px;" src="upload/<?php echo $fetchproduct['image1'] ?>" alt="">
                    </td>
                </tr>

                <tr>
                    <td>
                        <label>Upload Image 2</label>
                    </td>
                    <td>
                        <input type="file" name='image2'  />
                        <img style="width: 100px;" src="upload/<?php echo $fetchproduct['image2'] ?>" alt="">
                    </td>
                </tr>
				
				<tr>
                    <td>
                        <label>Product Color 1</label>
                    </td>
                    <td>
                        <input type="text" name='color1' value="<?php echo $fetchproduct['color1'] ?>"  > 
                    </td>
                </tr>
                <tr>
                    <td>
                        <label>Product Color 2</label>
                    </td>
                    <td>
                        <input type="text" name='color2' value="<?php echo $fetchproduct['color2'] ?>"   > 
                    </td>
                </tr>

                <tr>
                    <td>
                        <label>Product Color 3</label>
                    </td>
                    <td>
                        <input type="text" name='color3'  value="<?php echo $fetchproduct['color3'] ?>" > 
                    </td>
                </tr>

                <tr>
                    <td>
                        <label>Product Color 4</label>
                    </td>
                    <td>
                        <input type="text" name='color4' value="<?php echo $fetchproduct['color4'] ?>"  > 
                    </td>
                </tr>

				

                <tr>
                    <td><label for="">Stock</label></td>
                    <td>
                        <input <?php if($fetchproduct['stock'] == '1'){echo 'checked';} ?> type="radio" name="stock" Value="1" />
                        <label for="">In stock</label>
                        <input <?php if($fetchproduct['stock'] == '0'){echo 'checked';} ?> type="radio" name="stock" Value="0" />
                        <label for="">Out Of stock</label>
                    </td>
                </tr>

                <tr>
                    <td></td>
                    <td>
                        <input type="submit" name="submit" Value="Save" />
                    </td>
                </tr>
            </table>
            </form>
        </div>
    </div>
</div>
<!-- Load TinyMCE -->
<script src="js/tiny-mce/jquery.tinymce.js" type="text/javascript"></script>
<script type="text/javascript">
    $(document).ready(function () {
        setupTinyMCE();
        setDatePicker('date-picker');
        $('input[type="checkbox"]').fancybutton();
        $('input[type="radio"]').fancybutton();
    });
</script>
<!-- Load TinyMCE -->
<?php include 'inc/footer.php';?>


