<?php include('header.php'); ?>
 <link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        View all Salesman's
      </h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="agent.php">Salesman</a></li>
        <li class="active">View all Salesman's</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->

          <div class="box">
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Id</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Mobile</th>
                  <th>Username</th>
                  <th>Password</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				$a=1;
				$sql=mysql_query("Select * from admin_login where role='agent' order by id DESC;");
				while ($row=mysql_fetch_array($sql))
				{
					
					$id=$row['id'];
					$name=$row['name'];
					$email=$row['email'];
					$mobile=$row['mobile'];
					$username=$row['username'];
					$password=$row['password'];
					$role=$row['role'];
					$status=$row['status'];
				?>
                <tr>
					<td><?php echo $a; ?></td>
					<td><?php echo $name; ?></td>
					<td><?php echo $email; ?></td>
					<td><?php echo $mobile; ?></td>
					<td><?php echo $username; ?></td>
                    <td><?php echo $password; ?></td>
					<!--td>--role--</td-->
                    <?php if($status=='Disable') { ?> <td style="color:red;"><?php echo $status; ?></td> <?php  } else { ?> <td><?php echo $status; ?></td> <?php } ?>
					<td class="btn-group-vertical">
						<!--a href="agent_view.php?agent_view=<?php echo $id; ?>" class="btn btn-primary btn-sm"><i class="fa fa-eye" aria-hidden="true"></i>
						view</a-->  
						<a href="edit_agent.php?agent_edit=<?php echo $id; ?>" class="btn btn-primary btn-sm"> <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
Edit</a>  <br>
						<a href="delete_agent.php?agent_delete=<?php echo $id; ?>" class="btn btn-primary btn-sm"> <i class="fa fa-trash" aria-hidden="true"></i>
Delete</a>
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
  
  
 <?php include('footer.php'); ?>
 <!-- DataTables -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables/dataTables.bootstrap.min.js"></script>
<!-- page script -->
<script>
  $(function () {
    $("#example1").DataTable();
  });
</script>
