<?php include "inc/header.php"; ?>

    <!--single product start -->

    <?php 
		 $product = new Productclass;
        
		 if(isset($_GET['productid'])){
			$proid = $_GET['productid'];
			$getproductdetails = $product->getproductdetails($proid);
            $fetchproduct = mysqli_fetch_array($getproductdetails);
		 }

        if(isset($_POST['submit'])){

          $cart = new Cartclass;

		  $addtocart = $cart->addtocart($_POST,$proid);

    
		}
		
		?>

<form action="" method="POST">

<div class="container mt-2 mb-3  single-product">
    <div class="row no-gutters">
        <div class="col-md-5 pr-2">
            <div class="card">
                <div class="demo">
                    <ul id="lightSlider">
                        <li data-thumb="admin/upload/<?php echo $fetchproduct['image1'] ?>"> <img src="admin/upload/<?php echo $fetchproduct['image1'] ?>" /> </li>
                        <li data-thumb="admin/upload/<?php echo $fetchproduct['image2'] ?>"> <img src="admin/upload/<?php echo $fetchproduct['image2'] ?>" /> </li>
                      
                      
                </div>
            </div>
           
        </div>
        <div class="col-md-7">
            <div class="card">
                
                <div class="about"> <span class="font-weight-bold"><h2><?php echo $fetchproduct['productname'] ?> </h2></span>
                    <h4 class="font-weight-bold">Tk <?php echo $fetchproduct['price']; ?> </h4>
                </div>
                <div class="chart">
                    <span><b>Category - </b> <?php echo $fetchproduct['category'] ?></span>

                    </div>
                <div class="buttons"> 
                <div class="action">
            <?php 
			if(isset($_SESSION['cmrid'])){
				$cmrid = $_SESSION['cmrid'];
			}

			?>

				<button type='submit' value='submit' class='btn btn-outline-warning btn-long cart' name='submit'  <?php if(!isset($_SESSION['cmrid'])){ ?>
				onclick="alert('Login your account to buy any product');" 
				<?php } ?> class="add-to-cart btn btn-default" type="button">Add to Cart</button>

                 </div>
                <hr>



                
                <div class="product-description">
                  
                  <div class='color'>
                 
                  <h5>Color</h5>   
                    
                <input checked name="color" type="radio"> <?php echo $fetchproduct['color1'] ?>

                 <br>
                <input name="color" type="radio"> <?php echo $fetchproduct['color2'] ?>
                 <br>
                <input name="color" type="radio"> <?php echo $fetchproduct['color3'] ?>

                 <br>
                <input name="color" type="radio"> <?php echo $fetchproduct['color4'] ?>
                  
                  </div>
                  </div>
                    
                    

                    <div class="quantity py-4">
                      <h5>Quantity</h5>
                      <input type="number" name='quantity' class="" placeholder="Quantity" value="1">

                    </div>
                    

                    
                    <div class="mt-2"> <span class="font-weight-bold">Description</span>
                        <p><?php echo $fetchproduct['description'] ?></p>
                   
                    </div>
                    <div class="my-3"> Chart  </div>
                    <div class="chart">
                    <img src="admin/upload/<?php echo $fetchproduct['chart'] ?>" alt="">

                    </div>
                    
                </div>
            </div>
            
        </div>
    </div>
</div>

</form>

<div class="similar-product container">
<div class="card mt-2"> <span class='text-center'>Similar items:</span>
                <div class="similar-products mt-2 d-flex flex-row m-auto">
                   
                    
                    
                   
                <?php 
		 
		 $product = new Productclass;
		 
		
			 $catid = $fetchproduct['subcatid'];
			 $relatedproduct = $product->relatedproduct($catid);
		 
		 
		 if (isset($relatedproduct)){
		   while($fetchreletedproduct = mysqli_fetch_array($relatedproduct)){

			 ?>
             
                    <div class="card border p-1" style="width: 15rem;margin-right: 3px;"> <img style="height: 230px;" src="admin/upload/<?php echo $fetchreletedproduct['image1']; ?>" class="card-img-top" alt="...">
                        <a href="singleproduct.php?productid=<?php echo $fetchreletedproduct['productid']; ?>">
                        <div class="card-body">
                            <h5><?php echo $fetchreletedproduct['productname']; ?></h5>
                            <h6 class="card-title">Tk <?php echo $fetchreletedproduct['price']; ?></h6>
                        </div>
                        </a>
                    </div>
                  
                    <?php 

}
}
?>
 
                </div>
            </div>
</div>

</div>

    <!--single product end-->


    
<?php include "inc/footer.php" ?>