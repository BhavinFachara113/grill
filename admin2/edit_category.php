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
 
 if(isset($_POST['btn_submit']) && $count==0)
 {
    $id=$_POST['txt_id'];
    $food=$_POST['txt_name'];
    $img=$_POST['txt_img'];
    $price=$_POST['txt_price'];
    $d=$_POST['txt_desci'];
    $dis=$_POST['txt_dis'];
	
	$u="update tbl_food set food='$food', img='$img', price='$price',desci='$d',dis='$dis' where id='$id'";
	
	$query=$c->query($u);
	
	if($query)
	{
	?>
	<script>alert("Successfully Update course!");
	window.location.href="manage_category.php";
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
	$sel="select * from tbl_food where id='$getid';";
	$q=$c->query($sel);
	$data=$q->fetch_assoc();
	
	?>		
            <div class="box-content">
                <form name="frm_pro" enctype="multipart/form-data" method="post">
                    	
				<div class="form-group">
                        <label for="exampleInputEmail1">id</label>
                        <input type="number" min="1" name="txt_id" class="form-control" id="exampleInputEmail1"  placeholder="id Name" value="<?php echo $data['id'] ?>">
                    </div>	
                <div class="form-group">
                        <label for="exampleInputEmail1">food Name</label>
                        <input type="text" min="1" name="txt_name" class="form-control" id="exampleInputEmail1"  placeholder="food Name" value="<?php echo $data['food'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">img</label>
                        <input type="text" min="1" name="txt_img" class="form-control" id="exampleInputEmail1"  placeholder="img Name" value="<?php echo $data['img'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">price</label>
                        <input type="number"  min="1" name="txt_price" class="form-control" id="exampleInputEmail1"  placeholder="price" value="<?php echo $data['price'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">desc</label>
                        <input type="text"  min="1" name="txt_desci" class="form-control" id="exampleInputEmail1"  placeholder="description" value="<?php echo $data['desci'] ?>">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">dishe</label>
                        <input type="text"  min="1" name="txt_dis" class="form-control" id="exampleInputEmail1"  placeholder="description" value="<?php echo $data['dis'] ?>">
                    </div>
								
<button class="btn btn-primary btn-sm" type="submit" name="btn_submit">Edit
</button>
<a class="btn btn-primary btn-sm" href="manage_category.php" name="btn_back">Back to List </a>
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
