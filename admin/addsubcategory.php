<?php include 'inc/header.php';?>
<?php include 'inc/sidebar.php';?>

<div class="grid_10">

    <?php 

     
     if(isset($_GET['maincatid'])){

        $maincatid = $_GET['maincatid'];

        if (isset($_POST['save'])){
        $product = new Productclass;
          
        $subcategoryadd = $product->subcategoryadd($_POST);
        }

     }
    
    ?>
    <div class="box round first grid">
        <h2>Add Sub Category</h2>
        <div class="block sloginblock">
        
     
       
         <form method="POST">
         
            <table class="form">
            <?php 

            if(isset($subcategoryadd)){
            echo $subcategoryadd;
            }

            ?>					
                <tr>
                    <td>
                        <label>Category Name</label>
                        <input type="hidden" name='catid' value="<?php echo $maincatid; ?>">
                    </td>
                    <td>
                        <input type="text" value="" placeholder=""  name="category" class="medium" required />
                    </td>
                </tr>
				 
				 
				
				 <tr>
                    <td>
                    </td>
                    <td>
                        <input type="submit" name="save" Value="Save" />
                    </td>
                </tr>
            </table>
            </form>
        </div>
    </div>
</div>
<?php include 'inc/footer.php';?>