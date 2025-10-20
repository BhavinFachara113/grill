<?php include "header.php"; 
include ("config.php");
 ?>
    <!-- topbar ends -->
<?php include "left.php"; ?>



 <?php
 if(isset($_POST['btn_submit']))
 {
    $name=$_POST['name'];
    $e=$_POST['expri'];
    $d=$_POST['desg'];
    $s=$_POST['status'];
    $i=$_POST['img'];
	 $ins="insert into tbl_staff values('','$name','$e','$d','$s','$i');";
	 $q=$c->query($ins);
	 ?>
	 <script>
	 alert("course added successfully");
     window.location.href='manage_contact.php';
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
                <h2><i class="glyphicon glyphicon-edit"></i> Add staff</h2>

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
                        <label for="exampleInputEmail1">Name</label>
                        <input type="text"  min="1" name="name" class="form-control" id="exampleInputEmail1" placeholder="Enter Category">
                    </div>
					<div class="form-group">
                        <label for="exampleInputEmail1">experience</label>
                        <input type="number"  min="1" name="expri" class="form-control" id="exampleInputEmail1" placeholder="Enter Category">
                    </div>
					<div class="form-group">
                        <label for="exampleInputEmail1">designation</label>
                        <input type="text" min="1" name="desg" class="form-control" id="exampleInputEmail1" placeholder="Enter Category">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">image</label>
                        <input type="text" min="1" name="img" class="form-control" id="exampleInputEmail1" placeholder="Enter Category">
                    </div>
					
					<div class="form-group">
                        <label for="exampleInputEmail1">status</label>
                        <input type="text" min="1" name="status" class="form-control" id="exampleInputEmail1" placeholder="Enter Category">
					
                    </div>
					
										
					
<button class="btn btn-primary btn-sm" type="submit" name="btn_submit">Add
</button>
<a class="btn btn-primary btn-sm" href="manage_category.php" name="btn_back">Back to List </a>
</button>
                </form>

            </div>
        </div>
    </div>
    <!--/span-->

</div><!--/row-->
</div>

<?php include "footer.php"; ?>
