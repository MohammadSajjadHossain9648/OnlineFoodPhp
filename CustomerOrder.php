<!DOCTYPE html>
<html>
    <head>
        
  <title>Login & Registration</title>
 <meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link  rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
<link href="style.css" rel="stylesheet" type="text/css">


<style>
.error {color: #FF0000;}
</style>
    
</head>
<body>
    
<div class="banner">
    <div class="menu">    
        <ul>  
            <li><a href="home.php">Home</a></li>
            <li><a href="CustomerOrder.php">Order</a></li>
            <li><a href="cencelorder.php">Cencel</a></li>
        </ul>
    </div><br><br><br><br><br>
        
<div clss="container">
    <div class="login-box">
    <div class="row">
    
    <div class="form">
         <div class="form-head"><b>Order here</b></div><br>
		 <form action=""  method="post">
            <div class="form-group">
                  <label for="name">Full Name</label><br>
                 <input type="text" id="name" name="fullname" class="demo-input-box" placeholder="Full Name" required >
				 
            </div>
			
			<div class="form-group">
                  <label for="em">Email Address</label><br>
                 <input type="email" id="em" name="email" class="demo-input-box" placeholder="Email" required >
				
			</div>	
			<div class="form-group">
                  <label for="mo">Mobile</label><br>
   				<input type="text" id="mo" name="mobile" class="demo-input-box" placeholder="+880 or 01 " required >
				
			</div>			
            <div class="form-group">
                <label for="fo">Food Item</label><br>
                 <input type="text" id="fo" name="food" class="demo-input-box" required  >
				
		   </div>
            <div class="form-group">
                <label for="qu">Quantity</label><br>
                 <input type="number" id="qu" name="quantity" class="demo-input-box" required  >
				
		   </div>
		  <br>
               <button type="submit" name="submit" class="submit"> Confirm Order</button>
           </form>
           
    </div>
    </div>
    </div>
   </div> 
   </div> 

    <?php
 session_start();
 
if(isset($_POST['submit'])){
 $con = mysqli_connect('localhost','root','');
 
 mysqli_select_db($con, 'onlinefood');
mysqli_query($con,"insert into orderfood values('$_POST[fullname]','$_POST[email]' ,'$_POST[mobile]' , '$_POST[food]','$_POST[quantity]')");
	 

   
}
 
?>

</body>
</html>
        
 