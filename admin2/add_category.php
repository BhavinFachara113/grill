<?php include "header.php";
  include ("config.php");
 include "left.php"; ?>

 <?php
 if(isset($_POST['submit']))
 {
    // $ins="insert into tbl_food values('','1','1','1','1','1','1');";
    // $q=$c->query($ins);
    $name=$_POST['food'];
    $price=$_POST['price'];
    $desc=$_POST['desci'];
    $img=$_POST['img'];
    $dis=$_POST['di'];
	 $ins1="insert into tbl_food values('','$name','$img','$price','$desc','1','$dis');";
	 $q=$c->query($ins1);
	 ?>
	 <script>
	 alert("food added successfully");
     window.location.href='manage_category.php';
	 </script>
	 <?php
	 
	 
	 
 }
 ?>

        

<div id="content" class="col-lg-10 col-sm-10">
            <!-- content starts -->
           


<div class="row">
    <div class="box col-md-12">
        <div class="box-inner">
            <div class="box-header well" data-original-title="">
                <h2><i class="glyphicon glyphicon-edit"></i> Add Department</h2>

                <div class="box-icon">
                    
                    <a href="#" class="btn btn-minimize btn-round btn-default"><i
                            class="glyphicon glyphicon-chevron-up"></i></a>
                    <a href="#" class="btn btn-close btn-round btn-default"><i
                            class="glyphicon glyphicon-remove"></i></a>
                </div>
            </div>
            <div class="box-content">
                <form name="frm_pro" enctype="multipart/form-data" method="POST">
                    
					
					<div class="form-group">
                        <label for="exampleInputEmail1">food Name</label>
                        <input type="text"  min="1" name="food" class="form-control" id="exampleInputEmail1" placeholder="Enter food name">
                    </div>
					<div class="form-group">
                        <label for="exampleInputEmail1">price</label>
                        <input type="number"  min="1" name="price" class="form-control" id="exampleInputEmail1" placeholder="Enter price">
                    </div>
					<div class="form-group">
                        <label for="exampleInputEmail1">description</label>
                        <input type="text" min="1" name="desci" class="form-control" id="exampleInputEmail1" placeholder="Enter description">
                    </div>
					<div class="form-group">
                        <label for="exampleInputEmail1">image</label>
                        <input type="text" min="1" name="img" class="form-control" id="exampleInputEmail1" placeholder="Enter image">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">dishe</label>
                        <input type="text" min="1" name="di" class="form-control" id="exampleInputEmail1" placeholder="Enter dishe">
                    </div>
					
										
					
<button class="btn btn-primary btn-sm" type="submit" name="submit">Add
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
