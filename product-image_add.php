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
?>
            
<?php 
		  if($_POST['add'])
		  {
		
		  $product_id=$_POST['product_id'];
		  $filename=time().$_FILES['file']['name'];
		  $tmp_location=$_FILES['file']['tmp_name'];
		  //$filename=$_FILES['file']['type'];
		  $uploads_dir = 'images/';
		  
		   move_uploaded_file($tmp_location, $uploads_dir.$filename);
		  
		  
		  if(isset($_POST['default']))
		  {
			  $default=$_POST['default'];
		  }
		  
		  $order=$_POST['order'];
		  
		  $sql="insert into product_image(`product_id`,`name`,`default`,`order`) values('$product_id','$filename','$default','$order')";
		 //exit;
		  $query=mysql_query($sql);
		  if($query)
		  {
			  echo "<script>href.location='product.php';</script>";
		  }
		  }
?>       
          
            
            
            