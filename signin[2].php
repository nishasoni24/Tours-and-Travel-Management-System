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
           
 
        
.additional-content h2{
            text-align:center;
            font-align:center;
                 color: #fffdd0;
   
  font-size: 500%;
  font-family: "Viner Hand ITC",san- serif;
      }
.container  {
  background-color:#add8e6;
    box-shadow: 2px 2px 5px #add8e6;

       border: 1px solid #add8e6;

    padding: 20px;
    margin: 20px auto;
    max-width: 500px;
    border-radius: 8px;
       }

  h3{
      font-family: "Viner Hand ITC",san- serif;
      text-align:center;

        display: block;
            font-weight: bold;
            
         color: #333;
    font-size: 24px;
    margin-bottom: 10px;

}

        .form-group {
            margin-bottom:10px;
           font-size:20px;
                 text-align:center;
             font-family: "Viner Hand ITC",san- serif;

          font-weight: bold;
          max-width: 500px;
            background-color:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)); 
            
            
             text-transform: capitalize;
            text-decoration: outset;

        }

       
 display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .form-group input {
           width: 100%;
        padding: 8px;
        margin-bottom: 16px;
        border: 1px solid #ccc;
        border-radius: 4px;
 
        }
        .form-group button {
            margin:5px;
            padding: 10px 10px;
            background-color: #007bff;
            border: none;
            background: #444;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            border-radius: 7px;
            
    
 } .form-group button:hover {
        
             opacity: 0.5;
            transition:0.04s;
        }
.error_msg {
        color:red;
        padding:10px 19px;
       margin:30px;
    </style>
</head><body>
          
<div class="additional-content">

           <h2>Welcome To<br>Travel Planner<br></h2><br><br>

</div>

          
           <div class="container">
                 <h3>Register Here</h3><br>
         <form action="signin[2].php" name="frm" method="post">
            <div class="form-group">
                <label for="Fullname">Full Name:</label>
                <input type="text" id="Fullname" name="fullname" placeholder="your fullname"required>
            </div>
            <div class="form-group">
                <label for="Email">Email:</label>
                <input type="email" id="Email" name="email" placeholder="your email" required>
            </div>
            <div class="form-group">
                <label for="Password">Password:</label>
                <input type="password" id="Password" name="password"  placeholder="Your Password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password:</label>
                <input type="password" id="confirm_password" name="confirm_password"  placeholder="Your confirm Password" required>
            </div>
            <div class="form-group">
               <input type="submit" name="submit" value="Register">
            </div>
        </form>
    </div>

<?php
   	 $svr="localhost";
	$usr="root";
	$pwd="";
	$db="register";
	$cn=mysqli_connect($svr,$usr,$pwd,$db);
	if ($cn) 
	{
    
	if (isset($_POST['submit'])) 
	{
    
    	$fullname = $_POST['fullname'];
    	$email = $_POST['email'];
    	$password = $_POST['password']; 
   	
    	$qry = "insert into user values('$fullname', '$email', '$password')";
             
    	 mysqli_query($cn, $qry) 
	  $qry ="select * from users";	
            Header("Location:home.php");
		mysqli_close($cn);
   		} 
		else 	
		{
        		echo "NOT CONNECTED " ;
    		}
	}
}

?>
</body>
</html>
