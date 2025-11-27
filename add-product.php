<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="product.php">Products</a></li>
        <li class="active">Add New Product</li>
      </ol>
    </section>
    
    

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-6">
          <!-- general form elements -->
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Add New Product</h3>
            </div>
            <!-- /.box-header -->
            
            
            
            
            
            <!-- form start -->
            <form role="form" action="product_add.php" method="post" enctype="multipart/form-data">
              <div class="box-body">
                
                <div class="form-group">
                  <label for="exampleInputPassword1">Product Name</label>
                  <input type="text" class="form-control" id="product" name="product" placeholder="Enter Product" required>
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Size</label>
                  <input type="text" class="form-control" id="size" name="size" placeholder="Enter Size" required>
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Quantity&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Offer </label><br>
                  <input type="number" class="form-control" id="quantity" name="quantity" placeholder="Enter Quantity" required style="width:236px; float:left; margin-right:35px;">
                  <input type="number" class="form-control" id="offer_quantity" name="offer_quantity" placeholder="Offered Quantity" required style="width:238px;">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Rate</label>
                  <input type="text" class="form-control" id="rate" name="rate" placeholder="Enter Rate" required>
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Image</label>
                  <input type="file" id="image" name="image">
                </div>
				<div class="form-group">
                  <label for="exampleInputPassword1">Feature</label>
                  <textarea type="text" class="form-control" id="feature" name="feature" placeholder="Enter Feature" required></textarea>
                </div>
				<div class="form-group">
                  <label for="exampleInputPassword1">E-brochure</label>
                  <input type="file" id="brochure" name="e_brochure">
                </div>
				
				<div class="form-group">
                  <label for="exampleInputPassword1">Incentive (%)</label>
                  <input type="number" class="form-control" id="insentive" name="insentive" placeholder="Enter Incentive in %" required>
                </div>
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <input type="submit" class="btn btn-primary" name="submit" value="SUBMIT">
              </div>
            </form>
          </div>
          
          

          
              <!-- /input-group -->
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->

        </div>
        <!--/.col (left) -->
        <!-- right column -->
        
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php include('footer.php');?>
