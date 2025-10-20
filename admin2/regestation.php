<?php include "header.php"; 
include ("config.php");
 ?>
    <!-- topbar ends -->
    <?php include "left.php"; ?>
        <!--/span-->
        <!-- left menu ends --><noscript>
           
        </noscript>

        

        <div id="content" class="col-lg-10 col-sm-10">
            <!-- content starts -->
                <div>
        
    </div>
<script src="js/jquery-3.1.0.min.js"></script>
	
  <!-- approve-------->
<?php
if(isset($_GET['aid']))
{
   
	$id=$_GET['aid'];
    // $food=$_POST['food'];
    // $img=$_POST['img'];
    // $p=$_POST['price'];
    // $d=$_POST['desci'];
    $s=1;
	$app="update tbl_regestration set status='$s' where id='$id';";
	$q1=$c->query($app);
	?>
	<script>
	alert("approve successfully");
	window.location.href="regestation.php";
	</script>
	<?php
}
?>		
<!-- reject-------->
<?php
if(isset($_GET['rid']))
{
	$id=$_GET['rid'];
    // $food=$_POST['food'];
    // $img=$_POST['img'];
    // $p=$_POST['price'];
    // $d=$_POST['desci'];
    $s=0;
	$rej="update tbl_regestration set status='$s' where id='$id';";
	$q=$c->query($rej);
	?>
	<script>
	alert("reject successfully");
	window.location.href="regestation.php";
	</script>
	<?php
}
?>
<!-- delete------------>
<?php
if(isset($_GET['did']))
{
	$id=$_GET['did'];
	$app="delete from tbl_regestration  where id='$id';";
	$q=$c->query($app)
	?>
	<script>
	alert("delete successfully");
	window.location.href="regestation.php";
	</script>
	<?php
}
?>        

<form method="post" enctype="multipart/form-data">
    <div class="row">
	<div class="col-md-4"> 
	 <input type="text" class="form-control" name="txt_search"  value="<?php echo $_POST['txt_search']; ?>" autocomplete="off">
    </div>
	<div class="col-md-4">
	<input type=	"submit" class="btn btn-info" name="btn_search" value="Search" >
	<button type="submit" name="asc_btn" class="btn btn-info"><span class="glyphicon glyphicon-sort-by-alphabet"  style="line-height: 1.4"></span></button>
	<button type="submit" name="desc_btn" class="btn btn-info"><span class="glyphicon glyphicon-sort-by-alphabet-alt" style="line-height: 1.4"></span></button>
	</div>
		<!-- <a class="btn btn-info" href="add_dayplan.php" style="float:right;">Add New</a> -->
	</div>
</form>
	
	<div class="row">
	<div class="box col-md-12">
    <div class="box-inner">
    <div class="box-header well" data-original-title="">
        <a href="manage_users.php"><h2><i class="glyphicon glyphicon-wrench"></i> Manage customer</h2></a>

        <div class="box-icon">
            
            <a href="#" class="btn btn-minimize btn-round btn-default"><i
                    class="glyphicon glyphicon-chevron-up"></i></a>
            <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
        </div>
    </div>
    <div class="box-content">
    <div style="overflow:auto">
    	<div class="col-md-12" style="margin-bottom: 10px;padding-left: 0px">
    		<div class="col-md-2;" style="padding-left: 0px">

    			<?php if(!isset($_GET['id'])){ ?>
    				<a href="download_users.php"><button class="btn btn-primary btn-sm" style="float: left;"><i class="glyphicon glyphicon-download-alt"></i>&nbsp;&nbsp;Export to Excel</button></a>

    			<?php } else{ ?>
					<a href="download_users.php?id=<?=$_GET[id]?>"><button class="btn btn-primary btn-sm" style="float: left;"><i class="glyphicon glyphicon-download-alt"></i>&nbsp;&nbsp;Export to Excel</button></a>    			
				<?php } ?>
    		</div>
    		
    	</div> 
	<table class="table table-striped table-bordered bootstrap-datatable" style="background-color: #fff">
    <thead>
    <tr>
	    <th class="text-center" nowrap>Id</th>
    
       
		<th> Name </th>
		
		<th> Email </th>
	<th>password</th>
	<th>Phone</th>
	<th>Status</th>
	<th>Action</th>
	
		
		<!-- <th> Nationality</th>
		<th> Address </th>
		<th class="text-center">Actions</th> -->
    </tr>
    </thead>
    <tbody>
	
    <?php
	$sel="select * from tbl_regestration;";
	$q=$c->query($sel);
	while($row=$q->fetch_assoc())
	{
	?>
    <tr>
	     <td class="text-center"><?php echo $row['id'];?></td>
		<td class="text-center"><?php echo $row['name'];?></td>
		<td class="text-center"><?php echo $row['email'];?></td>
		<td class="text-center"><?php echo $row['password'];?></td>
		<td class="text-center"><?php echo $row['phone'];?></td>
		<td class="text-center"><?php echo $row['status'];?></td>
        <td class="text-center" >
     <a href="regestation.php?aid=<?php echo $row['id'];?>"  class="btn_approve"> <img src="img/approve.png" height="30px" width="30px" data-toggle="tooltip" title="Approve"></a>


<a href="regestation.php?rid=<?php echo $row['id'];?>" class="btn_reject">
<img src="img/cancel.png" height="34px" width="34px" data-toggle="tooltip" title="Reject"></a>

<a href="regestation.php?did=<?php echo $row['id'];?>" class="btn_delete">												
<img src="img/delete.png" height="30px" width="30px" data-toggle="tooltip" title="Delete"></a>

<a href="edit_regestration.php?edit=<?php echo $row['id']; ?>">												
<img src="img/edit.png" height="30px" width="30px" data-toggle="tooltip" title="Edit"></a>
	</td>
           
   </tr>
   <?php
	}
	?>
           
   
    </tbody>
    </table>
    
    
    <h4 style="float: left;padding-right: 30px"><strong>Total: </strong><?php echo $total_count; ?></h4>
	
	</div>
	
    </div>
    </div>
    </div>
    <!--/span-->

    </div><!--/row-->

    <!--/span-->

    <!-- content ends -->
    </div><!--/#content.col-md-0-->
</div><!--/fluid-row-->

    <!-- Ad, you can remove it -->
  

    </div>
    <!-- Ad ends -->

    <hr>


    <script type="text/javascript">
    	$("select[name='txt_skill']").change(function(e){
    		var id=$(this).val();
    		window.location='manage_users.php?id='+id;
    	});
    </script>

   <?php include "footer.php"; ?>
