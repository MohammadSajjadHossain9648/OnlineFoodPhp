<?php
 session_start();
 header('location:login.php');
 
 $con = mysqli_connect('localhost','root','');
 
 mysqli_select_db($con, 'onlinefood');
 $fullname = $_POST['fullname'];
 $username = $_POST['username'];
 $email = $_POST['email'];
 $mobile = $_POST['mobile'];
 $password = $_POST['password'];
 $s = " select * from signup where username = '$username'";
 
 $result= mysqli_query($con, $s);
 $num = mysqli_num_rows($result);
 
 if($num == 1){
	 echo" Username Already Taken";
	 
 }else{
	 $reg= "insert into signup (fullname,username,email,mobile,password) values ('$fullname' ,'$username' ,'$email' ,'$mobile' , '$password')";
	 mysqli_query($con, $reg);
	 echo"Registration Successful";
	 
 }
 
 


?>