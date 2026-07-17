<!DOCKTYPE html>
<?php

session_start();
if(!isset($_SESSION['username'])){
	header('location:login.php');
	
}
?>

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
            <li><a href="home.php">All Orders</a></li>
            <li><a href="cencelorder.php">Cencel Order</a></li>
            <li><a href="logout.php">Logout </a></li>
        </ul>
    </div>

 <h2> Thank you " <?php echo $_SESSION['username'];?>" for Login</h2>
 </div>
</div>
        <br><br>
<?php
	$conn = mysqli_connect("localhost", "root", "", "onlinefood");
	// Check connection
	$sql =mysqli_query($conn,"SELECT * FROM orderfood");
	   echo "<table>";
        echo "<tr>";
            echo "<th>fullname &nbsp&nbsp&nbsp&nbsp&nbsp</th>";
            echo "<th>email &nbsp&nbsp&nbsp&nbsp&nbsp</th>";
            echo "<th>mobile &nbsp&nbsp&nbsp&nbsp&nbsp</th>";
            echo "<th>food &nbsp&nbsp&nbsp&nbsp&nbsp</th>";
            echo "<th>quantity &nbsp&nbsp&nbsp&nbsp&nbsp</th>";
        echo "</tr>";
		while($row = mysqli_fetch_array($sql)) {
			echo "<tr>";
			echo "<td>".$row['fullname']."&nbsp&nbsp&nbsp&nbsp&nbsp</td>";
			echo "<td>".$row['email']."&nbsp&nbsp&nbsp&nbsp&nbsp</td>";
			echo "<td>".$row['mobile']."&nbsp&nbsp&nbsp&nbsp&nbsp</td>";
			echo "<td>".$row['food']."&nbsp&nbsp&nbsp&nbsp&nbsp</td>";
			echo "<td>".$row['quantity']."&nbsp&nbsp&nbsp&nbsp&nbsp</td>";
			echo "</tr>";
		}
        echo "</table>";
?>
        
</body>
</html>