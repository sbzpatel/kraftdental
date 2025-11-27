<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="doctor.php">Salesman</a></li>
        <li class="active">View all Salesman's</li>
        <li class="active">Edit Salesman's Detail</li>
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
              <h3 class="box-title">Edit Agent's Detail</h3>
            </div>
            <!-- /.box-header -->
            <?php
			$agent_id=$_GET['agent_edit'];
            $sql="select * from admin_login where id=$agent_id";
			$query=mysql_query($sql);
			$row=mysql_fetch_array($query);
			$name=$row['name'];
			$email=$row['email'];
			$mobile=$row['mobile'];
		    $username=$row['username'];
			$password=$row['password'];
	        $role=$row['role'];
			$status=$row['status'];
			
			?>
            
            <!-- form start -->
            <form role="form" action="agent_edit.php" method="post">
              <div class="box-body">
			  
			    <div class="form-group">
                  <label for="exampleInputPassword1">Name</label>
                  <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name" value="<?php echo $name;?>" required="required">
                </div>
				<div class="form-group">
                  <label for="exampleInputPassword1">Email</label>
                  <input type="text" class="form-control" id="email" name="email" placeholder="Enter email" value="<?php echo $email;?>">
                </div>
				<div class="form-group">
                  <label for="exampleInputPassword1">Mobile</label>
                  <input type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter Mobile" value="<?php echo $mobile;?>" required="required">
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Username</label>
                  <input type="text" class="form-control" id="username" name="username" placeholder="Enter Username" value="<?php echo $username;?>" required="required">
                  <input type="hidden" class="form-control" id="username" name="agent_id" placeholder="" value="<?php echo $agent_id;?>" required="required">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Password</label>
                  <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password" value="<?php echo $password;?>" required="required">
                </div>
                <!--div class="form-group">
                  <label for="exampleInputPassword1">Role</label>
                  <input type="texcdvbnv7bm8,/t" class="form-control" id="role" name="role" placeholder="Enter Role" value="<?php echo $role;?>" required="required">
                </div-->
                <div class="form-group">
                  <label for="exampleInputPassword1">Status</label>
                  <select name="status" style="width:515px; height:32px;" id="status">
                     <option value="Active" <?php if($status=='Active'){ echo 'selected'; } ?> >Active</option>
                     <option value="Disable" <?php if($status=='Disable'){  echo 'selected'; } ?> >Disable</option>	
                  </select>
        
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
