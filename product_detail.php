<?php include('header.php'); ?>

<?php
session_start();
$product_id=$_GET['product_view'];
if(isset($_POST['buy_quantity'])) 
{
   $buy_quantity=$_POST['buy_quantity'];

   $_SESSION['order'][$product_id] = $buy_quantity;
 
}

?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Catelog
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Catelog</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
	<div class="row">
	<?php
		$sql="select * from product where id='$product_id'";
		$query=mysql_query($sql);
		while($row=mysql_fetch_array($query))
		{
			$id=$row['id'];
			$name=$row['name'];
			$size=$row['size'];
			$quantity=$row['quantity'];
			$offer=$row['offer'];
			$image=$row['image'];
			$rate=$row['rate'];
			$e_brochure=$row['e_brochure'];
			$feature=$row['feature'];
		}	
	?>
        <form action="add-order.php" method="post">
        <div class="col-md-5">

          <!-- Profile Image -->
          <div class="box box-primary">
            <div class="box-body box-profile">
              <img class="img-responsive" src="<?php echo $image; ?>" alt="User profile picture">
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->

          
          <!-- /.box -->
        </div>
		<div class="col-md-7">

          <!-- Profile Image -->
          <div class="box box-primary">
            <div class="box-body box-profile">
             
              <ul class="list-group list-group-unbordered">
				<li class="list-group-item">
                  <b>Product Name : </b> <a class=""> <?php echo $name; ?></a>
                </li>
                <li class="list-group-item">
                  <b>Size : </b> <a class=""> <?php echo $size; ?></a>
                </li>
                <li class="list-group-item">
                  <b>Rate : </b> <a class=""><i class="fa fa-rupee"></i> <?php echo $rate; ?> /-</a>
                </li>
				<li class="list-group-item">
                  <b>Quantity : </b> <a class=""><?php echo $quantity; ?></a>
                </li>
				<li class="list-group-item">
                  <b>Offered Quantity : </b> <a class=""> <?php echo $offer; ?> </a>
                </li>
				<li class="list-group-item">
                  <b>E-Brochure : </b> <a class="" href="<?php echo $e_brochure; ?>" target="_blank">Download</a>
                </li>
				<li class="list-group-item">
                  <b>Features : </b> <a class=""><?php echo $feature; ?> </a>
                </li>
				<li class="list-group-item">          
				  <b>Buy Quantity : </b>
			<?php 
				$product_quantity = ' ';
                foreach($_SESSION['order'] as $product_order_id => $buy_quantity)
                {	
				                    //echo $product_order_id."&nbsp;";
									//echo $buy_quantity;

                      if($product_order_id == $product_id) 
					  {
					      
                          $product_quantity =  $buy_quantity;
                      }
				}
			?>	
			
                  <input type="number" id="buy_quantity" name="buy_quantity" value="<?php echo $product_quantity; ?>" placeholder="Enter quantity" required="required">			  
                </li>
              </ul>

              <input type="submit" name="submit" value="ADD TO CART" class="btn btn-primary btn-block" />
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
          </form>
          
          <!-- /.box -->
        </div>

	</div>
   <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

 <?php include('footer.php'); 
 ?>
