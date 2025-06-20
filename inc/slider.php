<div class="my-slider">

<?php 

$general = new Generalclass;

$getslider = $general->getslider();
$fetchslider = mysqli_fetch_array($getslider);
?>


            <div id="carouselExampleIndicators" class="carousel slide"  data-interval="2000" data-ride="carousel">
              <ol class="carousel-indicators">
                <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
              </ol>
              <div class="carousel-inner">
                <div class="carousel-item active">
                  <img class="d-block w-100" src="admin/upload/<?php echo $fetchslider['slider1']; ?>" alt="First slide">
                  <div class="carousel-caption d-none d-md-block">
                  <h2><?php echo substr($fetchslider['slidertext'],0,30); ?></h2>
                    <p><?php echo substr($fetchslider['description'],50); ?></p>
                  </div>
                </div>
                <div class="carousel-item">
                  <img class="d-block w-100" src="admin/upload/<?php echo $fetchslider['slider2']; ?>" alt="Second slide">
                  <div class="carousel-caption d-none d-md-block">
                  <h2><?php echo substr($fetchslider['slidertext'],0,30); ?></h2>
                    <p><?php echo substr($fetchslider['description'],50); ?></p>
                  </div>
                </div>
                <div class="carousel-item">
                  <img class="d-block w-100" src="admin/upload/<?php echo $fetchslider['slider3']; ?>" alt="Third slide">
                  <div class="carousel-caption d-none d-md-block">
                    <h2><?php echo substr($fetchslider['slidertext'],0,30); ?></h2>
                    <p><?php echo substr($fetchslider['description'],50); ?></p>
                  </div>
                </div>
              </div>
              <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
              </a>
              <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
              </a>
            </div>
          </div>