<?php
// Initialize the session
session_start();
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
   $_SESSION["pfile"] = htmlspecialchars($_SERVER["PHP_SELF"]);
   header("location: login.php");
    exit;
}
if($_SERVER["REQUEST_METHOD"] == "POST"){
  $input_iname = trim($_POST["iname"]);
  $input_mobileno = trim($_POST["mobileno"]);




 
if(empty($input_iname) || empty($input_mobileno )){
  session_destroy();
      header("location: verror.php");
    exit();
  }else{
  require_once "config.php";
// Prepare an insert statement
$sql = "INSERT INTO issuer(desg,mobileno)
        VALUES (:iname, :mobileno)";
if($stmt = $pdo->prepare($sql)){
// Bind variables to the prepared statement as parameters
$stmt->bindParam(":iname", $input_iname);
$stmt->bindParam(":mobileno", $input_mobileno);

// Set parameters
// Attempt to execute the prepared statement
if($stmt->execute()){
// Records created successfully. Redirect to landing page
$_SESSION["iname"] = $input_iname;
// header("location: welcome_volunteer.php");
  
 //exit();
} else{
  session_destroy();
echo "Something went wrong. Please try again later.";
}
}
// Close statement
unset($stmt);
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	 
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
   <style type="text/css">
    .wrapper{
    width: 550px;
    margin: 0 auto;
    }
    </style>
	<title>Add Pass Issueing Autherities</title>
	
</head>
<body>
	<div class="wrapper">
                <div class="page-header">
              <h5 class="text-success text-center" >Registration Form For</h5>
              <h6 class="text-info text-center"> Vehicle Pass Issuing Authories</h6> 
            </div>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"  method="post" class="needs-validation" novalidate>
  <div class="form-group">
    <label for="iname">Issuer Designation:</label>
    <input type="text" class="form-control" id="iname" placeholder="Designation of Pass isuing Authority" name="iname" pattern="[a-zA-Z\-. ]*" onkeypress="return pulsar(event,this)"  required>
    <div class="invalid-feedback">Please fill out this field.</div>
  </div>
  <div class="form-group">
    <label for="mobileno">Mobile No:</label>
    <input type="text" class="form-control" id="mobileno" placeholder="10 digit Mobile No" name="mobileno" pattern="[1-9]{1}[0-9]{9}" required>
    <div class="invalid-feedback">Please fill out this field with vadid Data</div>
  </div>
  
  <button type="submit" class="btn btn-primary">Submit</button>

  <a href="issuer.php" class="btn btn-warning"> Cancel </a>
</form>
<br>
<p><a href="addPass.php" class="btn btn-success"> Add Vehicle Pass </a>
<a href="logout.php" class="btn btn-danger">Logout</a>
</p>
<div id="issuerList"></div>
</div>	

	
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>	
  <script type="text/javascript">
// Disable form submissions if there are invalid fields


(function() {
  'use strict';
  window.addEventListener('load', function() {
    // Get the forms we want to add validation styles to
    var forms = document.getElementsByClassName('needs-validation');
    // Loop over them and prevent submission
    var validation = Array.prototype.filter.call(forms, function(form) {
      form.addEventListener('submit', function(event) {
        if (form.checkValidity() === false) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  }, false);
})();

//
$(document).ready(function(){
   var icode='icode';
        $.ajax({
          url:"getdata.php",
          type:'POST',
          data:{icode:icode},
          success:function(data,status){
            $('#issuerList').html(data);
          }
        });

});
//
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
</script>
</body>
</html>