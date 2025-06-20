
<?php
ob_start();
session_start();
session_id();
$filepath = realpath(dirname(__FILE__));
require_once ($filepath."/../classes/Generalclass.php");
require_once ($filepath."/../classes/Customerclass.php");
require_once ($filepath."/../classes/Productclass.php");
require_once ($filepath."/../classes/Cartclass.php");
require_once ($filepath."/../classes/Ordermanageclass.php");

require_once ($filepath."/../classes/Contactclass.php");


require_once ($filepath."/../classes/Userclass.php");
?>

<?php 
$user = new Userclass;
$userid =  session_id();
if(isset($userid)){
    $adduser =  $user->adduser();
}
$General = new Generalclass;

$getgeneral = $General->getgeneral();
$fetchgeneral = mysqli_fetch_array($getgeneral);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <link rel="icon" href="admin/upload/<?php echo $fetchgeneral['flaticon']; ?>" type="images/png" sizes="16x16">
    <title><?php echo $fetchgeneral['title']; ?></title>

    <!--BOOTSTRAP-->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <!--Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <!--Slider product page -->
    <link rel='stylesheet' href='https://sachinchoolur.github.io/lightslider/dist/css/lightslider.css'>
    
    <link rel="stylesheet" href="css/style.css">

 
</head>
<body>
  
<!--main section  <div> -->
<section class="main">
<!--main section  <div> -->


    <!-------------------------Main Top Start ------------------------------>

    <div class="main-top">
        <marquee behavior="" direction=""><?php echo $fetchgeneral['heading']; ?> </marquee>
     <div class="main-top-inner-conntent container-fluid">

        
                
        <div class="row">
            <div class="col-md-4">

                <div class="search" >
                

                <form method="GET" action='search.php'>
                <input   type="search" value="<?php if(isset($_GET['search'])){
                  echo $_GET['search'];
                } ?>" name='search' placeholder="Search" aria-label="Search">
                <button class="btn " type="submit" name='submit'><i class="fas fa-search"></i></button>
                </form>
                    </div>


                
            </div>

            <div class="col-md-4">

                <div class="logo">
                  <img src="admin/upload/<?php echo $fetchgeneral['logo']; ?>" alt="LOGO">
                    
                 </div>
                
            </div>

            <div class="col-md-4">

                
        
                <div class="profile">
                <div class="cart">
                    <button>
                        <span >
                            <i class="fas fa-shopping-cart"></i>   
                         </span>
                             
                    </button>
                </div>

                (<a href="cart.php" title="View my shopping cart" rel="nofollow">
						
            <span class="">
            Tk 
               <?php 
								
								if(isset($_SESSION['sum']) &&  isset($_SESSION['cmrid']) ){
									$shoping =  $_SESSION['sum'];
									$cart = new Cartclass();
									$cartrow = $cart->cartrow();
									
									
									
	
									if(isset($cartrow) && $cartrow == 0){
									echo 0;
									}else{
									echo $shoping;
									
									}
									
								}else{
									echo '0';
								}

							

								?>

								</span>
							</a>)</span>
                
                <?php 
                
                if(isset($_SESSION['cmrid'])){
                ?>
                <a href="logout.php" class="btn btn-dark"><span><i class="fas fa-user-circle"></i></span> Logout</a>
                  <?php
                }else{
                  ?>
                  <a href="login.php" class="btn btn-dark m-2"><span><i class="fas fa-user-circle"></i></span> login</a>

                  <?php

                }

                ?>
        
                </div>

            </div>
        </div>

       

       
        
       

     </div>
    </div>

    <!-------------------------Main Top End ------------------------------>




    <!--------------------------------Header Section Start------------------------------------>
  
    <div class="topnav" id="myTopnav">
      
     
    <nav class="navbar navbar-expand-lg navbar-light ">
  
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNavDropdown">
    <ul class="navbar-nav">
      <li class="nav-item active">
        <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
      </li>
      
     

      <?php
      
      $product = new Productclass;

      $getproductcategory = $product->getproductcategory();

      while ($fetchmaincat = mysqli_fetch_array($getproductcategory)) {
       ?>


    

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <?php echo $fetchmaincat['category']; ?>
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">

        <?php 
        
        $getsubcategory = $product->getsubcategory($fetchmaincat['catid']);

        while ($fetchsubcat = mysqli_fetch_array($getsubcategory)) {
          ?>
           
            <a class="dropdown-item" href="productbycategory.php?catid=<?php echo $fetchsubcat['subcatid']; ?>"><?php echo $fetchsubcat['category']; ?></a>

           

          
         <?php
        }
        
        ?>
          <a class="dropdown-item" href="viewallmaincat.php?catid=<?php echo $fetchmaincat['catid'] ?>">View All</a>
          
        </div>
      </li>

      <?php
      }
     
      
      ?>


    </ul>
  </div>
</nav>
    </div>
     



    