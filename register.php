<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Planner Registration</title>
    <style>
      {
              
            margin: 0;
            padding: 0;
            
          border-style:double;
               border-redius:5px;
 }
        
body {
        
             font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)),url('sikkim (1).jpg'); 
            background-size: cover;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            display: flex;
            justify-content:center;
            align-items: center;
         }
           
 
        
.additional-content h2
            {
           text-align:center;
           font-align:center;
          color: #fffdd0;
          font-size: 500%;
          font-family: "Viner Hand ITC",san- serif;
          margin:50px;
          }

.container 
 {
  background-color:transparent;
  backdrop-filter:blur(10px);
  box-shadow: 2px 2px 5px #add8e6;
  border: 1px solid #add8e6;
  padding: 20px;
  margin: 30px auto;
  max-width: 600px;
  border-radius: 8px;
       }

  h3{
            font-family: "Viner Hand ITC",san- serif;
            text-align:center;
            display: block;
            font-weight: bold;
            color: #fff;
            font-size: 24px;
           margin-bottom: 10px;

}

        .form-group 
           {
            margin-bottom:10px;
            font-size:20px;
            text-align:left;
            font-family: "Viner Hand ITC",san- serif;
            font-weight: bold;
            max-width: 500px;
            background-color:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)); 
            text-transform: capitalize;
            text-decoration: outset;
            color:#fff;
         

    
        }

       
 display: block;
            font-weight: bold;
            margin-bottom: 5px;
            
        }
        .form-group input
        {
               width:300px; 
      padding: 5px;

     
        margin-bottom: 20px;     
         border-radius: 10px;
        
        }
        .form-group button 
        {
           
            text-align:center;
            margin:10px;
            padding: 10px 10px;
             border: none;
             color: #fff;
            font-size: 16px;
            cursor: pointer;
            border-radius: 7px;
            }
     .form-group button:hover
         {
            opacity: 0.5;
            transition:0.04s;
        }
.links{
font-size:20px;
}
    </style>
</head>
<body>
<div class="additional-content">

           <h2>Welcome To<br>Travel Planner<br></h2><br><br>
</div>
 <div class="container">
                 <h3>Register Here</h3><br>
        <form action="register.php" name="frm" method="post">
            <div class="form-group">
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>            
            <div class="form-group">
               <input type="submit" name="submit" value="Register">
           <div class="links">
          dont have account?<a href="login.php">signin</a> </div>
        </form>
    </div>


<?php
    $svr="localhost";
	$usr="root";
	$pwd="";
	$db="sybca";
        $cn=mysqli_connect($svr,$usr,$pwd,$db);
if ($cn) 
{
    
	if (isset($_POST['submit'])) 
	{
    
    	$fullname = $_POST['fullname'];
    	$email = $_POST['email'];
    	$password = $_POST['password']; 
  
       $sql= "insert into regi values('$fullname', '$email', '$password')";
      mysqli_query($cn,$sql);
     header("Location:home.php");
                echo"Registration successful";
               mysqli_close($cn);
          }
           
}
 ?>
</body>
</html>
