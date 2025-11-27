<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
	<br><br>
      <h1>
        Catalog
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Catalog</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
	<div class="row">
	<div class="col-md-12">
	<?php
		$sql="select * from product order by name ASC";
		$query=mysql_query($sql);
		$count=1;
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
	?>
      
        
		<div class="col-md-3">

          <!-- Profile Image -->
          <div class="box box-primary">
            <div class="box-body box-profile">
              <img class="img-responsive" src="<?php echo $image; ?>" style="max-height:200px; height:auto; width:100%;" alt="Product picture">
              <br>
			  <a class="pull-right btn btn-danger" href="<?php echo $row['e_brochure'];?>" target="_blank"><i class="fa fa-download"> </i> Download</a>
              <h4 class="text-left"><?php echo $name; ?></h4>
			  <br>
             
			<h5>
			<span class="pull-left "><i class="fa fa-rupee"></i> <b><?php echo $rate; ?></b> /-</span> 
			 <span class="pull-right" style="color:#ff0000; font-weight:bold;"><?php echo $size; ?></span>
			 <br>
			 <br>
			<b>Feature :</b> <?php echo $feature; ?></h5>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->

          
          <!-- /.box -->
        </div>
		
	
      
	<?php   
		if ($count % 4 == 0) {
			echo "<div class='col-md-12'> </div>";}
			$count++; 
			}  ?>
			
			
	
   <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

 <?php include('footer.php'); ?>
