<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="doctor.php">Doctors</a></li>
        <li class="active">View all Doctor's</li>
        <li class="active">Edit Doctor's Detail</li>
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
              <h3 class="box-title">Edit Doctor's Detail</h3>
            </div>
            <!-- /.box-header -->
            <?php
			$doctor_id=$_GET['doctor_edit'];
            $sql="select * from doctor where id='$doctor_id'";
			$query=mysql_query($sql);
			$row=mysql_fetch_array($query);
			//$id=$row['id'];
			$name=$row['name'];
			$email=$row['email'];
	        $mobile=$row['mobile'];
	        $state=$row['state'];
	        $city=$row['city'];
			$territory=$row['territory'];
		    $address=$row['address'];
	        $reference=$row['reference'];
			?>
            
            
            
            
            <!-- form start -->
            <form role="form" action="doctor_edit.php" method="post">
              <div class="box-body">
                <div class="form-group">
                  <label for="exampleInputEmail1">Name</label>
                  <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name" value="<?php echo $name;?>" required="required">
                  <input type="hidden" class="form-control" id="name" name="doctor_id" placeholder="Enter Name" value="<?php echo $doctor_id;?>" required="required">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Email</label>
                  <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email" value="<?php echo $email;?>">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Mobile</label>
                  <input type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter Mobile" value="<?php echo $mobile;?>">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">State</label>
                  <input type="text" class="form-control" id="state" name="state" placeholder="Enter State" value="<?php echo $state;?>" required="required">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">City</label>
                  <input type="text" class="form-control" id="city" name="city" placeholder="Enter City" value="<?php echo $city;?>" required="required">
                </div>
                
                <div class="form-group">
                  <label for="exampleInputPassword1">Territory</label>
                  <input type="text" class="form-control" id="territory" name="territory" placeholder="Enter Territory" value="<?php echo $territory; ?>" required="required">
                </div>
				
				<div class="form-group">
                  <label for="exampleInputPassword1">Address</label>
                  <input type="text" class="form-control" id="address" name="address" placeholder="Enter address" value="<?php echo $address; ?>">
                </div>
                
                <div class="form-group">
                  <label for="exampleInputPassword1">Reference</label>
                  <input type="text" class="form-control" id="reference" name="reference" placeholder="Enter reference" value="<?php echo $reference;?>">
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
