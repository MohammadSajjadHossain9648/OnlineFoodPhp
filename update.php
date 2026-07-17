<?php
$conn = mysqli_connect("localhost", "root", "", "onlinefood");
// Check connection
if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}
$sql = "UPDATE orderfood SET username='$_POST[username]' email='$_POST[email]' mobile ='$_POST[mobile ]',password='$_POST[password]' WHERE fullname='$_POST[fullname]'";
//$result = $conn->query($sql);
if(mysqli_query($conn,$sql))
	header("refresh:1; url=orders.php");
else
	echo" not Update";

?>