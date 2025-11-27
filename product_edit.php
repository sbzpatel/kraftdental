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
 $product_id=$_POST['product_id'];
?>

<?php

//echo "<pre>";
//print_r($_FILES);
//echo "</pre>";
//exit;
	    $sql="select * from product where id='$product_id'";
		$query=mysql_query($sql);
		$row=mysql_fetch_array($query);
		
			$name=$_POST['product'];
			$size=$_POST['size'];
			$quantity=$_POST['quantity'];
			$offer=$_POST['offer_quantity'];
			$rate=$_POST['rate'];
			$insentive=$_POST['insentive'];
			
          if(isset($_FILES['image']['name']) & $_FILES['image']['name']!=='')
		  {
            $image = $_FILES['image'];
			$folder="images/";
			$imagename=$image['name'];//original filename
			$tmpname=$image['tmp_name'];//buffer file name
			$newimage=time().$imagename;
			$finalimage=$folder.time().$imagename;
			move_uploaded_file($tmpname,$finalimage);
          }
		  else
		  {
		     $finalimage=$row['image'];
		  }
			
			$feature=$_POST['feature'];

           if(isset($_FILES['e_brochure']['name']) & $_FILES['e_brochure']['name']!=='')
		  {
            $brochure = $_FILES['e_brochure'];
			$folder="brochures/";
			$brochurename=$brochure['name'];//original filename
			$tmpname=$brochure['tmp_name'];//buffer file name
			$newbrochure=time().$brochurename;
			$finalbrochure=$folder.time().$brochurename;
			move_uploaded_file($tmpname,$finalbrochure);
          }
		  else
		  {
		      $finalbrochure=$row[e_brochure];
		  }

			$sql="update product set name='$name',size='$size',quantity='$quantity',offer='$offer',rate='$rate',image='$finalimage',e_brochure='$finalbrochure',feature='$feature',insentive='$insentive' where id='$product_id'";
			//exit;
			$query=mysql_query($sql);
			
			header('location:product.php');
		 
?>