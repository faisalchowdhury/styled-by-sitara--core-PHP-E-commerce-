<?php include 'inc/header.php';?>
<?php include 'inc/sidebar.php';?>

<div class="grid_10">
    <div class="box round first grid">
        <h2>Update Sub Category</h2>
        <div class="block sloginblock">
        
        <?php 
        
        $product = new Productclass;

        if($_GET['editsubcat']){
            $subcatid = $_GET['editsubcat'];
            $getsubforedit = $product->getsubforedit($subcatid);
            $fetcheditcat = mysqli_fetch_array($getsubforedit);
        }


        if (isset($_POST['update'])){
            
            $updatesubcategory = $product->updatesubcategory($_POST);
            
        }
        ?>
       
         <form method="POST">
         
            <table class="form">
            <?php 

            if(isset($updatesubcategory)){
            echo $updatesubcategory;
            }

            ?>					
                <tr>
                    <td>
                        <label>Category Name</label>
                    </td>
                    <td>
                    <input type="hidden" name='subcatid' value='<?php echo $fetcheditcat['subcatid']; ?>'>
                        <input type="text" value="<?php echo $fetcheditcat['category']; ?>" placeholder=""  name="category" class="medium" required />
                    </td>
                </tr>
				 
				 
				
				 <tr>
                    <td>
                    </td>
                    <td>
                        <input type="submit" name="update" Value="Update" />
                    </td>
                </tr>
            </table>
            </form>
        </div>
    </div>
</div>
<?php include 'inc/footer.php';?>