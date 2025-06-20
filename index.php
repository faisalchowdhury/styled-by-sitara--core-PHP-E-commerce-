<?php include "inc/header.php" ?>

    <!--------------------- Slider ------------------------>
<?php include "inc/slider.php" ?>
    <!--------------------- Slider ------------------------>
       


     </header>
    <!------------------- Header Section End-------------------->

    <?php 
    
    $product = new Productclass;

    $randomproduct = $product->randomproduct();
    ?>


    <!--Top Category Start  /randomly pick-->

    <div class="container special-category mb-5">

        <h4 class="py-3">Randomly Picked</h4>
        <div class="row">

        <?php 
        if($randomproduct){
          while ($fetchrandproduct = mysqli_fetch_array($randomproduct)) {
            ?>
           <div class="col-md-4 sc-content">
              <a href="singleproduct.php?productid=<?php echo $fetchrandproduct['productid'] ?>">
                <div class="card bg-dark text-white">
                    <img class="card-img" src="admin/upload/<?php echo $fetchrandproduct['image1'] ?> " alt="Card image">
                   <div class="overlay">
                    <div class="card-img-overlay text">
                        <h5 class="card-title " ><?php echo $fetchrandproduct['productname'] ?></h5>
                        <p class="card-text"><?php echo substr($fetchrandproduct['description'],0,60); ?>...</p>
                        <h5 class="card-title " >Price : <?php echo $fetchrandproduct['price'] ?>Tk</h5>

                      </div>
                   </div>
                  </div>
              </a>
            </div>

          <?php 
          }
        }
        ?>
            
            

            

              

        </div>
    </div>
    <!--Top category End-->

    <!--Recent Product start-->

   <div class="container recent-product mb-5">
    <h4 class="py-3">Recent Product</h4>

    <div class="row">


    <?php 
    
    $getfrontendproduct = $product->getfrontendproduct();

    if($getfrontendproduct){
      while($fetchrecentproduct = mysqli_fetch_array($getfrontendproduct)){
      ?>
 

      <div class="col-md-3 zoom">
      <div class="card" style="width: 16rem;">
      <img class="card-img-top" src="admin/upload/<?php echo $fetchrecentproduct['image1']; ?>" alt="Card image cap">
      <div class="card-body">
      <span><?php echo $fetchrecentproduct['category']; ?></span>
      <h5 class="card-title"><?php echo $fetchrecentproduct['productname']; ?></h5>
      <p class="card-text">Price : <?php echo $fetchrecentproduct['price']; ?>tk</p>
      <a href="singleproduct.php?productid=<?php echo $fetchrecentproduct['productid'] ?>" class="btn btn-dark">View Product</a>
      
      </div>
      </div>
      </div>

      <?php
      }
    }

    ?>


       


        


    </div>
   </div>   

<!--recent Product End-->

<!--service Secction start-->
<div class="grid_item sercice-section ">

<?php 

$general = new Generalclass;

$getservice1 =  $general->getservice1();
$fetchservice1 = mysqli_fetch_array($getservice1);

$getservice2 =  $general->getservice2();
$fetchservice2 = mysqli_fetch_array($getservice2);


$getservice3 =  $general->getservice3();
$fetchservice3 = mysqli_fetch_array($getservice3);


?>
    <div class='blue'>
        <div>
        <i class="far fa-money-bill-alt custom-size"></i>
        <h2><?php echo $fetchservice1['serviceheading']; ?></h2>
        <p><?php echo $fetchservice1['servicetext']; ?></p>
        </div>
    </div>
    <div class='green'>
    <div>
        <i class="fas fa-shipping-fast custom-size"></i>
        <h2><?php echo $fetchservice2['serviceheading']; ?></h2>
        <p><?php echo $fetchservice2['servicetext']; ?></p>
        </div>
    </div>
    <div class='yellow'>
    <div>
    
        <i class="fas fa-gift custom-size"></i>
        <h2><?php echo $fetchservice3['serviceheading']; ?></h2>
        <p><?php echo $fetchservice3['servicetext']; ?></p>
        </div>
    </div>
    </div>

</div>
<!--Service Section End-->



<!--Google map Start-->

<div class="google-map ">
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.9340357188685!2d90.37726881402304!3d23.749731594720828!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8b21e6bb951%3A0x77834eb684c8f8bb!2sSouth%20Yakub%20Centre!5e0!3m2!1sen!2sbd!4v1628936944464!5m2!1sen!2sbd" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>

</div>

<!--Google map end-->



<?php include "inc/footer.php" ?>







    