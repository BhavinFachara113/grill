<?php include "header.php"; ?>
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
	$app="update tbl_feedback set feed_status=1 where feed_id='$id';";
	$q=mysqli_query($connection,$app);
	?>
	<script>
	alert("approve successfully");
	</script>
	<?php
}
?>		
<!-- reject-------->
<?php
if(isset($_GET['rid']))
{
	$id=$_GET['rid'];
	$rej="update tbl_feedback set feed_status=0 where feed_id='$id';";
	$q=mysqli_query($connection,$rej);
	?>
	<script>
	alert("reject successfully");
	</script>
	<?php
}
?>
<!-- delete------------>
<?php
if(isset($_GET['did']))
{
	$id=$_GET['did'];
	$app="delete from tbl_feedback where feed_id='$id';";
	$q=mysqli_query($connection,$app);
	?>
	<script>
	alert("delete successfully");
	</script>
	<?php
}
?>		

        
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
        <a href=""><h2><i class="glyphicon glyphicon-wrench"></i> Manage Feedback</h2></a>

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
	     <th class="text-center">Sr. No</th>
        <th class="text-center">Name </th>
		<th class="text-center">Email</th>
		<th class="text-center"> Phone number</th>
        <th class="text-center"> Feedback </th>
        <th class="text-center"> Status </th>
		<th class="text-center">Actions</th>
    </tr>
    </thead>
    <tbody>
	
    <tr>
<?php
$sel="select * from tbl_feedback";
$q=mysqli_query($connection,$sel);
while($row=mysqli_fetch_array($q))
{	
?>
<tr>
<td><?php echo $row['feed_ID'];?></td>
<td><?php echo $row['feed_name'];?></td>
<td><?php echo $row['feed_email'];?></td>
<td><?php echo $row['feed_phone'];?></td>
<td><?php echo $row['feed_feedback'];?></td>
<td><?php echo $row['feed_status'];?></td>



        
        <td class="text-center" >
<a href="manage_feedback.php?aid=<?php echo $row['feed_ID'];?>"  class="btn_approve"> 
<img src="img/approve.png" height="30px" width="30px" data-toggle="tooltip" title="Approve"></a>


<a href="manage_feedback.php?rid=<?php echo $row['feed_ID'];?>" class="btn_reject">
<img src="img/cancel.png" height="34px" width="34px" data-toggle="tooltip" title="Reject"></a>

<a href="manage_feedback.php?did=<?php echo $row['feed_ID'];?>" class="btn_delete">												
<img src="img/delete.png" height="30px" width="30px" data-toggle="tooltip" title="Delete"></a>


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