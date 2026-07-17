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
<?php 
   $fullnameErr= $usernameErr = $emailErr = $mobileErr = $passwordErr = "";
   $fullname = $username = $email = $mobile = $password = "";
   
   
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (empty($_POST["fullname"])) {
    $fullnameErr = "Full Name is required";
  } else {
    $fullname = test_input($_POST["fullname"]);
    // check if name only contains letters and whitespace
    if (!preg_match("/^([a-zA-Z ]{3})*$/",$fullname)) {
      $fullnameErr = "Only letters and white space allowed";
    }
  }
 if (empty($_POST["username"])) {
    $usernameErr = "User Name is required";
  } else {
    $username = test_input($_POST["username"]);
    // check if name only contains letters and whitespace
    if (!preg_match("/^([a-zA-Z ]{3})*$/",$username)) {
      $usernameErr = "Only letters and white space allowed";
    }
  }
  
  if (empty($_POST["email"])) {
    $emailErr = "Email is required";
  } else {
    $email = test_input($_POST["email"]);
    // check if e-mail address is well-formed
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $emailErr = "Invalid email format";
    }
  }
    
  if (empty($_POST["mobile"])) {
    $mobileErr = "Mobile number is required ";
  } else {
    $mobile = test_input($_POST["mobile"]);
    // check if URL address syntax is valid
    if (!preg_match("/^\([0-9]{11})$/",$mobile)) {
      $mobileErr = "Invalid Mobile Number";
    }    
  }
  
if (empty($_POST["password"])) {
    $passwordErr = "Password is required ";
  } else {
    $password = test_input($_POST["Password"]);
    // at least one number, one lowercase and one uppercase letter
    // at least six characters
    if (!preg_match("/(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}$/",$password)) {
      $passwordErr = "error";
    }    
  }

}
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

?>

    
<div class="banner">
    <div class="menu">    
        <ul>  
            <li><a href="adminhome.php">Home</a></li>
            <li><a href="signup.php">Sign Up</a></li>
            <li><a href="login.php">Log In </a></li>
        </ul>
    </div><br><br><br><br><br>
        
<div clss="container">
    <div class="login-box">
    <div class="row">
    
    <div class="form">
         <div class="form-head"><b>Registration here</b></div><br>
		 <form action="registration.php"  method="post">
            <div class="form-group">
                  <label>Full Name</label><br>
                 <input type="text" name="fullname" class="demo-input-box" placeholder="Full Name" required >
				 <span class="error">* <?php echo $fullnameErr;?></span>
            </div>
			<div class="form-group">
                  <label>Username</label><br>
                 <input type="text" name="username" class="demo-input-box" placeholder="User Name" required >
				<span class="error">* <?php echo $usernameErr;?></span>
			</div>
			<div class="form-group">
                  <label>Email Address</label><br>
                 <input type="email" name="email" class="demo-input-box" placeholder="Email" required >
				<span class="error">* <?php echo $emailErr;?></span>
			</div>	
			<div class="form-group">
                  <label>Mobile</label><br>
   				<input type="text" name="mobile" class="demo-input-box" placeholder="+880 or 01 " required >
				<span class="error">* <?php echo $mobileErr;?></span>
			</div>			
            <div class="form-group">
                <label>Password</label><br>
                 <input type="password" name="password" class="demo-input-box" required  >
				<span class="error">* <?php echo $passwordErr;?></span>
		   </div>
		   <div class="terms">
                    <input type="checkbox" name="terms"> I accept terms
                    and conditions
                </div><br>
               <button type="submit" class="submit"> Register</button>
           </form>
           
    </div>
      
        
    </div>
    </div>
   </div> 
   </div> 

</body>
</html>
        
 