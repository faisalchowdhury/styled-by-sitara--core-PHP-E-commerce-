<?php include "inc/header.php" ?>

<?php 

$general = new Generalclass;

$getprivacypage = $general->getprivacypage();
$fetchprivacypage = mysqli_fetch_array($getprivacypage);

?>

<div class='container'>
<h1 class='my-3'><?php echo $fetchprivacypage['headline']; ?></h1>
<div>
<?php echo $fetchprivacypage['description']; ?>
</div>

</div>
<?php include "inc/footer.php" ?> 