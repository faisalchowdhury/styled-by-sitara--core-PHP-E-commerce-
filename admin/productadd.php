<?php include 'inc/header.php';?>
<?php include 'inc/sidebar.php';?>

<?php 

$product = new Productclass;

if(isset($_GET['promaincat'])){
    $promaincat = $_GET['promaincat'];
    $getproductsubcategory = $product->getproductsubcategory($promaincat);
}


if(isset($_POST['submit'])){

    $productadd = $product->productadd($_POST,$_FILES);

}

?>



<div class="grid_10">
    <div class="box round first grid">
        <h2>Add New Product</h2>
      <p style='color:orange;text-align:center;padding-top:10px'>
      <?php 
        
        if(isset($productadd)){
            echo $productadd;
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
                        <input type="hidden" name='promaincat' value='<?php echo $promaincat ; ?>'>
                        <input type="text" name='productname' placeholder="Enter Product Name..." class="medium" />
                    </td>
                </tr>
				<tr>
                    <td>
                        <label>Category</label>
                    </td>
                    <td>
                    <select id="select" name="subcatid">
                    <option>Select Category</option>
                    <?php 

                   
                    
                    while($fetchcategory = mysqli_fetch_array($getproductsubcategory)){
                        ?>
                            
                            <option value="<?php echo $fetchcategory['subcatid']; ?>"><?php echo $fetchcategory['category']; ?></option>
                            
                       

                        <?php
                    }
                    ?>
                     </select>
                    </td>
                </tr>
			
				
				 <tr>
                    <td style="vertical-align: top; padding-top: 9px;">
                        <label>Description</label>
                    </td>
                    <td>
                        <textarea class="tinymce" name='description'></textarea>
                    </td>
                </tr>
				<tr>
                    <td>
                        <label>Price</label>
                    </td>
                    <td>
                        <input type="text" name='price' placeholder="Enter Price..." class="medium" />
                    </td>
                </tr>
            
                <tr>
                    <td>
                        <label>Upload Image 1</label>
                    </td>
                    <td>
                        <input type="file" name='image1'  />
                    </td>
                </tr>

                <tr>
                    <td>
                        <label>Upload Image 2</label>
                    </td>
                    <td>
                        <input type="file" name='image2'  />
                    </td>
                </tr>
				
				<tr>
                    <td>
                        <label>Product Color 1</label>
                    </td>
                    <td>
                        <input type="text" name='color1' value="None"  > 
                    </td>
                </tr>
                <tr>
                    <td>
                        <label>Product Color 2</label>
                    </td>
                    <td>
                        <input type="text" name='color2' value="None" > 
                    </td>
                </tr>

                <tr>
                    <td>
                        <label>Product Color 3</label>
                    </td>
                    <td>
                        <input type="text" name='color3' value="None"  > 
                    </td>
                </tr>

                <tr>
                    <td>
                        <label>Product Color 4</label>
                    </td>
                    <td>
                        <input type="text" name='color4' value="None"  > 
                    </td>
                </tr>
                <tr>
                    <td>
                        <label>Chart</label>
                    </td>
                    <td>
                        <input type="file" name='chart' value="None" />
                    </td>
                </tr>
				

                <tr>
                    <td><label for="">Stock</label></td>
                    <td>
                        <input type="radio" name="stock" Value="1" />
                        <label for="">In stock</label>
                        <input type="radio" name="stock" Value="0" />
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


