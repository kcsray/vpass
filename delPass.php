<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style type="text/css">
        body{ font: 14px sans-serif; text-align: center; }
    </style>
	<title>Delete</title>
</head>
<body>
	

<?php
if(isset($_GET['vnum'])){

$vno = trim($_GET['vnum']);
$data="";
require "config.php";
 
$sql=" DELETE FROM   hlp_vehicle where   upper(hlp_vehicle.vno) = upper('".$vno."');";

 $data ="Vehicle No.: $vno Deleted <br>";

if($result = $pdo->query($sql)){
																										
	}else{
	   $data ="Something is wrong";
	}
	 
	echo $data;
	
	}
 	?>
	<a href="addPass.php" class="btn btn-info">Add Pass</a>
</body>
</html>