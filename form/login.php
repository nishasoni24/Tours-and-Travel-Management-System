<html>

<head>
    <title>Bus Ticket Booking Login</title>
    <style type="text/css">
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
            box-shadow: 0 0 20px 5px rgba(0,0,0,.2);
            box-align:middle;
            backdrop-filter: blur(10px);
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
            width: 19vw;
            text-transform: capitalize;
            text-decoration: solid;
            font-weight:bolder;
        
        }

        button:hover{
            background-color: #141575;
        }
        #a{
            color:blue;
        }
    </style>
</head>

<body Background="OIP.jpg">
    <div class="container" align="center">
        <h2><b><big>Bus Checking<sup>&reg;</sup></big></b></h2>
        <form name="frm" action="login.php" method="post" align="center">
           
            <input type="text" id="username" name="username" maxlength="20" placeholder="Type your name:"
                required>
            
            <input type="text" id="email" name="email" maxlength="20" placeholder="@gmail.com" required>


            <input type="password" id="password" name="password" placeholder="Password" required><br><br>

            <input type="submit" name="submit" value="Sign in">
        </form>
    </div>
    <?php
	    $svr="localhost";
	    $usr="root";
	    $pwd="";
	    $db="Bus Ticketing";
	    $cn=mysqli_connect($svr,$usr,$pwd,$db);
	    if(isset($_POST['submit']))
	    {
	    	$name=$_POST['username'];
	    	$email=$_POST['email'];
	    	$password=$_POST['password'];
		
	    	$insert="insert into user values('$name','$email','$password')";
	    	$qry1=mysqli_query($cn,$insert);
			
			if (isset($_POST["submit"])) 
			{
                header("location:home.php");
			}
			
		}
    ?>
    </body>
</html>
</body>

</html>