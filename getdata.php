<?php
//------------------------------------------------------------------------------------------------

if(isset($_POST['icode'])){
require "config.php";
 
$sql=" SELECT desg,mobileno from issuer;";
if($result = $pdo->query($sql)){
	$data = "<table class='table table-bordered table-striped'>
	<thead class='text-primary' >
		<tr>
			<th># </th>
			<th>Authority</th>
			<th>Mobile No</th>
			</tr>
	</thead>";
				
	if($result->rowCount() > 0){

    $data .= "<tbody>";
	$slno=0;
	while($row = $result->fetch()){
		$slno=$slno+1;	
		$data .= "<tr><td>" . $slno ."</td>";
		$data .= "<td>" . $row['desg'] . "</td>";
		$data .= "<td>" . $row['mobileno'] . "</td></tr>";
	
	}
	$data .= "</tbody></table>";
																									
	}else{
	   $data .="<tr><td colspan='3'>No Record</td></tr>";
	}
	}
	echo $data;
	}


	// ----------------------------------------------------------------------------------------

if(isset($_POST['isse_code'])   && $_POST['isse_code']='isse_code' ){
require "config.php";
 
$sql=" SELECT id, desg  from issuer;";
if($result = $pdo->query($sql)){
	$data = "<option value='' disable> ----- Select One ------ </option>";
	 
				
	if($result->rowCount() > 0){
    
 
	while($row = $result->fetch()){
		 
		 
		$data .= "<option  value='". $row['id']."'>". $row['desg'] . "</option>";
		 
	
	}
	 
																									
	}else{
	   $data = "<option value=''> ----- No Data ------ </option>";
	}
	}
	echo $data;
	}
//------------------------------------------------------------------------------


if(isset($_POST['vno'])){

$vno = trim($_POST['vno']);

require "config.php";
 
$sql=" SELECT  hlp_vehicle.vno,issuer.desg, hlp_vehicle.wname, hlp_vehicle.issue_no, DATE_FORMAT(hlp_vehicle.isuue_date,'%d-%m-%Y') as isuue_date,hlp_vehicle.purpose,hlp_vehicle.validity
from    hlp_vehicle,issuer
where hlp_vehicle.issue_by=issuer.id  and upper(hlp_vehicle.vno) = upper('".$vno."');";


if($result = $pdo->query($sql)){
	$data = "<table class='table table-bordered table-striped'>
	<thead class='text-primary' >
		<tr>
			 
			<th colspan='2' class='text-center'>Detail Status</th>
			
			</tr>
	</thead>";
				
	if($result->rowCount() > 0){

    $data .= "<tbody>";
	 
	while($row = $result->fetch()){
		 
		$data .= "<tr><td>Vehicle # </td><td>" . $row['vno']  ."</td></tr>";
		$data .= "<tr><td>Issue By</td><td>" . $row['desg'] . "</td></tr>";
		$data .= "<tr><td>Issue To</td><td>" . $row['wname'] . "</td></tr>";
		$data .= "<tr><td>Issue #</td><td>" . $row['issue_no'] . "</td></tr>";
		$data .= "<tr><td>Issue Date</td><td>" . $row['isuue_date'] . "</td></tr>";
		$data .= "<tr><td>Purpose</td><td>" . $row['purpose'] . "</td></tr>";
   	    $data .= "<tr><td>Validity</td><td>" . $row['validity'] . "</td></tr>";
	
	}
	$data .= "</tbody></table>";
																									
	}else{
	   $data .="<tr><td colspan='2' >Not Registed for Pass</td></tr>";
	}
	}
	echo $data;
	}
	//-------------------------------------------------------------------------------------------------------------------


if(isset($_POST['ano'])){

$ano = trim($_POST['ano']);

require "config.php";

 
$sql=" SELECT  adhar_ref_fail.Aadhar_Number,adhar_ref_fail.adhar_reference_id 
from    adhar_ref_fail 
where adhar_ref_fail.Aadhar_Number = upper('".$ano."');";


if($result = $pdo->query($sql)){
	$data = "<table class='table table-bordered table-striped'>
	<hr>
	<thead class='text-primary' >
		<tr>
			 
			<th colspan='2' class='text-center'>Detail Status</th>
			
			</tr>
	</thead>";
				
	if($result->rowCount() > 0){

    $data .= "<tbody>";
	/* 
	while($row = $result->fetch()){
		 
		$data .= "<tr><td>Aadhar # </td><td>" . $row['Aadhar_Number']  ."</td></tr>";
		$data .= "<tr><td>Vault Reference ID</td><td>" . $row['adhar_reference_id'] . "</td></tr>";
	
	
	}

  */
	$data .= "</tbody></table>";
 																									
	}else{
	   $data .="<tr><td colspan='2' >Not Registed for Pass</td></tr><br>";
	}
	}

   //-----
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,"http://117.239.112.230/AadhaarVaultEncryption/rest/getRefFromAadhaar");
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));

		//  curl_setopt($ch, CURLOPT_POSTFIELDS, "{\"aadhaarNo\": \"".$ano."\", \"schemeId\":\"1\"}" );

		$adhar_array = array( 'aadhaarNo' => $ano, 'schemeId' => '1');
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($adhar_array ));

	
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

			$server_output = curl_exec ($ch);

			curl_close ($ch);

   //-----
     $data =$server_output;
     
    // echo $data;

     $json2 = json_encode(json_decode($data), JSON_PRETTY_PRINT); 
echo '<hr><pre>' . $json2 . '</pre>'; 

	
	//echo $data;
	}

/*

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL,"http://117.239.112.230/AadhaarVaultEncryption/rest/getRefFromAadhaar");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
curl_setopt($ch, CURLOPT_POSTFIELDS, "{\"aadhaarNo\": \"408684411776\", \"schemeId\":\"1\"}" );

// in real life you should use something like:
// curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(array( 'aadhaarNo' => $ano, 'schemeId' => '1')));

// receive server response ...
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

$server_output = curl_exec ($ch);

curl_close ($ch);


*/


	?>
