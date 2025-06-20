<?php include "inc/header.php"; ?>

<?php 

$general = new Generalclass;
if(isset($_GET['search'])){
  $search = $_GET['search'];
  $searchproduct = $general->searchproduct($search);

}

?>



<!---------------------------- Product List start  ---------------------->
<div class=" container m-auto">
     <h1 class="my-3">Search Result</h1>
        <hr>
        <div class="row product-row">
         
            
            <?php 
          
            if (mysqli_num_rows($searchproduct) > 0){
              while($fetchproduct = mysqli_fetch_array($searchproduct)){

                ?>

            <div class="col-md-3 zoom my-3">
            <div class="card" style="width: 16rem;">
            <img style="height: 230px;" class="card-img-top" src="admin/upload/<?php echo $fetchproduct['image1']; ?>" alt="Card image cap">
            <div class="card-body">
            
            <h5 class="card-title"><?php echo $fetchproduct['productname']; ?></h5>
            <p class="card-text">Price : <?php echo $fetchproduct['price']; ?>tk</p>
            <a href="singleproduct.php?productid=<?php echo $fetchproduct['productid'] ?>" class="btn btn-dark">View Product</a>

            </div>
            </div>
            </div>

            <?php 

            }
            }else {
                echo "<h2 style='text-align: center;
                display: block;
                width: 100%;color: #717171;'>No Result Found for '$search'<h2>";
            }
            ?>
            
          
        </div>
         
     </div> 
     <!---------------------------- Product List End  ---------------------->


     








  <?php include "inc/footer.php"; ?>