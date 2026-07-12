<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Planner</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('goa.jpg');
            background-size: cover;
          }
        .container {
          max-width: 1200px;
         margin: 0 auto;
         padding: 20px;
         }
        header {
           font-family: Arial, sans-serif;
         font-size: 20px;
          color:#fff;
          padding: 10px;
          text-align: center;
         }
        h1{
        margin 0;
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
      background-color: #f4f4f4;
       text-align: center;
      padding:20px;
        }
      .featured-destiations {
       display:grid;
      }
       .destination {
      background-color:#f9f9f9;
      font-size: 14px;
      line-height:1.6;
    bottom: 0;
    }
   footer {
    background-color: #333;
    color:#fff;
    padding: 20px 0;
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
  <a href="destination.php">Destinations</a>
  <a href="packages.php">Packages</a>
  <a href="Booking.php">Booking</a>
</nav>

<div class="container">
    <form id="tripForm">
    <div class="rows">
     <section class="featured-destinations">
        <div class="container">
            <h2>Featured Destinations</h2>
            <div class="destination">
                <img src="manali.jpg" alt="Destination1" style="width: auto;height: 270px;" align="left">
                <h3>Manali</h3>
            </div>

<section>
     <section class="featured-destinations">
 <div class="destination">
                <img src="goa.jpg" alt="Destination 2" style="width: auto;height: 270px;">
                <h3>Goa</h3>
            </div>
<section>

     <section class="featured-destinations">

 <div class="destination">
                <img src="sikkim (1).jpg" alt="Destination 3"  style="width: auto;height: 270px;>
                <h3>Sikkim</h3>
            </div>
<section>

     <section class="featured-destinations">

           <div class="destination">
                <img src="Pune.jpg" alt="Destination 3"  style="width: auto;height: 270px;>
                <h3>Pune</h3>

<section>

            </div>
        </div>
    <section>
   <footer>
        <div class="container">
            <p>&copy; 2024 Travel Planner. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
