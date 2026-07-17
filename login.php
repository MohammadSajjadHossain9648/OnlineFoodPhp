<!DOCTYPE html>
<html>
    <head>
        
        <title>Login & Registration</title>
 <meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link  rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
<link href="style.css" rel="stylesheet" type="text/css">

    
    </head>
<body>


    
    <div class="banner">
    <div class="menu">    
        <ul>  
            <li><a href="home.php">Home</a></li>
            <li><a href="signup.php">Sign Up</a></li>
            <li><a href="login.php">Log In </a></li>
        </ul>
    </div><br><br><br><br><br>
        
<div clss="container">
    <div class="login-box">
    <div class="row">
    <div class="form">
          <div class="form-head"><b>Login here</b></div><br>
           <form action="validation.php"  method="post">
            <div class="form-group">
                  <label>Username</label><br>
                 <input type="text" name="username" class="demo-input-box" placeholder="User Name" required>
            </div>
            <div class="form-group">
                <label>Password</label><br>
                 <input type="password" name="password" class="demo-input-box" required>
           </div>
               <button type="submit" class="submit"> Login</button>
           </form>
     </div>        
        
    </div>
    </div>
   </div> 
   </div>    
</body>
</html>
        
 