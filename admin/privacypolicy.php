<?php include 'inc/header.php';?>
<?php include 'inc/sidebar.php';?>

<?php 

$general = new Generalclass;

$getprivacypage = $general->getprivacypage();
$fetchprivacypage = mysqli_fetch_array($getprivacypage);


if(isset($_POST['submit'])){
    $updateprivacy = $general->updateprivacy($_POST);
}

?>



<div class="grid_10">
    <div class="box round first grid">
        <h2>Privacy Policy</h2>
      <p style='color:orange;text-align:center;padding-top:10px'>
      <?php 
        
        if(isset($updateprivacy)){
            echo $updateprivacy;
        }

        ?>
      </p>
        <div class="block">               
         <form action="" method="POST" enctype="multipart/form-data">
            <table class="form">
               
                <tr>
                    <td>
                        <label>Page headline</label>
                    </td>
                    <td>
                        
                        <input type="text" value="<?php echo $fetchprivacypage['headline'] ?>" name='headline' placeholder="Enter page content" class="medium" />
                    </td>
                </tr>
				
			
				
				 <tr>
                    <td style="vertical-align: top; padding-top: 9px;">
                        <label>Description</label>
                    </td>
                    <td>
                        <textarea class="tinymce" name='description'><?php echo $fetchprivacypage['description'] ?></textarea>
                    </td>
                </tr>
                

                <tr>
                    <td></td>
                    <td>
                        <input type="submit" name="submit" Value="Save" />
                    </td>
                </tr>
            </table>
            </form>
        </div>
    </div>
</div>
<!-- Load TinyMCE -->
<script src="js/tiny-mce/jquery.tinymce.js" type="text/javascript"></script>
<script type="text/javascript">
    $(document).ready(function () {
        setupTinyMCE();
        setDatePicker('date-picker');
        $('input[type="checkbox"]').fancybutton();
        $('input[type="radio"]').fancybutton();
    });
</script>
<!-- Load TinyMCE -->
<?php include 'inc/footer.php';?>


