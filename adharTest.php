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

	<input type="text" class="form-control" id="ano" placeholder="AadharNo like  999988880000" name="ano"    required>
			<div class="invalid-feedback">Please give valid AadharNo number.</div>
			
			<br>
			<button type="submit" class="btn btn-primary" onclick="show_vehicle()">Search</button>
	 
		<div id="search_result"></div>
	</div>
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

	<script type="text/javascript">
	function show_vehicle(){
     var ano=$('#ano').val();		
	 
	$.ajax({
	url:"getdata.php",
	type:'POST',
	data:{ano:ano},
	success:function(data,status){
	$('#search_result').html(data);
	}
	});
	
	}
	//

	</script>
</body>
</html>