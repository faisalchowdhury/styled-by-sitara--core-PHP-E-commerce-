<?php include "inc/header.php" ?> 

  <!--Login Section Start-->

<?php 
if(isset($_POST['login'])){
    $customer = new Customerclass;
    $logincheck = $customer->logincheck($_POST);
  
  }

?>
     
 
<div class="card user-reg">
    <article class="card-body mx-auto" style="width: 400px;">
        <h4 class="card-title mt-3 text-center">Sign in your Account</h4>
         <h6 class='text-center'>

         <?php 
         
         if(isset($logincheck)){
             echo $logincheck;
         }
         ?>
         </h6>
    
        <form method="POST">
       
        <div class="form-group input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> <i class="fa fa-envelope"></i> </span>
             </div>
            <input name="email" class="form-control" placeholder="Email address" type="email">
        </div> <!-- form-group// -->
       
        <div class="form-group input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> <i class="fa fa-lock"></i> </span>
            </div>
            <input name="password" class="form-control" placeholder="Password" type="password">
        </div> <!-- form-group// -->
                                           
        <div class="form-group">
            <button name='login' type="submit" class="btn btn-primary btn-block"> Log In  </button>
        </div> <!-- form-group// -->      
        <p class="text-center">don't have an account? <a href="register.php">Register</a> </p>                                                                 
    </form>
    </article>
    </div> <!-- card.// -->





  <!--Login Section End -->



  












<?php include "inc/footer.php" ?> 