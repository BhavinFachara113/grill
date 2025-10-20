<?php 
include "header.php";
include ("config.php");
?>
    <!-- topbar ends -->
<?php include "left.php"; ?>
        <!--/span-->
        <!-- left menu ends --><noscript>
           
        </noscript>
		
		
		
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
	$app="update tbl_staff set status='$s' where id='$id';";
	$q1=$c->query($app);
	?>
	<script>
	alert("approve successfully");
	window.location.href="manage_contact.php";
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
	$rej="update tbl_staff set status='$s' where id='$id';";
	$q=$c->query($rej);
	?>
	<script>
	alert("reject successfully");
	window.location.href="manage_contact.php";
	</script>
	<?php
}
?>
<!-- delete------------>
<?php
if(isset($_GET['did']))
{
	$id=$_GET['did'];
	$app="delete from tbl_staff  where id='$id';";
	$q=$c->query($app)
	?>
	<script>
	alert("delete successfully");
	window.location.href="manage_contact.php";
	</script>
	<?php
}
?>           


<a class="btn btn-info" href="add_staff.php" style="float:right;">Add New</a>
        <div id="content" class="col-lg-10 col-sm-10">
            <!-- content starts -->
                <div>
        
    </div>
<script src="js/jquery-3.1.0.min.js"></script>
	
<form method="post" enctype="multipart/form-data">
    <div class="row">
	<div class="col-md-4"> 
	 <input type="text" class="form-control" name="txt_search"  value="<?php echo $_POST['txt_search']; ?>" autocomplete="off">
    </div>
	<div class="col-md-4">
	<input type="submit" class="btn btn-info" name="btn_search" value="Search" >
	<button type="submit" name="asc_btn" class="btn btn-info"><span class="glyphicon glyphicon-sort-by-alphabet"  style="line-height: 1.4"></span></button>
	<button type="submit" name="desc_btn" class="btn btn-info"><span class="glyphicon glyphicon-sort-by-alphabet-alt" style="line-height: 1.4"></span></button>
	</div>
		
	</div>
</form>
	
	<div class="row">
	<div class="box col-md-12">
    <div class="box-inner">
    <div class="box-header well" data-original-title="">
        <a href=""><h2><i class="glyphicon glyphicon-wrench"></i> Manage contact</h2></a>

        <!-- <div class="box-icon">
            
            <a href="#" class="btn btn-minimize btn-round btn-default"><i
                    class="glyphicon glyphicon-chevron-up"></i></a>
            <a href="#" class="btn btn-close btn-round btn-default"><i class="glyphicon glyphicon-remove"></i></a>
        </div> -->
    </div>

    <div class="box-content">
    <div style="overflow:auto"> 
  
	<table class="table table-bordered bootstrap-datatable">
    <thead>
    <tr>
	    <th class="text-center">id</th>
        <th class="text-center">Name </th>
        <th class="text-center">experience </th>
        <th class="text-center">designation </th>
        <th class="text-center">status </th>
        <th class="text-center">image </th>
        <th class="text-center">Action </th>
		
    </tr>
    </thead>
    <tbody>
	<?php 
	$sel="select * from tbl_staff";
	$q=$c->query($sel);
	while($row=$q->fetch_assoc())
	{
		?>
    <tr>
	     <td class="text-center"><?php echo $row['id'];?></td>
		<td class="text-center"><?php echo $row['name'];?></td>
        <td class="text-center"><?php echo $row['experience'];?></td>
           <td class="text-center"><?php echo $row['desg'];?></td>
		   <td class="text-center"><?php echo $row['status'];?></td>
		   <td class="text-center"><?php echo $row['img'];?></td>
        <td class="text-center" >
<a href="manage_contact.php?aid=<?php echo $row['id'];?>"  class="btn_approve"> <img src="img/approve.png" height="30px" width="30px" data-toggle="tooltip" title="Approve"></a>


<a href="manage_contact.php?rid=<?php echo $row['id'];?>" class="btn_reject">
<img src="img/cancel.png" height="34px" width="34px" data-toggle="tooltip" title="Reject"></a>

<a href="manage_contact.php?did=<?php echo $row['id'];?>" class="btn_delete">												
<img src="img/delete.png" height="30px" width="30px" data-toggle="tooltip" title="Delete"></a>

<a href="edit_contact.php?edit=<?php echo $row['id']; ?>">												
<img src="img/edit.png" height="30px" width="30px" data-toggle="tooltip" title="Edit"></a>


	</td>
      </tr>
	<?php
	}
	?>
	
   
    </tbody>
    </table>
    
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

    


   <?php include "footer.php"; ?>