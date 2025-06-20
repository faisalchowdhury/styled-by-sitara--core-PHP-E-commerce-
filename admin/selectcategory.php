<?php include 'inc/header.php';?>
<?php include 'inc/sidebar.php';?>

<div class="grid_10">

    <?php 

    $product = new Productclass;

    $selectcategory = $product->selectcategory();
    
    ?>
    <div class="box round first grid">
        <h2>SELECT MAIN CATEGORY</h2>
        <div class="block sloginblock">
        
     
       
         <form method="POST">
         
            <table class="form">
            <?php 

          

            ?>					
                <tr>
                    <td>
                        <label>Select Category</label>
                        
                    </td>
                    <td>
                     

                        <?php 
                        if ($selectcategory){
                            while($fetchcat = mysqli_fetch_array($selectcategory)){

                                ?>

                              
                              <a class='btn btn-success' href="productadd.php?promaincat=<?php echo $fetchcat['catid']; ?>"><?php echo $fetchcat['category'];  ?></a><br><br>
                                <?php 

                            }
                        }

                        ?> 
                            
                      
                    </td>
                </tr>
				 
				 
				
				 <tr>
                    <td>
                    </td>
                    <td>
                        
                    </td>
                </tr>
            </table>
            </form>
        </div>
    </div>
</div>
<?php include 'inc/footer.php';?>