<?php 
require('libs/library_fnc.php');
session_start();

$username=$_SESSION['username'];
if(isset($_SESSION['username'])=='')
{
header('Location:index.php');
	exit();

}
?>


<?php 
		  
		   $product=$_POST['product'];
		   $size=$_POST['size'];
		   $quantity=$_POST['quantity'];
		   $offer_quantity=$_POST['offer_quantity'];
		   $rate=$_POST['rate'];
		   
		   
		   
		   //$image=$_POST['image'];
		    $image = $_FILES['image'];
			$folder="images/";
			$name=$image['name'];//original filename
			$tmpname=$image['tmp_name'];//buffer file name
			$newimage=time().$name;
			$finalimage=$folder.time().$name;
			
			move_uploaded_file($tmpname,$finalimage);
		   
		   //$brochure=$_POST['brochure'];
		    $brochure = $_FILES['e_brochure'];
			$folder="brochures/";
			$name=$brochure['name'];//original filename
			$tmpname=$brochure['tmp_name'];//buffer file name
			//exit;
			$newbrochure=time().$name;
			$finalbrochure=$folder.time().$name;
			move_uploaded_file($tmpname,$finalbrochure);
			
			$feature=$_POST['feature'];
		    $insentive=$_POST['insentive']; 
			 
		   $sql="insert into product (`name`,`size`,`quantity`,`offer`,`rate`,`image`,`e_brochure`,`feature`,`insentive`) values('$product','$size','$quantity','$offer_quantity','$rate','$finalimage','$finalbrochure','$feature','$insentive')";
		   $query=mysql_query($sql);
		   
		   header('location:product.php');
		  
?>