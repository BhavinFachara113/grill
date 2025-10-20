<?php
include ("config.php");
?>
<html>
<head>
<title>
</title>
</head>
<body>
<table>
<tr>
<td>id</td>
<td>name</td>
<td>email</td>
<td>sub</td>
<td>msg</td>
<td>mob</td>
<td>status</td>
</tr>
<?php
$sel="select * from tbl_contact";
$q=mysqli_query($connection,$sel);
while($row=mysqli_fetch_array($q))
{	
?>
<tr>
<td><?php echo $row['con_id'];?></td>
<td><?php echo $row['con_name'];?></td>
<td><?php echo $row['con_email'];?></td>
<td><?php echo $row['con_phone'];?></td>
<td><?php echo $row['con_sub'];?></td>
<td><?php echo $row['con_msg'];?></td>
<td><?php echo $row['con_status'];?></td>
</tr>
<?php
}
?>
</table>
</body>
</html>