<?php
// Initialize the session
session_start();
 
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style type="text/css">
        body{ font: 14px sans-serif; text-align: center; }
    </style>
</head>
<body>
    <div class="page-header">
        <h1>The Vehicle No.: <b><?php echo htmlspecialchars($_SESSION["vno"]); ?></b> Added</h1>
    </div>
    <p>
        <a href="addPass.php" class="btn btn-warning">Add More Pass </a>
        <a href="delPass.php?vnum=<?php echo $_SESSION["vno"];?>" class="btn btn-danger">Delete this Vehicle: <?php echo htmlspecialchars($_SESSION["vno"]); ?></a>
        
    </p>
</body>
</html>