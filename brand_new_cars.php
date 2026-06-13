<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Car Management System - Star India Pvt Ltd</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f2f2f2;
        margin: 0;
        padding: 0;
    }
    table, th, td {
        border: 1px solid black;
        font-size:20px;
    }
    .navbar {
        background-color: #333;
        overflow: hidden;
    }

    .navbar a {
        float: left;
        display: block;
        color: #fff;
        text-align: center;
        padding: 14px 16px;
        text-decoration: none;
    }

    .navbar a:hover {
        background-color: #ddd;
        color: black;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    h1 {
        text-align: center;
        margin-bottom: 30px;
    }

    .card {
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        padding: 20px;
        margin-bottom: 20px;
    }

    .card h2 {
        margin-bottom: 10px;
    }

    .card p {
        margin-bottom: 20px;
    }

    .card a {
        display: inline-block;
        padding: 10px 20px;
        background-color: #4CAF50;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
    }

    .card a:hover {
        background-color: #45a049;
    }
</style>
</head>
<body style="font-size:18px;">
    <div class="navbar">
        <a href="home.html">Home</a>
        <a href="about.html">About Us</a>
        <a href="contact.html">Contact</a>
        <a href="login.html">Log Out</a>
    </div>
    <div class="container">
        <h1>Hello Manager!</h1>
        <h2>Add a brand new car</h2>

    <form name="addbrand" id="addbrand" style="font-size:20px;" action="" method="POST">
    <label for="pno">Pno:</label>
    <input type="text" id="pno" name="pno" required/><br>
    <label for="pname">Pname:</label>
    <input type="text" id="pname" name="pname" required/><br>
    <label for="ptype">Ptype:</label>
    <input type="text" id="ptype" name="ptype" required/><br>
    <label for="desc">Description:</label>
    <input type="text" id="desc" name="desc" required/><br>
    <label for="rate">Rate:</label>
    <input type="text" id="rate" name="rate" required/><br>
    <label for="avail">Availability:</label>
    <input type="text" id="avail" name="avail" required/><br>
    <input type="submit" name="addbrand" value="Add" style="background-color: #4CAF50; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
</form>
<?php
$con = mysqli_connect("localhost","root","","star india pvt. ltd");
echo "<br>";
$query=mysqli_query($con,"SELECT * FROM `brand new cars`");
$numrows = mysqli_num_rows($query);
if (isset($_POST["addbrand"]))
{
$pno=$_POST['pno']; 
$pname=$_POST['pname'];
$ptype=$_POST['ptype'];
$desc=$_POST['desc'];
$rate=$_POST['rate'];
$avail=$_POST['avail'];
mysqli_query($con,"INSERT INTO `brand new cars` (`Pno`, `Pname`, `Ptype`, `Description`, `Rate`, `Availability`) VALUES ($pno, '$pname', '$ptype', '$desc', '$rate', '$avail');");
echo"Inserted";
}
if ($numrows!=0)
{
echo"<table align='center'>";
while ($row = mysqli_fetch_assoc($query))
	{
		$pno1 = $row['Pno'];
               $pname1=$row['Pname'];
		$ptype1 = $row['Ptype'];
            $desc1 = $row['Description'];
		$rate1 = $row['Rate'];
            $avail1 = $row['Availability'];
            echo"<tr><th>Pno</th><th>Pname</th><th>Ptype</th><th>Description</th><th>Rate</th><th>Availability</th></tr>";  
            echo"<tr><td>$pno1</td><td>$pname1</td><td>$ptype1</td><td>$desc1</td><td>$rate1</td><td>$avail1</td></tr>";       
	}
    echo"</table>";
}
else
{
    echo"Empty table";
}
$con->close();
?>
</body>
</html>
