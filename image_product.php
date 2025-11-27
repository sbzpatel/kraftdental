<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="product.php">Product</a></li>
        <li class="active">Add Product's Images</li>
        <!--li class="active">Edit Product's Detail</li-->
      </ol>
    </section>
    
    

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-9">
          <!-- general form elements -->
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Add Product's Images</h3>
            </div>
            <!-- /.box-header -->
            
            
            <?php $product_id=$_GET['product_image']; ?>
            
            
            <!-- form start -->
            <form role="form" action="product.php" method="post" enctype="multipart/form-data">
              <div class="box-body">
                
                <div class="form-group">
                  <label for="exampleInputPassword1">Select Image File</label>
                  <input type="file" id="file" name="file" required>
                  <input type="hidden" name="product_id" id="product_id" value="<?php echo $product_id; ?>" >
                  
                  
                </div>
                
                <div class="form-group">
                  <label for="exampleInputPassword1">Select Default Image</label>
                  <input type="radio" name="default" value="Yes">Yes
                  <input type="radio" name="default" value="No">No
                </div>
                
                <div class="form-group">
                   <label for="exampleInputPassword1">Enter Order</label>
                   <input type="number" name="order" id="product_id">
                </div>
                                <!--div class="form-group">
                  <label for="exampleInputPassword1">Size</label>
                  <input type="text" class="form-control" id="size" name="size" placeholder="Enter Size" required>
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Scheme</label><br>
                  <input type="number" class="form-control" id="quantity" name="quantity" placeholder="Enter Quantity" required style="width:236px; float:left; margin-right:35px;">
                  <input type="number" class="form-control" id="offer_quantity" name="offer_quantity" placeholder="Offered Quantity" required style="width:238px;">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Rate</label>
                  <input type="text" class="form-control" id="rate" name="rate" placeholder="Enter Rate" required>
                </div-->
                
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <input type="submit" name="add" value="ADD">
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
