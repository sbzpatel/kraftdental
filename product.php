<?php include('header.php'); ?>
 <link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        View all Product's
      </h1>
      <ol class="fa breadcrumb">
        <li><a href="home.php"><i class="fa fa-dashboard"></i>Home</a></li>
        <li><a href="product.php">Products</a></li>
        <li class="active">View all Products's</li>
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
                  <th>Product Name</th>
                  <th>Size</th>
                  <th>Quantity</th>
                  <th>Offer</th>
                  <th>Rate</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
				<?php 
				$a=1;
				$sql=mysql_query("Select * from product order by id DESC;");
				while ($row=mysql_fetch_array($sql))
				{
					
					$id=$row['id'];
					$p_name=$row['name'];
					$p_size=$row['size'];
					$p_quantity=$row['quantity'];
					$p_offer=$row['offer'];
					$rate=$row['rate'];
				?>
                <tr>
					<td><?php echo $a; ?></td>
                    <td><?php echo $p_name; ?></td>
					<td><?php echo $p_size; ?></td>
                    <td><?php echo $p_quantity; ?></td>
                    <td><?php echo $p_offer; ?></td>
                    <td><?php echo $rate; ?></td>
					
					<td class="btn-group-vertical">
						<a href="product_view.php?product_view=<?php echo $id; ?>" class="btn btn-primary btn-sm"><i class="fa fa-eye" aria-hidden="true"></i>
						view</a>  <br>
						<a href="edit_product.php?product_edit=<?php echo $id; ?>" class="btn btn-primary btn-sm"> <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
Edit</a>  <br>

						<a href="delete_product.php?product_delete=<?php echo $id; ?>" class="btn btn-primary btn-sm"> <i class="fa fa-trash" aria-hidden="true"></i>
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
