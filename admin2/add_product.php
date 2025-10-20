<?php include "header.php";
 include "left.php"; 
 include ("config.php");
 ?>
<?php
$count=0;
if(isset($_POST['btn_submit']))
{
$cat=$_POST['ddl_category'];
if($cat=="")
{
	$err_category="select category";
	$count++;
}
$nm=$_POST['txt_name'];
if($nm=="")
{
	$err_name="enter product name";
	$count++;	
}
$pri=$_POST['txt_price'];	
if($pri=="")
{
	$err_price="enter price";
	$count++;
}
$detail=$_POST['txt_detail'];
if($detail=="")
{
	$err_detail="enter detail";
	$count++;
}
$dis=$_POST['txt_display'];
if($dis=="")
{
	$err_display="enter display size";
	$count++;
}
$file_name=$_FILES['txt_img']['name'];
$ext = pathinfo($file_name, PATHINFO_EXTENSION);
if (empty($_FILES['txt_img']['name'][0]))
 {
  $err_img="Select Images";
  $count++;
}
else{
    if($ext!='jpg' && $ext !='png' && $ext !='gif' && $ext!='svg' && $ext!='jpeg')
    {
        $err_img="Place Image Must Have In This Format JPG, JPEG, PNG, GIF, SVG";
        $count++;   
    }
}

}
?>
<?php
if(isset($_POST['btn_submit']) && $count==0)
{
$file=$_FILES['txt_img']['name'];
$dest="upload/$file";
$src=$_FILES['txt_img']['tmp_name'];
move_uploaded_file("$src","$dest");
$img=$dest;
$ins="insert into tbl_product values('','$cat','$nm','$pri','$detail','$dis','$img','1');";
$q=mysqli_query($connection,$ins);	
}

?>
        

<div id="content" class="col-lg-10 col-sm-10">
            <!-- content starts -->
           


<div class="row">
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well" data-original-title="">
                <h2><i class="glyphicon glyphicon-edit"></i> Add Category</h2>

                <div class="box-icon">
                    
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i
                            class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i
                            class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content">
                <form name="frm_pro" enctype="multipart/form-data" method="post">
                    <div class="form-group">
					<label>Category</label>
					<select class="form-control" name="ddl_category">
					<option value="">--select category--</option>
					<?php
					$sel="select * from tbl_category";
					$q=mysqli_query($connection,$sel);
					while($row=mysqli_fetch_array($q))
					{
						?>
						<option value="<?php echo $row['cat_id'];?>"><?php echo $row['cat_name'];?></option>
						<?php
					}
					?>
					</select>
					<strong><span style="color:#FF0000;"><?php echo $err_category; ?></span></strong>
					</div>
					
					<div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="txt_name" class="form-control"  placeholder="Enter Product">
						<strong><span style="color:#FF0000;"><?php echo $err_name; ?></span></strong>
                    </div>
					<div class="form-group">
					<label>Price</label>
					<input type="text" class="form-control" name="txt_price" placeholder="Enter price">
					<strong><span style="color:#FF0000;"><?php echo $err_price; ?></span></strong>
					</div>
					<div class="form-group">
					<label>Details</label>
					<textarea class="form-control" name="txt_detail" placeholder="Enter product detail">
					</textarea>
					<strong><span style="color:#FF0000;"><?php echo $err_detail; ?></span></strong>
					</div>
					<div class="form-group">
					<label>Display</label>
					<input type="text" class="form-control" name="txt_display" placeholder="Enter Display size">
					<strong><span style="color:#FF0000;"><?php echo $err_display; ?></span></strong>
					</div>	
					<div class="form-group">
					<label>Image</label>
					<input type="file" class="form-control" name="txt_img" placeholder="Select Image">
					<strong><span style="color:#FF0000;"><?php echo $err_img; ?></span></strong>
					</div>					
					
<button class="btn btn-primary btn-sm" type="submit" name="btn_submit">Add
</button>
<a class="btn btn-primary btn-sm" href="manage_product.php" name="btn_back">Back to List </a>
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
