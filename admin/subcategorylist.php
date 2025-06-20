<?php include 'inc/header.php';?>
<?php include 'inc/sidebar.php';?>
<div class="grid_10">
    <div class="box round first grid">
        <h2>Sub Category List</h2>
        <div class="block">  
            <table class="data display datatable" id="example">
			<thead>
				<tr>
					<th>No.</th>
					<th>Sub Category Name</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
              <?php

              $product = new Productclass;
          

              if(isset($_GET['delsubcat'])){
                  $subcatid = $_GET['delsubcat'];
                  $delsubcat = $product->delsubcat($subcatid,$_GET['subcatlist']);

              
            }
             
              if(isset($_GET['subcatlist'])){
                $getsubcategory = $product->getsubcategory($_GET['subcatlist']);
                $i = 1;
              
              
              while($fetchcategory = mysqli_fetch_array($getsubcategory)){
                  ?>

           
       
				<tr class="odd gradeX">
					<td><?php echo $i++; ?></td>
					<td><?php echo $fetchcategory['category']; ?>
                </td>
									
				<td>
					<a href="editsubcategory.php?editsubcat=<?php echo $fetchcategory['subcatid']; ?>">Edit</a> ||  
					<a href="?delsubcat=<?php echo $fetchcategory['subcatid']; ?>" onclick="return confirm('Are you sure to Delete!');" >Delete</a> 
				</td>
				</tr>

            <?php 
              }
            }
              ?>	
			</tbody>
		</table>

       </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        setupLeftMenu();
        $('.datatable').dataTable();
		setSidebarHeight();
    });
</script>
<?php include 'inc/footer.php';?>
