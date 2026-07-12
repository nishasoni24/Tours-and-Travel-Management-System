<html>
<head>
  
    <title>Travel Planner</title>
    <style>
      body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)),url('goa.jpg');
            background-size: cover;
          }
        .container {
         background-color:transparent;;
         backdrop-filter:bulr(10px);
        box-shadow:2x 2px 5px #add8e6;
        border: 1px solid #add8e6;
        max-width:1200px;
       margin: 30px auto;
         padding: 20px;
       text-algin:center;
       border-radius:8px;
      
         }
         header {
           font-family: Arial, sans-serif;
         font-size: 20px;
         color:#fff;
          padding:20px;
          text-align: center;
         }
        h1{
        margin 0;
       text-align:center;
         }
         nav{
        font-family:Bell TC,sans,serif;
        background-color:#1D1A39;
        color:#f7f7f7;
        padding:10px;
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
          input[type="Password"] 
         {
        width:80%;
       padding:12px 20px;
      margin:8px 0;
      border:none;
     outline:none;
     border-bottom:2px solid black;
    background:transparent;
    text-decoration:none;
     outline:none;
     text-align: center;
}
input[type="submit"]
font-size:14px;
    width:20vw;
       padding:10px 20px;
cursor:pointer;
background-color:#007bff;
color:white;
border:none;
border-radius:5px;
text-transform:capitalize;
text-decoration:solid;
text-algin:center;
}
select{
width:20%;
padding:12px 20px;
margin:8px 0;
border:dashed solid;
outline:none;
background:transparent;
text-decoration:none;
outline:none;
text-align: center;
}
option{
width:20%;
padding:12px 20px;
margin:8px 0;
border:dashed solid;
outline:none;
background:transparent;
text-decoration:none;
outline:none;
font-size:20px;
text-align: center;
}
    
    </style>
    </head>
    <body>
    <header>
         
        <h1>Travel Planner</h1>
       </header>
   <nav>
   <a href="home.php">Home</a>
  <a href="packages.php"> Tour Packages</a>
  <a href="Tour.php">Tour</a>
  <a href="booking.php">Booking</a>
 <a href="admin.php" title="Admin Login">Admin Login</a></nav><br><br>
<h1>Booking</h1>
<div class="container">
    <form method="POST" action="booking.php" name="form">
    <div class="textbox">
    <input type="text"  placeholder="First Name" name="ffirst"   required><br>
     <input type="text"  placeholder="LastName" name="flast"required><br>
  <input type="text"  placeholder="Email" name="femail"><br>
  <input type="text"  placeholder="city" name="city"  required><br>
     <input type="text"  placeholder="enter your number" name="fphone"   required><br>

<div class="select">
<select id="package" name="package">
<option value="pacakge1">Package1- Manali</option>
<option value="pacakge2">Package2- Maharashtra/option>
<option value="pacakge3">Package3- Goa</option>
<option value="pacakge4">Package4- Udaipur</option>
</select></div>
<br>
<div class="button">
<input name="submit" value="submit" type="submit">
</div>
</body>
</html>
<html>
<body>
<?php
$svr="localhost";
$usr="root";
$pwd="";
$db="booking";
$cn=mysqli_connect($svr,$usr,$pwd,$db);
if($cn)
{
if(isset($_POST['submit']))
         {
$ffirst =$_POST['ffirst'];
$flast =$_POST['flast'];
$femail =$_POST['femail'];
$city =$_POST['city'];
$fphone =$_POST['fphone'];
$package=$_POST['package'];
$sql="insert into book values('$ffirst','$flast','$femail','$city','$fphone' ,'$package')";
             mysqli_query($cn, $sql);
               header("Location:admin.php");
                  echo"booking successful";
              mysqli_close($cn);
        }

}
   

?>
</body>
</html>
		


