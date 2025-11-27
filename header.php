<?php 
require('libs/library_fnc.php');
session_start();

  $username=$_SESSION['username'];
  $userid=$_SESSION['id'];
  $userrole=$_SESSION['role'];
  
if(isset($_SESSION['username'])=='')
{
header('Location:index.php');
	exit();

}

$request_url = str_replace($_SERVER['QUERY_STRING'],'',$_SERVER['REQUEST_URI']);

//$_SERVER['QUERY_STRING'];
//exit;
if($request_url == '/kdc/doctor.php' and $userrole !== 'admin') {              //all doctor view page
	header('Location:home.php');
	exit();
}

if($request_url == '/kdc/add-doctor.php' and $userrole !== 'admin') {          //add doctor page
	header('Location:home.php');
	exit();
}

if($request_url == '/kdc/doctor_view.php' and $userrole !== 'admin') {          //doctor view page
	header('Location:home.php');
	exit();
}

if($request_url == '/kdc/edit_doctor.php' and $userrole !== 'admin') {           //edit doctor page
	header('Location:home.php');
	exit();
}

if($request_url == '/kdc/delete_doctor.php' and $userrole !== 'admin') {         //delete doctor page
	header('Location:home.php');
	exit();
}






if($request_url == '/kdc/product.php' and $userrole !== 'admin') {              //all product view page
	header('Location:home.php');
	exit();
}

if($request_url == '/kdc/add-product.php' and $userrole !== 'admin') {           //add products page
	header('Location:home.php');
	exit();
}

if($request_url == '/kdc/product_view.php' and $userrole !== 'admin') {          //product view page
	header('Location:home.php');
	exit();
}

if($request_url == '/kdc/edit_product.php' and $userrole !== 'admin') {           //edit product page
	header('Location:home.php');
	exit();
}

if($request_url == '/kdc/delete_product.php' and $userrole !== 'admin') {         //delete product page
	header('Location:home.php');
	exit();
}




if($request_url == '/kdc/agent.php' and $userrole !== 'admin') {               //all agents view page
	header('Location:home.php');
	exit();
}	

if($request_url == '/kdc/add-agent.php' and $userrole !== 'admin') {            //add agentspage
	header('Location:home.php');
	exit();
}

if($request_url == '/kdc/agent_view.php' and $userrole !== 'admin') {            //agent view page
	header('Location:home.php');
	exit();
}

if($request_url == '/kdc/edit_agent.php' and $userrole !== 'admin') {             //edit agent page
	header('Location:home.php');
	exit();
}

if($request_url == '/kdc/delete_agent.php' and $userrole !== 'admin') {            //delete agent page
	header('Location:home.php');
	exit();
}

if($request_url == '/kdc/report_order.php' and $userrole !== 'admin') {            //report order
	header('Location:home.php');
	exit();
}

if($request_url == '/kdc/report_product.php' and $userrole !== 'admin') {            //report product
	header('Location:home.php');
	exit();
}

?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <style>
  #trash {
  color:#ffffff;
  
  }
  #trash:hover {
   color:#ff0000;
  }
  </style>
  <title>Kraft Dental Marketing</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
   <!-- fullCalendar 2.2.5-->
  <link rel="stylesheet" href="plugins/fullcalendar/fullcalendar.min.css">
  <link rel="stylesheet" href="plugins/fullcalendar/fullcalendar.print.css" media="print">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
  
  <link rel="stylesheet" href="plugins/datepicker/bootstrap-datepicker.min.js">
  <!-- Date Picker -->
  <link rel="stylesheet" href="plugins/datepicker/datepicker3.css">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
 
  <!-- iCheck for checkboxes and radio inputs -->
  <link rel="stylesheet" href="plugins/iCheck/all.css">
  
  <!-- Select2 -->
  <link rel="stylesheet" href="plugins/select2/select2.min.css">
  <!-- Bootstrap time Picker -->
  <link rel="stylesheet" href="plugins/timepicker/bootstrap-timepicker.min.css">
   <link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  
  <![endif]-->
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <header class="main-header">
    <!-- Logo -->
    <a href="index.php" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><b>K</b>DM</span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><b>Kraft </b>Dental Marketing</span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
			<?php if($userrole=='admin')
			{
			   $file_route='admin.png';
			}
			else
			{
			   $file_route='agent.png';
			}
			?>
              <img src="dist/img/<?php echo $file_route ?>" class="user-image" alt="User Image">
              <span class="hidden-xs"><?php echo $username; ?></span>
            </a>
            <ul class="dropdown-menu">
              <!-- User image -->
              <li class="user-header">
                <img src="dist/img/<?php echo $file_route ?>" class="img-circle" alt="User Image">

                <p>
                  <?php 
				  $sqql="select name from admin_login where id='$userid'";
				  $qquery = mysql_query($sqql);
				  $result = mysql_fetch_array($qquery);
				  $name=$result['name'];
				  echo $name;  
				                    if($userrole=='admin')
				                    {   echo " <b>(Admin)</b>";  }
                                    else
                                 	{   echo " <b>(Agent)</b>";  }								
				  ?>
                </p>
              </li>

              <!-- Menu Footer-->
            </ul>
          </li>
          <!-- Control Sidebar Toggle Button -->

        </ul>
      </div>
    </nav>
  </header>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <!--div class="user-panel">
        <div class="pull-left image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p>Dr. Nitin Jain</p>
          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div-->
      <!-- search form -->
      <form action="#" method="get" class="sidebar-form">
        
      </form>
      <!-- /.search form -->
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu">
	  <!-- My Header -->
		<li class="treeview">
          <a href="home.php">
            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
          </a>
        </li>
		
        <?php if($userrole=='admin')
		{
		?>
		<li class="treeview">
          <a href="">
            <i class="fa fa-plus-square"></i> <span>Doctors</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="active"><a href="add-doctor.php"><i class="fa fa-circle-o"></i> Add New Doctor</a></li>
            <li><a href="doctor.php"><i class="fa fa-circle-o"></i> View All Doctor's</a></li>
          </ul>
        </li>
       
        
        <li class="treeview">
          <a href="#">
            <i class="fa fa-cubes"></i> <span>Products</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="active"><a href="add-product.php"><i class="fa fa-circle-o"></i> Add New Product</a></li>
            <li><a href="product.php"><i class="fa fa-circle-o"></i> View All Product's</a></li>
          </ul>
        </li>
        
        <li class="treeview">
          <a href="#">
            <i class="fa fa-users"></i> <span>Salesman</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="active"><a href="add-agent.php"><i class="fa fa-circle-o"></i> Add New Salesman</a></li>
            <li><a href="agent.php"><i class="fa fa-circle-o"></i> View All Salesman</a></li>
          </ul>
        </li>
         <?php } ?>
        <li class="treeview">
          <a href="#">
            <i class="fa fa-calendar-plus-o"></i> <span>Orders</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li class="active"><a href="add-order.php"><i class="fa fa-circle-o"></i> Add New Order</a></li>
            <li><a href="order.php"><i class="fa fa-circle-o"></i> View All Order's</a></li>
          </ul>
        </li>
		
		<li class="treeview">
          <a href="catelog.php">
            <i class="fa fa-file"></i> <span>Catalogs</span>
          </a>
        </li>
		<?php if($userrole=='admin')
		{
		?>
		<li class="treeview">
          <a href="#">
            <i class="fa fa-pie-chart"></i> <span>Reports</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="report_product.php"><i class="fa fa-circle-o"></i> Product Report</a></li>
            <li><a href="report_order.php"><i class="fa fa-circle-o"></i> Order Report</a></li>
          </ul>
        </li>
		<?php } ?>
		<li class="treeview">
          <a href="logout.php">
            <i class="fa fa-power-off"></i> <span>Sign Out</span>
          </a>
        </li>
	  
	  <!-- My Header Closed -->
  
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>