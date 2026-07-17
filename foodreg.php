<?php
 session_start();
 
if(isset($_POST['submit'])){
 $con = mysqli_connect('localhost','root','');
 
 mysqli_select_db($con, 'onlinefood');
mysqli_query("insert into orderfood values ('$_POST['fullname']','$_POST['email']' ,'$_POST['mobile']' , '$_POST['food']','$_POST['quantity']')");
	 

   
}
 
?>