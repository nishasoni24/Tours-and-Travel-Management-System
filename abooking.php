<html>
<head>
 
    <title>Admin Panel - Travel and Tour Website</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f1f1f1;
        }

        .container {
            position: relative;
           max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
       input[type="submit"] {
            width:100px;
            position: absolute;
           top: 0;
           right: 0;
            background-color:  #6D6875;
           color:white;

            padding: 6px 10px;
            margin: 40px 0;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .admin-menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .admin-menu a {
            display: block;
            text-align: center;
            text-decoration: none;
            color: #333;
            padding: 10px;
            border-radius: 8px;
            background-color: #f0f0f0;
            transition: background-color 0.3s ease;
        }

        .admin-menu a:hover {
            background-color: #ddd;
        }

table {
  background: white;
  border-collapse: collapse;
  margin: 1.25em 0 0;
  width: 100%;
}

table tr,
table th,
table td {
    border: none;
    border-bottom: 1px solid #e8e8e8;
    font-size: .95em;
}

table th,
table td {
  padding: 10px 12px;
  text-align: left;
}

table th {
    background: #6D6875;
    color: #fff;
    text-transform: uppercase;
}


    </style>
</head>
<body>
    <div class="container">
        <h1>Admin Panel - Travel and Tour Website</h1>
 <a href="admin.php">

<input type="submit" name="submit" value="logout"></a>
        <div class="admin-menu">            
<a href="atour.php">Tours</a>
 <a href="abooking.php">Bookings</a> 

</div>

        <div class="content">
<?php
 $svr="localhost";
	$usr="root";
	$pwd="";
	$db="booking";
$cn=mysqli_connect($svr,$usr,$pwd,$db);

  if ($cn) 
        {
            if(isset($_POST['submit'])) 
            {

    $ffirst = $_POST['ffirst'];
    $flast = $_POST['flast'];
    $femail = $_POST['femail'];
    $city = $_POST['city'];
 $fphone = $_POST['fphone'];

    $package =$_POST['package'];


    $sql="insert into book values('$ffirst','$flast','$femail','$city','$fphone','$package')";
          mysqli_query($cn,$sql);
               header("Location:abooking.php");

                echo"Registration successful";
               mysqli_close($cn);
          }
           
}
 ?>

</body>
</html>

 <html>
<table>
<thead>
    <tr>
      <th scope="col">Firstname</th>
      <th scope="col">Lastname</th>
      <th scope="col">femail</th>
   <th scope="col">city</th>
   <th scope="col">phone</th>
   
   <th scope="col" >package</th>

    </tr>
 </thead>
  <tbody>
<?php
$sql="select * from booking";
$result=$cn->query($sql);
if($result)
{
die("invalid");
}
while($row=$result->fetch_assoc())
{
echo "

 <tr>
      <td>$row[$ffirst]</td>
      <td>$row[$flast]</td>
      <td>$row[$email]</td>
      <td>$row[$city]</td>
     <td>$row[$fphone]</td>
     <td>$row[$package]</td>
";
}
?>
    </tr>
</div>
  </tbody>
</table>
</div>
</html>