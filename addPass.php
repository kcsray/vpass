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
$input_vno = trim($_POST["vno"]);
$input_wname = trim($_POST["wname"]);
$input_issue_by = trim($_POST["issue_by"]);
$input_issue_no = trim($_POST["issue_no"]);
$input_issue_dt = trim($_POST["issue_dt"]);
$input_validity = trim($_POST["validity"]);
$input_purpose = trim($_POST["purpose"]);
//echo date("Y-m-d", strtotime($input_issue_dt));
//exit();
if(empty($input_vno) || empty($input_wname )  || empty($input_issue_by) || empty($input_issue_no ) || empty($input_issue_dt) || empty($input_validity ) || empty($input_purpose) ){
// Destroy the session.
session_destroy();
header("location: verror.php");
exit();
}else{
require_once "config.php";
// Prepare an insert statement
$sql = "INSERT INTO hlp_vehicle(vno,wname,issue_by,issue_no,isuue_date,validity,purpose)
VALUES (upper(:vno),:wname,:issue_by,:issue_no,:issue_dt,:validity,:purpose)";
if($stmt = $pdo->prepare($sql)){
// Bind variables to the prepared statement as parameters
$stmt->bindParam(":vno", $input_vno, PDO::PARAM_STR);
$stmt->bindParam(":wname", $input_wname, PDO::PARAM_STR);
$stmt->bindParam(":issue_by", $input_issue_by, PDO::PARAM_INT);
$stmt->bindParam(":issue_no", $input_issue_no, PDO::PARAM_STR);
$stmt->bindParam(":issue_dt",$input_issue_dt , PDO::PARAM_STR);
$stmt->bindParam(":validity", $input_validity, PDO::PARAM_STR);
$stmt->bindParam(":purpose", $input_purpose, PDO::PARAM_STR);

// Set parameters
// Attempt to execute the prepared statement
if($stmt->execute()){
// Records created successfully. Redirect to landing page
$_SESSION["vno"] = $input_vno;
header("location: welcome_Vpass.php");
exit();
} else{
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
    width: 576px;
    margin: 0 auto;
    }
    </style>
    <title>Add Pass Vehicle Pass</title>
    
  </head>
  <body>
    <div class="wrapper">
      <div class="page-header">
        <h5 class="text-info text-center">Registration Form for </h5>
        <h6  class="text-danger text-center"> Vehicle Pass </h6>
      </div>
      <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"  method="post" class="needs-validation" novalidate>
        <div class="form-group">
          
          <label for="vno">Vehicle No:</label>
          <input type="text" class="form-control" id="vno" placeholder="Vehicle No. like OD01A5541 format no spce" name="vno" pattern="[a-zA-Z]{2}[0-9]{1}[0-9a-zA-Z]{6,}"   onkeypress="return pulsar(event,this)"      onblur="myFunction()"   required>
          <div class="invalid-feedback">Please fill out this field.</div>
          
        </div>
        <div class="form-group">
          <label for="wname">Issue To:</label>
          <input type="text" class="form-control" id="wname" placeholder="Name of whom to issue" name="wname" pattern="[a-zA-Z\-. ]*"  required>
          <div class="invalid-feedback">Please fill out this field.</div>
        </div>
        <div class="form-group">
          <label for="issue_by">Issued by:(If not exit then Click button [Add New Issue Authority] below</label>
          <select class="form-control" id="issue_by" name="issue_by" required>
          </select>
        </div>
        
        <div class="form-group">
          <label for="issue_no">Issue No:</label>
          <input type="text" class="form-control" id="issue_no" placeholder="Issue No" name="issue_no" pattern="[0-9a-zA-Z]*" required>
          <div class="invalid-feedback">Please fill out this field with vadid Data</div>
        </div>
        <div class="form-group">
          <label for="issue_dt">Issue Date:</label>
          <input  id ="issue_dt"  name="issue_dt" type="date" data-date="" data-date-format="DD MMMM YYYY" value="2020-04-15" required >
          <div class="invalid-feedback">Please fill out this field with vadid Data</div>
        </div>
        <div class="form-group">
          <label for="validity">Validity</label>
          <textarea class="form-control rounded-0"   name="validity" id="validity"  placeholder="Validity"  rows="2" maxlength="250" value="getDate()" required></textarea>
          
        </div>
        <div class="form-group">
          <label for="purpose">Purpose</label>
          <textarea class="form-control rounded-0"   name="purpose" id="purpose"  placeholder="Purpose"  rows="2" maxlength="250" required></textarea>
          
        </div>
        
        <button type="submit" class="btn btn-primary">Submit</button>
        <a href="addPass.php" class="btn btn-warning btn-outline-danger pull-right"> Cancel </a>
        
      </form>
      <br>
      <p>
        <a href="issuer.php" class="btn btn-info">Add new Issue Authority</a>
        <a href="logout.php" class="btn btn-danger pull-right">Sign Out</a>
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
    var isse_code='isse_code';
    
    $.ajax({
    url:"getdata.php",
    type:'POST',
    data:{isse_code:isse_code},
    success:function(data,status){
    $('#issue_by').html(data);
    }
    });
    });
    //
    function myFunction() {
    var x = document.getElementById("vno");
    x.value = x.value.toUpperCase();
    }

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

function getDate(){
 var todaydate = new Date();
 var day = todaydate.getDate();
 var month = todaydate.getMonth() + 1;
 var year = todaydate.getFullYear();
 var datestring = year + "/" + month + "/" + day;
 return datestring;
}
 
    //---------
    </script>
  </body>
</html>