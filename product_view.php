<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="product.php">Products</a></li>
        <li class="active">View all Product's</li>
        <li class="active">Product's Detail</li>
      </ol>
    </section>

    <br><br>

    <!-- Main content -->
    <section class="invoice">
      <!-- title row -->
      <div class="row">
        <div class="col-xs-12">
          <h2 class="page-header">
            <i class="fa fa-globe"></i> Product's Detail
            
          </h2>
        </div>
        <!-- /.col -->
      </div>
      <!-- info row -->
     
     <?php
        $product_id=$_GET['product_view'];
		$sql="select * from product where id='$product_id'";
		$query=mysql_query($sql);
		$row=mysql_fetch_array($query);
		
	 ?>
     
     
     

      <div class="row">
        <!-- accepted payments column -->
        
        <!-- /.col -->
        <div class="col-xs-12 col-sm-12 col-md-6">
          

          <div class="table-responsive">
            <table class="table table-bordered">
              <tr>
                <th style="width:50%">Product Name</th>
                <td><?php echo $row['name'];?></td>
              </tr>
			   <tr>
			   
                <th style="width:50%">Product Image</th>
                <td><img src="<?php echo $row['image'];?>" style="height:150px; width:150px;"></td>
              </tr>
              <tr>
                <th>Size</th>
                <td><?php echo $row['size'];?></td>
              </tr>
              <tr>
                <th>Quantity</th>
                <td><?php echo $row['quantity'];?></td>
              </tr>
              <tr>
                <th>Offered Quantity</th>
                <td><?php echo $row['offer'];?></td>
              </tr>
              <tr>
                <th>Rate</th>
                <td><?php echo $row['rate'];?></td>
              </tr>
			  <tr>
                <th>E-Brochure</th>
                <td> <a class="btn btn-danger" href="<?php echo $row['e_brochure'];?>" target="_blank"><i class="fa fa-download"> </i> Download</a></td>
              </tr>
			   <tr>
                <th>Features</th>
                <td> <?php echo $row['feature'];?></td>
              </tr>
            </table>
          </div>
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->

      <!-- this row will not appear when printing -->
      
    </section>
    <!-- /.content -->
	
	
    <!-- /.content -->
    <div class="clearfix"></div>
  </div>

<?php include('footer.php'); ?>
