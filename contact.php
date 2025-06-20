<?php include 'inc/header.php'; ?>

<!--contact from start-->

<div class="contact-form">
    <div class="contact-inner">
       
        <form method="post">
           
           <div class="row">
           
                <div class="col-md-6 form-content"  style="margin: auto;">
                  
      
                  <h3>Drop Us a Message</h3>
                <?php

                $contact = new Contactclass;

                if(isset($_POST['submit'])){

                $insertmsg = $contact->insertmsg($_POST);

                }
                 

                if(isset($insertmsg)){
                    echo $insertmsg;
                }
                
                ?>

                    <div class="form-group">
                        <input type="text" name="name" class="form-control" placeholder="Your Name *" value="" />
                    </div>
                    <div class="form-group">
                        <input type="text" name="email" class="form-control" placeholder="Your Email *" value="" />
                    </div>
                    <div class="form-group">
                        <input type="text" name="mobile" class="form-control" placeholder="Your Phone Number *" value="" />
                    </div>
                    <div class="form-group">
                      <textarea name="message" class="form-control" placeholder="Your Message *" style="width: 100%; height: 150px;"></textarea>
                  </div>
                    <div class="form-group">
                        <input type="submit" name="submit" class="btnContact" value="Send Message" />
                    </div>
                </div>
                <div class="col-md-7">
                    
                </div>
            </div>
        </form>
</div>

</div>


<!--Contact From end -->


<?php include 'inc/footer.php'; ?>