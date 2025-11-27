<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="product.php">Product</a></li>
        <li class="active">View all Product's</li>
        <li class="active">Edit Product's Detail</li>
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
              <h3 class="box-title">Edit Product's Detail</h3>
            </div>
            <!-- /.box-header -->
            <?php
			$product_id=$_GET['product_edit'];
            $sql="select * from product where id=$product_id";
			$query=mysql_query($sql);
			$row=mysql_fetch_array($query);
		
			$name=$row['name'];
			$size=$row['size'];
	        $quantity=$row['quantity'];
	        $offer=$row['offer'];
	        $rate=$row['rate'];
		    $image=$row['image'];
			$e_brochure=$row['e_brochure'];
            $feature=$row['feature'];
			$insentive=$row['insentive'];
	        
			?>
            
            
            
            
            <!-- form start -->
            <form role="form" action="product_edit.php" method="post" enctype="multipart/form-data">
              <div class="box-body">
                
                <div class="form-group">
                  <label for="exampleInputPassword1">Product Name</label>
                  <input type="text" class="form-control" id="product" name="product" placeholder="Enter Product" required value="<?php echo $name;?>">
                  <input type="hidden" class="form-control" id="name" name="product_id" placeholder="Enter Name" value="<?php echo $product_id;?>" required="required">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Size</label>
                  <input type="text" class="form-control" id="size" name="size" placeholder="Enter Size" required value="<?php echo $size; ?>">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Quantity&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Offer </label><br>
                  <input type="number" class="form-control" id="quantity" name="quantity" placeholder="Enter Quantity" required style="width:236px; float:left; margin-right:35px;" value="<?php echo $quantity; ?>">
                  <input type="number" class="form-control" id="offer_quantity" name="offer_quantity" placeholder="Offered Quantity" required style="width:238px;" value="<?php echo $offer; ?>">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Rate</label>
                  <input type="number" class="form-control" id="rate" name="rate" placeholder="Enter Rate" required value="<?php echo $rate; ?>">
                </div>
               
				<div class="form-group">
					<input type="hidden" name="modify"  value="0" id="modify" />
					<img src="<?php echo $image; ?>" width="80" height="80" />
					<span  id="hide_img" style="display:none;">	
						<label for="exampleInputFile2" class="control-label">Image</label>
						<div class="">
						<input type="file" id="exampleInputFile2" name="image"> 
						<a onclick="close_img()" class="finish btn btn-info btn-extend" > Cancel</a>	
						</div>
					</span>
					
					<span  id="show_img">										
					<label class="">Image </label>
					<div class="">										
						<input  class="form-control" name="image" type="text" value="<?php echo $image; ?>" />
						<a onclick="open_img()" class="finish btn btn-info btn-extend" > Edit</a>
					</div>
					</span>
				</div>
				
				<div class="form-group">
                  <label for="exampleInputPassword1">Feature</label>
                  <textarea type="text" class="form-control" id="feature" name="feature" placeholder="Enter Feature" required ><?php echo $feature;?></textarea>
                </div>
				<div class="form-group">	
                  <label for="exampleInputPassword1">E-brochure</label>
                  <input type="file" id="e_brochure" name="e_brochure"><br><?php echo $e_brochure;?>
                </div>
				
				<div class="form-group">
                  <label for="exampleInputPassword1">Insentive(%)</label>
                  <input type="number" class="form-control" id="insentive" name="insentive" placeholder="Enter Insentive in Percentage" value="<?php echo $insentive; ?>">
                </div>
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <input type="submit" class="btn btn-primary" name="submit" value="SUBMIT">
              </div>
            </form>
          </div>
          <!-- /.box -->

          <!-- Form Element sizes -->
          
          <!-- /.box -->

          

          <!-- Input addon -->
          
              <!-- /input-group -->
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->

        </div>
        <!--/.col (left) -->
        <!-- right column -->
        <div class="col-md-6">
          <!-- Horizontal Form -->
          
          <!-- /.box -->
          <!-- general form elements disabled -->
                </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php include('footer.php');?>
  
  <script type="text/javascript">
  function open_img()
{
	$('#show_img').css('display','none');
	$('#hide_img').css('display','');
	document.getElementById('modify').value=1;
	
}

function close_img()
{
	$('#show_img').css('display','');
	$('#hide_img').css('display','none');
	document.getElementById('modify').value=0;
	
}

   </script>
