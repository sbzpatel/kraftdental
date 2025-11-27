<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="doctor.php">Doctors</a></li>
        <li class="active">View all Doctor's</li>
        <li class="active">Doctor's Detail</li>
      </ol>
    </section>

    <br><br>

    <!-- Main content -->
    <section class="invoice">
      <!-- title row -->
      <div class="row">
        <div class="col-xs-12">
          <h2 class="page-header">
            <i class="fa fa-globe"></i> Doctor's Detail
            
          </h2>
        </div>
        <!-- /.col -->
      </div>
      <!-- info row -->
     
     <?php
        $doctor_id=$_GET['doctor_view'];
		$sql="select * from doctor where id='$doctor_id'";
		$query=mysql_query($sql);
		$row=mysql_fetch_array($query);
	 ?>
     
     
     

      <div class="row">
        <!-- accepted payments column -->
        
        <!-- /.col -->
        <div class="col-xs-6">
          

          <div class="table-responsive">
            <table class="table">
              <tr>
                <th style="width:50%">Name</th>
                <td><?php echo $row['name'];?></td>
              </tr>
              <tr>
                <th>E-mail</th>
                <td><?php echo $row['email'];?></td>
              </tr>
              <tr>
                <th>Mobile</th>
                <td><?php echo $row['mobile'];?></td>
              </tr>
              <tr>
                <th>State</th>
                <td><?php echo $row['state'];?></td>
              </tr>
              <tr>
                <th>City</th>
                <td><?php echo $row['city'];?></td>
              </tr>
              <tr>
                <th>Territory</th>
                <td><?php echo $row['territory'];?></td>
              </tr>
			  
			  <tr>
                <th>Address</th>
                <td><?php echo $row['address'];?></td>
              </tr>
              <tr>
                <th>Reference</th>
                <td><?php echo $row['reference'];?></td>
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
    <div class="clearfix"></div>
  </div>

<?php include('footer.php'); ?>
