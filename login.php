<html><html lang="en">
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
 margin:50px;
      }

.container  {
  background-color:transparent;
  backdrop-filter:blur(10px);
  box-shadow: 2px 2px 5px #add8e6;
  border: 1px solid #add8e6;
  padding: 20px;
  margin: 30px auto;

  border-radius: 8px;
   width: 400px;
        height:200px;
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
            text-align:center;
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
        input[type="text"],
    input[type="password"] {
        width: 80%;
        padding: 12px 20px;
        margin: 8px 0;
        border:none;
        outline:none;
        border-bottom:2px solid black;
        background:transparent;
        text-decoration:none;
        outline:none;
    }

    input[type="submit"] {
        font-size: 14px;
        padding: 10px 20px;
        cursor: pointer;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 5px;
      
    }

.links{
 font size:12px;
}
       
    </style>
</head>
<body>
          
<div class="additional-content">

           <h2>Welcome To<br>Travel Planner<br></h2><br><br>

</div>
          
           <div class="container">
                 <h3>Signin</h3><br>
  <form action="login.php" method="post" align="center">        
         <input type="text" id="username" name="Username" maxlength="20" placeholder="Type your name:"
             required>

         <input type="password" id="password" name="Password" placeholder="Password" required><br><br>

         <input type="submit" name="submit" value="Signin" required>
  <div class="links">
Dont's have Account?<a href="register.php">Signup</a>
</div>
     </form>
</div>
</body>
</html>

<?php
        $svr = "localhost";
        $usr = "root";
        $pwd = "";
        $db = "login";

        $cn = mysqli_connect($svr,$usr,$pwd,$db);

        if ($cn) 
        {
            if(isset($_POST['submit'])) 
            {
                $Username = $_POST['Username'];
                $Password = $_POST['Password'];

                $sql = "insert into signin values ('$Username', '$Password')";         
                mysqli_query($cn,$sql);
               header("Location:home.php");
                echo"Registration successful";
               mysqli_close($cn);
          }
           
}
 ?>
</body>
</html>           


