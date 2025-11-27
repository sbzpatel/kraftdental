<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="doctor.php">Salesman</a></li>
        <li class="active">Add New Salesman</li>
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
              <h3 class="box-title">Add New Salesman</h3>
            </div>
            <!-- /.box-header -->
            
            
            
            
            
            <!-- form start -->
            <form role="form" action="agent_add.php" method="post">
              <div class="box-body">
				<div class="form-group">
                  <label for="exampleInputEmail1">Name</label>
                  <input type="text" class="form-control" id="name" name="name" placeholder="Enter Agent's Name" required>
                </div>
				<div class="form-group">
                  <label for="exampleInputEmail1">Email</label>
                  <input type="text" class="form-control" id="email" name="email" placeholder="Enter Email id">
                </div>
				<div class="form-group">
                  <label for="exampleInputEmail1">Mobile</label>
                  <input type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter Mobile no." required>
                </div>
                <div class="form-group">
                  <label for="exampleInputEmail1">Username</label>
                  <input type="text" class="form-control" id="username" name="username" placeholder="Enter Username" required>
                  <input type="hidden" class="form-control" id="username" name="agent_id" placeholder="">
                </div>
                <div class="form-group">
                  <label for="exampleInputPassword1">Password</label>
                  <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password" required>
                </div>
                <!--div class="form-group">
                  <label for="exampleInputPassword1">Role</label>
                  <input type="text" class="form-control" id="role" name="role" placeholder="Enter Role" required>
                </div-->
                <div class="form-group">
                  <label for="exampleInputPassword1">Status</label>
           <br>       <select name="status" class="form-control" required="required">
                     <option>Enter Agent's Status</option>
                     <option value="Active">Active</option>
                     <option value="Disable">Disable</option>	
                  </select>
                </div-->
                
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
<input type="submit" class="btn btn-primary" name="submit" value="SUBMIT">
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
