

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
			<meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
		<style type="text/css">
		.wrapper{
		width: 576px;
		margin: 0 auto;
		}
		</style>
	<title>Vehicle</title>
</head>
	<body>
	<div class="wrapper">
<?php

if(isset($_POST['vno'])){

$vno = trim($_POST['vno']);

require "config.php";
 
$sql=" SELECT  hlp_vehicle.vno,issuer.desg, hlp_vehicle.wname, hlp_vehicle.issue_no,hlp_vehicle.isuue_date,hlp_vehicle.purpose,hlp_vehicle.validity
from    hlp_vehicle,issuer
where hlp_vehicle.issue_by=issuer.id  and upper(hlp_vehicle.vno) = upper('".$vno."');";


if($result = $pdo->query($sql)){
	$data = "<table class='table table-bordered table-striped'>
	<thead class='text-primary' >
		<tr>
			<th>Vehicle # </th>
			<th>Authority Issue By</th>
			<th>Issue To</th>
             
			<th>Issue #</th>
			<th>Issue Date</th>
			<th>Pourpose</th>
			<th>Validity</th>
			</tr>
	</thead>";
				
	if($result->rowCount() > 0){

    $data .= "<tbody>";
	 
	while($row = $result->fetch()){
		 
		$data .= "<tr><td>" . $row['vno']  ."</td>";
		$data .= "<td>" . $row['desg'] . "</td>";
		$data .= "<td>" . $row['wname'] . "</td>";
		$data .= "<td>" . $row['issue_no'] . "</td>";
		$data .= "<td>" . $row['isuue_date'] . "</td>";
		$data .= "<td>" . $row['purpose'] . "</td>";
   	    $data .= "<td>" . $row['validity'] . "</td></tr>";
	
	}
	$data .= "</tbody></table>";
																									
	}else{
	   $data .="Not Registed for Pass";
	}
	}
	echo $data;
	}
	//
	?>
	<p><a href="vsearch.php" class="btn btn-success"> Search Another </a></p>
</div>
</body>
</html>