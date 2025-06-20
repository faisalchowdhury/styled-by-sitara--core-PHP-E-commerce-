<?php include 'inc/header.php';?>
<?php include 'inc/sidebar.php';?>
        <div class="grid_10">
            <div class="box round first grid">
                <h2>Service Area</h2>
               <div class="block copyblock"> 
                
                     
<?php 

$general = new Generalclass;

$getservice1 =  $general->getservice1();
$fetchservice1 = mysqli_fetch_array($getservice1);

$getservice2 =  $general->getservice2();
$fetchservice2 = mysqli_fetch_array($getservice2);


$getservice3 =  $general->getservice3();
$fetchservice3 = mysqli_fetch_array($getservice3);


if (isset($_POST['submit'])){

  $updateservice1 = $general->updateservice1($_POST);
  $updateservice2 = $general->updateservice2($_POST);
  $updateservice3 = $general->updateservice3($_POST);
  
}


?>

                   <form method="POST">
                    <table class="form">					
                        <tr>
                           <td> Service one</td>
                            <td>
                               
                                <input type="text" placeholder="Service One Heading" class="medium" name='service1heading' value="<?php echo $fetchservice1['serviceheading']; ?>" />
                                <input type="text" name="service1text"  value="<?php echo $fetchservice1['servicetext']; ?>" placeholder="Service One Text" class="medium" />
                            </td>
                        </tr>
                     
                     
                        <tr>
                           <td> service Two</td>
                            <td>
                               
                                <input type="text" name='service2heading' value="<?php echo $fetchservice2['serviceheading']; ?>" placeholder="Service Two Heading" class="medium" />
                                <input type="text" name='service2text'  value="<?php echo $fetchservice2['servicetext']; ?>" placeholder="Service Two Text" class="medium" />
                            </td>
                        </tr>
                    
                      
                        <tr>
                           <td> Service Three</td>
                            <td>
                                <input type="text" name='service3heading'  value="<?php echo $fetchservice3['serviceheading']; ?>" placeholder="Service Three Heading" class="medium" />
                                <input type="text" name='service3text' value="<?php echo $fetchservice3['servicetext']; ?>" placeholder="Service Three Text" class="medium" />
                            </td>
                        </tr>
						<tr> 
                            <td>
                                <input type="submit" name="submit" Value="Save" />
                            </td>
                        </tr>
                    </table>
                    </form>
                </div>
            </div>
        </div>
<?php include 'inc/footer.php';?>