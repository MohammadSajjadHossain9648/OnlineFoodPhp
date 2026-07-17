<?php

session_start();
if(!isset($_SESSION['username'])){
	header('location:login.php');
	
}
?>
<!DOCKTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
     <title>Admin Page</title>
    <link href="style.css" rel="stylesheet" type="text/css">
    

</head>
    <body>
    <div class="container">
	<div class="banner">
    <div class="menu">    
        <ul>  
            <li><a href="orders.php">All Orders</a></li>
            <li><a href="cencelorder.php">Cencel Order</a></li>
            <li><a href="signup.php">Sign Up</a></li>
            <li><a href="logout.php">Logout </a></li>
        </ul>
    </div>

    <h2> Thank you " <?php echo $_SESSION['username'];?> " for Login</h2>

   </div>
</div>
    </body>
    
</html>
