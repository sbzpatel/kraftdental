<?php include('header.php'); ?>
 <link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        View all Doctor's
      </h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="doctor.php">Doctors</a></li>
        <li class="active">View all Doctor's</li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content">
      <div class="row">
	  
        <div class="col-xs-18">
		
		
          <!-- /.box -->

          <div class="box">
            <!-- /.box-header -->
            <div class="box-body">
			<br>
			
			<button class="pull-right btn btn-danger" href="" id="export_button"> <i class="fa fa-download"> </i> Export to Excel</button>
             <br><br> 
			  <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Id</th>
                  <th>Name</th>
                  <th>E-mail</th>
                  <th>Mobile</th>
                  <th>State</th>
                  <th>City</th>
                  <th>Territory</th>
				  <th>Address</th>
                  <th>Reference</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				$a=1;
				$sql=mysql_query("Select * from doctor order by id DESC");
				while ($row=mysql_fetch_array($sql))
				{
					
					$id=$row['id'];
					$name=$row['name'];
					$email=$row['email'];
					$mobile=$row['mobile'];
					$state=$row['state'];
					$city=$row['city'];
					$territory=$row['territory'];
					$address=$row['address'];
					$reference=$row['reference'];
				?>
                <tr>
					<td><?php echo $a; ?></td>
					<td><?php echo $name; ?></td>
                    <td><?php echo $email; ?></td>
					<td><?php echo $mobile; ?></td>
                    <td><?php echo $state; ?></td>
                    <td><?php echo $city; ?></td>
                    <td><?php echo $territory; ?></td>
					<td><?php echo $address; ?></td>
                    <td><?php echo $reference; ?></td>
					
					<td>
					<div class="btn-group-vertical">
						<a href="doctor_view.php?doctor_view=<?php echo $id; ?>" class="btn btn-primary btn-sm"><i class="fa fa-eye" aria-hidden="true"></i>
						view</a>
						&nbsp; 
						<a href="edit_doctor.php?doctor_edit=<?php echo $id; ?>" class="btn btn-primary btn-sm"> <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
Edit</a>  &nbsp;
						<a href="delete_doctor.php?doctor_delete=<?php echo $id; ?>" class="btn btn-primary btn-sm"> <i class="fa fa-trash" aria-hidden="true"></i>
Delete</a>
                    </div>
					</td>

                </tr>
      <?php $a++; } ?>
                </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <form id="export_form" method="post" action="export_doctor.php">
	<input id="search_term" name="search_term" type="hidden">
  </form>
  
 <?php include('footer.php'); ?>
 <!-- DataTables -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables/dataTables.bootstrap.min.js"></script>
<!-- page script -->
<script>
  $(function () {
    $("#example1").DataTable();
  });
  
  $("#export_button").click(function(){
	  
	var search_term = $("#example1_filter").children().children("input").val();
	$("#search_term").val(search_term);
	$("#export_form").submit();
  });
</script>
