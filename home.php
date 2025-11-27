<?php 
session_start();
include_once('header.php') ;


$username=$_SESSION['username'];
if(isset($_SESSION['username'])=='')
{
header('Location:index.php');
	exit();

}
?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>Dashboard</h1>
      <ol class="breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i>Home</a></li>
        <li class="active">Dashboard</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <!-- Main row -->
	  
      <div class="row">
		<!-- Left col -->
		<?php if($userrole=='admin') { ?>
        <section class="col-lg-6 connectedSortable">
		
	<div class="row">
        <div class="col-md-6 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-red"><i class="ion ion-ios-plus-outline"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Total Doctors</span>
              <span class="info-box-number">
			  <?php 
			     
			     $sql="select count(id) from doctor";
				 $query=mysql_query($sql);
			     $row=mysql_fetch_array($query);
			     echo $row['count(id)'];
				
			  ?>
			  </span>
            </div>
			
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
		
        <!-- /.col -->
		
        <div class="col-md-6 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-blue"><i class="fa fa-user-plus"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Salesman</span>
              <span class="info-box-number">
			  <?php 
			     $sql="select count(id) from admin_login where role='agent'";
			     $query=mysql_query($sql);
			     $row=mysql_fetch_array($query);
			     echo $row['count(id)'];
			  ?>
			  </span>
            </div>
			
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
	
        <!-- /.col -->
		
      </div>
	  
	  <div class="row">
        <div class="col-md-6 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-aqua"><i class="ion ion-ios-bell-outline"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Products</span>
              <span class="info-box-number">
			  <?php 
			     $sql="select count(id) from product";
			     $query=mysql_query($sql);
			     $row=mysql_fetch_array($query);
			     echo $row['count(id)'];
			  ?>
			  </span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
        <div class="col-md-6 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-green"><i class="ion-ios-cloud-upload"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Orders</span>
              <span class="info-box-number">
			  <?php 				 
			     $sql="select count(id) from order_product";
			     $query=mysql_query($sql);
			     $row=mysql_fetch_array($query);
			     echo $row['count(id)'];
			  ?>
			  </span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
		
      </div>
	  
	    <div class="row">
        <div class="col-md-6 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-aqua"><i class="ion-ios-briefcase-outline"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Today's no. of Orders</span>
              <span class="info-box-number">
			  
			  <?php
                 $current_date=date("Y-m-d");
                 
			     $sql="select count(id) from `order` where booking_date='$current_date';";
				 $query=mysql_query($sql);
			     $row=mysql_fetch_array($query);
			     echo $row['count(id)'];
			  ?>
			  </span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
	
        <div class="col-md-6 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-green"><i class="ion-pie-graph"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Today's Pending Orders</span>
              <span class="info-box-number">
			  <?php
			     $sql="select count(id) from `order` where status_id='1' and booking_date='$current_date'";
			     $query=mysql_query($sql);
			     $row=mysql_fetch_array($query);
			     echo $row['count(id)'];
			  ?>
			  </span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
	
        <!-- /.col -->
		
      </div>
	  
		</section>
		<?php } else if($userrole=='agent') { 
		?>
		
		
		
		
		
		
		
		
		
		
		<section class="col-lg-6 connectedSortable">
		
	<div class="row">
        <div class="col-md-6 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-red"><i class="ion ion-ios-plus-outline"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Total Doctors</span>
              <span class="info-box-number">
			  <?php 
			     
			     $sql="select count(id) from doctor";
				 $query=mysql_query($sql);
			     $row=mysql_fetch_array($query);
			     echo $row['count(id)'];
				
			  ?>
			  </span>
            </div>
			
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
		
        <!-- /.col -->
		
        <div class="col-md-6 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-aqua"><i class="ion ion-ios-bell-outline"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Products</span>
              <span class="info-box-number">
			  <?php 
			     $sql="select count(id) from product";
			     $query=mysql_query($sql);
			     $row=mysql_fetch_array($query);
			     echo $row['count(id)'];
			  ?>
			  </span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
	
        <!-- /.col -->
		
      </div>
	  
	  <div class="row">
        
        <!-- /.col -->
        <div class="col-md-6 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-green"><i class="ion-ios-cloud-upload"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Orders</span>
              <span class="info-box-number">
			  <?php 				 
			     $sql="select count(id) from `order` where agent_id='$userid'";
			     $query=mysql_query($sql);
			     $row=mysql_fetch_array($query);
			     echo $row['count(id)'];
			  ?>
			  </span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
        <!-- /.col -->
		<div class="col-md-6 col-sm-6 col-xs-12">
          <div class="info-box">
            <span class="info-box-icon bg-aqua"><i class="ion-ios-briefcase-outline"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Today's no. of Orders</span>
              <span class="info-box-number">
			  
			  <?php
                 $current_date=date("Y-m-d");
			     $sql="select count(id) from `order` where booking_date='$current_date' AND agent_id='$userid'";
				 $query=mysql_query($sql);
			     $row=mysql_fetch_array($query);
			     echo $row['count(id)'];
			  ?>
			  </span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </div>
		
      </div>
		</section>
		<?php } ?>
        <!-- /.Left col -->
        <!-- right col (We are only adding the ID to make the widgets sortable)-->
        <section class="col-lg-6 connectedSortable">
				  <!-- TO DO List -->
          <div class="box box-primary">
            <div class="box-header">
              <span class="ion ion-clipboard"></span>

              <h3 class="box-title">To Do List</h3>

              <!--div class="box-tools">
                <ul class="pagination pagination-sm inline">
                  <li><a href="#">&laquo;</a></li>
                  <li><a href="#">1</a></li>
                  <li><a href="#">2</a></li>
                  <li><a href="#">3</a></li>
                  <li><a href="#">&raquo;</a></li>
                </ul>
              </div-->
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <ul class="todo-list">
				<?php 
				
				    if($userrole=='admin')
					{
					    $sql="select * from todo_list where DATE(time) = CURDATE() order by time desc";
					}
					else if($userrole=='agent')
					{
					    $sql="select * from todo_list where agent_name='$userid' AND DATE(time) = CURDATE() order by time desc";
					}
					$result=mysql_query($sql);
					while($rows=mysql_fetch_array($result))
					{	
						$todo=$rows['task'];
						$date=$rows['time'];
						$todo_id=$rows['id'];
						$agenttt_id=$rows['agent_name'];
						$status=$rows['status'];
					?>
					<?php if($status=='block') { ?> <li style="background-color: lightgreen;"> <?php } else { ?>
					<li style="background-color:lightgrey"> <?php } ?>
                  <!-- drag handle -->
                      <span class="handle">
                        <!--i class="fa fa-ellipsis-v"></i>
                        <i class="fa fa-ellipsis-v"></i-->
                      </span>
					  
					  <?php $sqll="select name from admin_login where id='$agenttt_id'";
					  $queryy=mysql_query($sqll);
					  $resultt=mysql_fetch_array($queryy);
					  $agentt=$resultt['name'];
					  ?>
                  <!-- checkbox -->
                  <input type="checkbox" <?php if($status=='block') { ?> checked <?php } else { ?> unchecked <?php  } ?> class="done_checkbox" value="<?php echo $todo_id;?>" />
                  <!-- todo text -->
                  <span class="text"><?php echo $todo;?>-<span style="color:#8585e0"><?php echo "(".$agentt.")"; ?></span></span>&nbsp;&nbsp;&nbsp;
                  <span style="color:#ffffff;margin-left:18px;"><?php echo $date;?></span>
                  <!-- General tools such as edit or delete-->
                  <div class="tools">
                    <a href="delete_todo.php" id="trash" onClick="del_doto('<?php echo $todo_id;?>')" class="todo-remove"><i id="change" class="fa fa-trash-o 3x"></i></a>
                  </div>
                    </li>
                <?php } ?>
              </ul>
            </div>
            <!-- /.box-body -->
			
            <div class="box-footer clearfix no-border">
              <form role="form" class="form-inline" action="insert_todo.php" method="post" enctype="multipart/form-data">
			  
			    <?php if($userrole=='admin') { ?>
			    <div class="form-group todo-entry">
				  <select name="agent_name" style="width:160px; height:34px; margin-bottom:18px; margin-right:15px;" required>
					  <option>Select Agent Name</option>
					<?php 
					$sql="select id,name from admin_login where role='agent' AND status='Active'";
					$query=mysql_query($sql);
					while($row=mysql_fetch_array($query))
					{
					    $a_id=$row['id'];
						$a_name=$row['name'];
						
					?>
					   <option value="<?php echo $a_id;?>"><?php echo $a_name; ?></option>
			  <?php } ?>
					</select>	
				</div>
				<?php } else { ?> 
				     <input type="text" name="agent_name" value="<?php echo $userid; ?>" hidden>   
			    <?php } ?>
				   
				<div class="form-group todo-entry">
					<input type="text" placeholder="Enter your ToDo Item"  required class="form-control" name="todo" style="width:100%"><br><br>
					
				</div>
				<input type="submit" class="btn btn-primary pull-right" name="submit" value="Add Activity">
			</form>
									
            </div>
			
          </div>
          <!-- /.box -->
        </section>
        <!-- right col -->
		
      </div>
      <!-- /.row (main row) -->

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
 
 <?php include('footer.php'); ?>

 <script type="text/javascript">

function del_doto(todo_id)
   {
	  
	$('.loader').show();
     $.ajax({
		url : 'delete_todo.php', 					//Declaration of file, in which we will send the data
		data:"todo_id="+todo_id,
				success : function(data){
					window.setTimeout(function(){
					//$('#main_cat'+main_cat).fadeOut(1000);
				});
					$('.loader').hide();
				}
				
			});
	
   }
       $(".done_checkbox").change(function(){
        var id = $(this).val();
        var redirect = "change_status.php?id="+id;
        window.location = redirect;
    });
   </script>