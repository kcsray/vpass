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
		<title>Serarch Vehicle</title>
	</head>
	<body>
		<div class="wrapper">
		<br>

	<input type="text" class="form-control" id="vno" placeholder="Vehicle No. like OD01A5541  no spce" name="vno"    onkeypress="return pulsar(event,this)" required>
			<div class="invalid-feedback">Please give valid vehicle number.</div>
			
			<br>
			<button type="submit" class="btn btn-primary" onclick="show_vehicle()">Search</button>
	 
		<div id="search_result"></div>
	</div>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

	<script type="text/javascript">
	function show_vehicle(){
     var vno=$('#vno').val();		
	 
	$.ajax({
	url:"getdata.php",
	type:'POST',
	data:{vno:vno},
	success:function(data,status){
	$('#search_result').html(data);
	}
	});
	
	}
	//
	//------------

function pulsar(e,obj) {
  tecla = (document.all) ? e.keyCode : e.which;
  //alert(tecla);
  if (tecla!="8" && tecla!="0"){
    obj.value += String.fromCharCode(tecla).toUpperCase();
    return false;
  }else{
    return true;
  }
}
    //------------
	</script>
</body>
</html>