<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="agent.php">Agents</a></li>
        <li class="active">View all Agent's</li>
        <li class="active">Agent's Detail</li>
      </ol>
    </section>

    <br><br>

    <!-- Main content -->
    <section class="invoice">
      <!-- title row -->
      <div class="row">
        <div class="col-xs-12">
          <h2 class="page-header">
            <i class="fa fa-globe"></i> Agent's Detail
            
          </h2>
        </div>
        <!-- /.col -->
      </div>
      <!-- info row -->
     
     <?php
        $agent_id=$_GET['agent_view'];
		$sql="select * from admin_login where id='$agent_id'";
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
                <th style="width:50%">Email</th>
                <td><?php echo $row['email'];?></td>
              </tr>
			  <tr>
                <th style="width:50%">Mobile</th>
                <td><?php echo $row['mobile'];?></td>
              </tr>
              <tr>
                <th style="width:50%">Username</th>
                <td><?php echo $row['username'];?></td>
              </tr>
              <tr>
                <th>Password</th>
                <td><?php echo $row['password'];?></td>
              </tr>
              <tr>
                <th>Role</th>
                <td><?php echo $row['role'];?></td>
              </tr>
              <tr>
                <th>Status</th>
                <td><?php echo $row['status'];?></td>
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
