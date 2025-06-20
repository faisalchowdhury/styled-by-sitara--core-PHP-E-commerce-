
    <!---------------------Footer area start---------------------->
   
    <footer class="footer-area">
   
     <div class="footer-main container">
       <div class="row">
         <div class="col-md-4">
           <div class="about-us">
           <h4 class="text-center"> About Us </h4>
           <?php 
           
          $general = new Generalclass;

          $getfooter = $general->getfooter();
          $fetchfooter = mysqli_fetch_array($getfooter);

           ?>
           <p><?php echo substr($fetchfooter['aboutus'],0,300); ?></p>

         </div>
         </div>
   
         <div class="col-md-4">
   
           <div class="social">
             <h4> Our Social Media </h4>

             <?php 
             
             $getsocial = $general->getsocial();
             $fetchsocial = mysqli_fetch_array($getsocial);


             ?>
   
             <a href='<?php echo $fetchsocial['facebook']; ?>' target='_blank' class="facebook">
               <i class="fab fa-facebook"></i>
             </a>
   
               <a href='<?php echo $fetchsocial['youtube']; ?>' target='_blank' class="youtube">
                 <i class="fab fa-youtube"></i>
              </a>
   
               <a href='<?php echo $fetchsocial['instagram']; ?>' target='_blank' class="instagram">
                 <i class="fab fa-instagram-square"></i>
              </a>
             
           </div>

           <div class="contact text-center">
             <h4> Contact </h4>
             
             
   
             <p><?php echo substr($fetchfooter['contactus'],0,150); ?> <a href="contact.php">Contact Us</a></p>
             
           </div>
   
   
         </div>
   
         <div class="col-md-4">
           <div class="subscribe">
             <h4> Subscribe Us </h4>

             <?php 
                  
                

                  if(isset($_POST['submit'])){
                    $subscribe = $general->subscribe($_POST);
                  }
                  if(isset($subscribe)){
                      echo $subscribe;
                  }
                  ?>
             <form method='POST' class="subscribe mb-5 my-lg-0">
                <input required name="email" class="form-control mr-sm-2" type="email" placeholder="Your Email" aria-label="Search" required>
                <button name="submit" class="btn btn-danger btn-md btn-block " type="submit">Subscribe</button>
                </form>
            </div>
         </div>
   
   
       </div>
   
   <hr>
   <div class="links">
   <?php 
                
                if(isset($_SESSION['cmrid'])){
                  ?>
                 <a class="" href="order.php">My Order</a>
                  <?php
                }

                ?>
                <?php 
                if(isset($_SESSION['cmrid'])){
                  ?>
               
                <a class="" href="cart.php?cmrid=<?php echo $_SESSION['cmrid']; ?>">Cart</a>
               
                  <?php
                }
                ?>
     <a href="contact.php">Contact Us</a>
     <a href="">All Products</a>
     <a href="privacypolicy.php">Privacy Policy</a>
   </div>
     </div>
    
    </footer>

   
    <div class="copyright">
      <p>Copyright <a href="https://www.facebook.com/Website-Generator-100652395169211/">[Website Generator]</a> - Theme by Faisal Chowdhury</p>
    </div>
   
    <!---------------------Footer area End---------------------->
       </section>
       <!--main section </div> -->    
   </section>
   <!--main section </div> -->
   
   <!---SCRIPT--->
   <script>
     function myFunction() {
       var x = document.getElementById("myTopnav");
       if (x.className === "topnav") {
         x.className += " responsive";
       } else {
         x.className = "topnav";
       }
     }
     </script>
   <!--BOOTSTRAP-->
   <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
   
   <!--Font Awesome-->
   <script src="https://kit.fontawesome.com/791b7f753b.js" crossorigin="anonymous"></script>

   <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.6.0/slick.js"></script>

   <script src='https://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js'></script>
<script src='https://sachinchoolur.github.io/lightslider/dist/js/lightslider.js'></script>
<script>
    $('#lightSlider').lightSlider({
        gallery: true,
        item: 1,
        loop: true,
        slideMargin: 0,
        thumbItem: 9
    });
</script>

   <!--main js-->
   <script src="js/main.js"></script>

   </body>
   </html>
   
   
   
   
   