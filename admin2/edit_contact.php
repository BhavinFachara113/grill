<?php include "header.php";
include ("config.php");
 include "left.php"; ?>
 <?php
 if(isset($_POST['btn_submit']))
 {
	 $count=0;
	 $nm=$_POST['txt_name'];
	 if($nm=="")
	 {
		 $err_name="enter name";
		 $count++;
	 }
 }
 ?>

 <?php
 
 if(isset($_POST['submit']))
 {
    $id=$_POST['id'];
    $name=$_POST['name'];
    $exp=$_POST['exp'];
    $dsg=$_POST['dsg'];
    $sts=$_POST['sts'];
    $img=$_POST['img'];
	
	$u="update tbl_staff set name='$name', experience='$exp', desg='$dsg',status='$sts',img='$img' where id='$id'";
	
	$query=$c->query($u);
	
	if($query)
	{
	?>
	<script>alert("Successfully Update staff");
	window.location.href="manage_contact.php";
	</script>
	<?php
	}
}
?>

        

<div id="content" class="col-lg-10 col-sm-10">
            <!-- content starts -->
           


<div class="row">
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well" data-original-title="">
                <h2><i class="glyphicon glyphicon-edit"></i> Edit Category</h2>

                <div class="box-icon">
                    
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i
                            class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i
                            class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
			
	<?php
	$getid=$_GET['edit'];
	$sel="select * from tbl_staff where id='$getid';";
	$q=$c->query($sel);
	$data=$q->fetch_assoc();
	
	?>		
            <div class="box-content">
                <form name="frm_pro" enctype="multipart/form-data" method="post">
                  
                <div class="form-group">
                        <label for="exampleInputEmail1">STAFF id</label>
                        <input type="text" min="1" name="id" class="form-control" id="exampleInputEmail1"  placeholder="food Name" value="<?php echo $data['id'] ?>">
						<strong><span style="color:#FF0000;"><?php echo $err_name; ?></span></strong>
                    </div>
				
                <div class="form-group">
                        <label for="exampleInputEmail1">STAFF Name</label>
                        <input type="text" min="1" name="name" class="form-control" id="exampleInputEmail1"  placeholder="food Name" value="<?php echo $data['name'] ?>">
						<strong><span style="color:#FF0000;"><?php echo $err_name; ?></span></strong>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">EXPERIENCE</label>
                        <input type="text" min="1" name="exp" class="form-control" id="exampleInputEmail1"  placeholder="img Name" value="<?php echo $data['experience'] ?>">
						<strong><span style="color:#FF0000;"><?php echo $err_name; ?></span></strong>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">DESIGNATION</label>
                        <input type="text"  min="1" name="dsg" class="form-control" id="exampleInputEmail1"  placeholder="desigetion" value="<?php echo $data['desg'] ?>">
						<strong><span style="color:#FF0000;"><?php echo $err_name; ?></span></strong>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">STATUS</label>
                        <input type="text"  min="1" name="sts" class="form-control" id="exampleInputEmail1"  placeholder="status" value="<?php echo $data['status'] ?>">
						<strong><span style="color:#FF0000;"><?php echo $err_name; ?></span></strong>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">IMAGE</label>
                        <input type="text"  min="1" name="img" class="form-control" id="exampleInputEmail1"  placeholder="img" value="<?php echo $data['img'] ?>">
						<strong><span style="color:#FF0000;"><?php echo $err_name; ?></span></strong>
                    </div>
								
<button class="btn btn-primary btn-sm" type="submit" name="submit">Edit
</button>
<a class="btn btn-primary btn-sm" href="manage_contact.php" name="btn_back">Back to List </a>
</button>
                </form>

            </div>
        </div>
    </div>
    <!--/span-->

</div><!--/row-->

    <!-- content ends -->
    </div><!--/#content.col-md-0-->
</div><!--/fluid-row-->

    <!-- Ad, you can remove it -->
    
    <!-- Ad ends -->

    <hr>

    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">

        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">×</button>
                    <h3>Settings</h3>
                </div>
                <div class="modal-body">
                    <p>Here settings can be configured...</p>
                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-default" data-dismiss="modal">Close</a>
                    <a href="#" class="btn btn-primary" data-dismiss="modal">Save changes</a>
                </div>
            </div>
        </div>
    </div>
<style>
.select
{
	border:#D6D6D6 solid 2px;
	border-radius:3px;
}
</style>

    <?php include "footer.php"; ?>
