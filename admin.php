<html>
<head>
    <title>Admin Travel Planner</title>
    <style>
         body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
              background-image:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)),url('goa.jpg');
            background-size: cover;
         }
 .container {
  
  background-color:transparent;
  backdrop-filter:blur(10px);
  box-shadow: 2px 2px 5px #add8e6;
  border: 1px solid #add8e6;
  padding: 20px;
  margin: 30px auto;

  border-radius: 8px;
   width:550px;
        height:300px;
         text-align:center;   
         }    
               
 h1{
        margin 2px;
 text-align: center;
color:fff;

         }
  header {
           font-family: Arial, sans-serif;
         font-size:20px;
         color:fff;
          padding:30px;
          text-align: center;
         
         }
               
 h1{
        margin 2px;
 text-align: center;
  

         }
         nav{
        font-family:Bell TC,sans,serif;
        background-color:#1D1A39;
        color:#f7f7f7;
   
        text-align: center;
        }
        nav a {
           color:#fff;
          text-decoration:none;
         padding: 10px 20px;
         margin: 0 5px;
        border-redius: 5px;
       transition background-color 0.3s ease;
         }
      nav a:hovar {
        background-color:#555;
        }
 section {
       font-family:Arial,sans-serif;
      margin:10px;
      padding:10px;
      background-color: #f4f4f4;
       text-align: center;
      padding:20px;
        }
.textbox {
text-align:center;
}
     
  input[type="text"] 
          input[type="password"] 
         {
        width:100%;
       padding:10px;
      margin-bottom:15px;
      border:1px solid #ccc;
     border-radius:4px;
box-sizing:border-box;
}

input[type="submit"]
    width:100%;
       padding:14px 20px;
margin:8px 0;
background-color:#007bff;
color:white;
border:none;
border-radius:4px;
cursor:pointer;
}
.error{
color:red;
font-size:0.9em;
margin-top:5px;
}
</style>
</head>
<body>
<header>
<h1>Admin-Travel Planner</h1>
</header>
<nav>
 <a href="home.php">Home</a>
  <a href="packages.php">Tour Packages</a>
  <a href="tour.php">Tour</a>
  <a href="booking.php">Booking</a>
 <a href="admin.php" title="Admin Login">Admin Login</a><br><br></nav>
<br><br>
<div class="container"><br>
<form action="admin.php" method="post">
<input type="text"   placeholder="Username" name="username"  required><br>
<input type="text"   placeholder="password" name="password"  required><br>
<div class="btn">
<input type="submit" vlaue="Signin" name="submit">
</div>
</form>
<p><a href="forgot_password.php">Forger Password?</a></p>
<div class="error">
</div>
</div>
</html>
<html>
<?php
$svr="localhost";
$usr="root";
$pwd="";
$db="admin";
$cn=mysqli_connect($svr,$usr,$pwd,$db);
if($cn)
{
	if(isset($_POST['submit']))
          {
	$username =$_POST['username'];
	$password =$_POST['password'];

	$sql="insert into adminlogin values('$username','$password')";
 	mysqli_query($cn,$sql);
               header("Location:atour.php");
             echo"registration successful";
             mysqli_close($cn);
}
}
                

?>
</body>
</html>

