<html>
<head>

       <title>Travel Planner Registration</title>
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
        box-shadow:20x 2px 5px #add8e6;
        border: 1px solid #add8e6;
         margin: 30px auto;
         padding: 20px;
       text-algin:center;
       border-radius:8px;
       width:550px;
       height:300px;
        text-align:center;
    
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
      margin: 0;
      padding: 0;  
       background-color:#f4f4f4;
       text-align: center;
      padding:20px;
        }
           input[type="text"] 
          input[type="password"] 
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
}
</style>
</head>
</body>
</html>
<html>
<body>
<header>
<h1>Travel Planner</h1>
</header>
<nav>
 <a href="home.php">Home</a>
  <a href="packages.php">Tour Packages</a>
  <a href="tour.php">Tour</a>
  <a href="booking.php">Booking</a>
 <a href="admin.php" title="Admin Login">Admin Login</a></nav>
<h1>Tour Details</h1>
<div class="container">
<form method="POST" action="tour.php" name="form">
<div class="textbox">
<label for="name">Name:</label>
<input type="text"   placeholder="Enter  your name" name="name" required><br><br>
<label>Mobile No:</label>
<input type="text" placeholder="Enter  your number" name="mobileno" required><br><br>
<label for="startdate">Departure Date:</label>
<input type="date" name="startdate"  required><br><br>
<label for="depaturedate">Return Date:</label>
<input type="date" name="returndate" required><br><br>
<br>
<div class="btn">
<input name="submit" value="submit" type="submit">
</div>
</div>
</body>
</html>
<html>
<body>
<?php
 $cn=mysqli_connect('localhost','root','','tour');

if(isset($_POST['submit']))
{
$name=$_POST['name'];
$mobileno=$_POST['mobileno'];
$startdate=$_POST['startdate'];
$returndate=$_POST['returndate'];
  $insert = "INSERT INTO tours VALUES('$name','$mobileno','$startdate',  '$returndate')";
   $query = mysqli_query($cn, $insert);
if($query)
{
              echo"booking successful";
               header("Location:booking.php");
}
else
{
echo"not inserted";
}
}


?>
</body>
</html>





