<?php include "inc/header.php";?>



     <!---------------------------- Product List start  ---------------------->
     <div class="main-product section-default container m-auto ">
     <h1 class="heading"></h1>
     
        <div class="row product-row ">
         
            
            <?php 
            
            $product = new Productclass;
            
            if(isset($_GET['catid'])){
                $catid = $_GET['catid'];
                $viewallmaincat = $product->viewallmaincat($catid);
            }
            
            if (isset($viewallmaincat)){
              while($fetchproduct = mysqli_fetch_array($viewallmaincat)){

                ?>

            <div class="col-md-3 zoom my-3">
            <div class="card" style="width: 16rem;">
            <img style="height: 230px;" class="card-img-top" src="admin/upload/<?php echo $fetchproduct['image1']; ?>" alt="Card image cap">
            <div class="card-body">
            <span><?php echo $fetchproduct['category']; ?></span>
            <h5 class="card-title"><?php echo $fetchproduct['productname']; ?></h5>
            <p class="card-text">Price : <?php echo $fetchproduct['price']; ?>tk</p>
            <a href="singleproduct.php?productid=<?php echo $fetchproduct['productid'] ?>" class="btn btn-dark">View Product</a>

            </div>
            </div>
            </div>
            <?php 

            }
            }
            ?>
            
          
        </div>
         
     </div> 
     <!---------------------------- Product List End  ---------------------->
          </div>
   

<?php include "inc/footer.php";?>