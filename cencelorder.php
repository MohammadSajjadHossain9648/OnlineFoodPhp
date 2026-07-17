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
     <title>Online Food Delivery </title>
    <link href="style.css" rel="stylesheet" type="text/css">
    
<style>

</style>
</head>

<body>
<div class="container">
    <div class="banner">
    <div class="menu">    
        <ul>  
            <li><a href="home.php">Home</a></li>
            <li><a href="CustomerOrder.php">Order</a></li>
            <li><a href="cencelorder.php">Cencel</a></li>
        </ul>
    </div>
        
<h2>" Welcome to Food lover Family "</h2>
    
        <br>
       <form action=""  method="post">
            <div class="form-group">
                  <label for="name">Full Name</label><br>
                 <input type="text" id="name" name="fullname" class="demo-input-box" placeholder="Full Name" required >
				 
            </div>
		      <br>
               <button style="background-color:#1ed760; text-decortion:none;" name="submit"><a href="home.php">Cencel Order</a></button>
           </form>
        
        </div>
    </div>
    
    <?php
 session_start();
 
if(isset($_POST['submit'])){
 $con = mysqli_connect('localhost','root','', 'onlinefood');
$res=mysqli_query($con,"select * from orderfood where $fullname='$_POST[fullname]'");
    
    if($row=mysqli_fetch_array($res))
    {
        mysqli_query($con,"delete * from orderfood values('$row[fullname]','$res[email]' ,'$_POST[mobile]' , '$_POST[food]','$_POST[quantity]')");
    }

	 

   
}
 
?>
</body>
</html>