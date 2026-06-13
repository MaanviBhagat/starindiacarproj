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
    table, th, td {
        border: 1px solid black;
        font-size:20px;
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
        <h2>Modify existing cars</h2>
<?php
$con = mysqli_connect("localhost","root","","star india pvt. ltd");
echo "<br>";
$query=mysqli_query($con,"SELECT * FROM `brand new cars`");
$numrows = mysqli_num_rows($query);
if ($numrows!=0)
{
echo"Brand new cars";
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
?>
  <form id="brandForm" name="brandForm" action="" method="POST">
        <label for="carSelect">Select the car:</label>
       <select id="carSelect" name="pname" style="font-size:18px;">
        <?php
        // Create connection
        $conn = mysqli_connect("localhost","root","","star india pvt. ltd");
        $pname="ab";
        $desc="ab";
        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Fetch brand new cars from the database
        $sql = "SELECT Pname FROM `brand new cars`";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<option value='. $row['Pname'].'>'.$row['Pname'].'</option>';
            }
        }
        ?>
        </select>
         <br>
       <label for="ptype">Ptype:</label>
       <input type="text" id="ptype" name="ptype" required/><br>
        <label for="desc">Description:</label>
        <input type="text" id="desc" name="desc" required/><br>
       <label for="rate">Rate:</label>
       <input type="text" id="rate" name="rate" required/><br>
       <label for="avail">Availability:</label>
        <input type="text" id="avail" name="avail" required/><br>
            <div style="margin-bottom: 20px;"></div> <!-- Adjust spacing as needed -->
              <input name="brandForm" type="submit" value="Submit" style="background-color: #4CAF50; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
    </form>
    <?php
    if (isset($_POST["brandForm"]))
    {
    $pname=$_POST['pname'];
    $ptype=$_POST['ptype'];
    $desc=$_POST['desc'];
    $rate = $_POST['rate'];
    $avail = $_POST['avail'];
    mysqli_query($conn,"UPDATE `brand new cars` SET Description='$desc',Ptype='$ptype',Rate='$rate',Availability='$avail' WHERE Pname='$pname';");
    $conn->close();
    }
    ?>
<?php
$query2=mysqli_query($con,"SELECT * FROM `second hand cars`");
$numrows2 = mysqli_num_rows($query2);
if ($numrows!=0)
{
    echo"Second hand cars";
echo"<table align='center'>";
while ($row1 = mysqli_fetch_assoc($query2))
	{
		$pno1 = $row1['Pno'];
               $pname1=$row1['Pname'];
               $age1 = $row1['Age'];
		$ptype1 = $row1['Ptype'];
            $desc1 = $row1['Description'];
		$rate1 = $row1['Rate'];
            $avail1 = $row1['Availabilty'];
            $location1=$row1['Location'];
            echo"<tr><th>Pno</th><th>Pname</th><th>Age</th><th>Ptype</th><th>Description</th><th>Rate</th><th>Availability</th><th>Location</th></tr>";  
            echo"<tr><td>$pno1</td><td>$pname1</td><td>$age1</td><td>$ptype1</td><td>$desc1</td><td>$rate1</td><td>$avail1</td><td>$location1</td></tr>";       
	}
    echo"</table>";
}
else
{    echo"Empty table";}
?>
<form id="secondform" name="secondform" action="" method="POST">
        <label for="pname1">Select the car:</label>
       <select id="pname1" name="pname1" style="font-size:18px;">
        <?php
        // Create connection
        $conn = mysqli_connect("localhost","root","","star india pvt. ltd");
        $pname="ab";
        $desc="ab";
        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Fetch brand new cars from the database
        $sql = "SELECT Pname FROM `second hand cars`";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<option value='. $row['Pname'].'>'.$row['Pname'].'</option>';
            }
        }
        ?>
    </select>
      <h1></h1>
    <label for="ptype1">Ptype:</label>
    <input type="text" id="ptype1" name="ptype1" required/><br>
    <label for="age1">Age:</label>
    <input type="text" id="age1" name="age1" required/><br>
    <label for="desc1">Description:</label>
    <input type="text" id="desc1" name="desc1" required/><br>
    <label for="rate1">Rate:</label>
    <input type="text" id="rate1" name="rate1" required/><br>
    <label for="avail1">Availability:</label>
    <input type="text" id="avail1" name="avail1" required/><br>
    <label for="location1">Location:</label>
    <input type="text" id="location1" name="location1" required/><br>
              <div style="margin-bottom: 20px;"></div> <!-- Adjust spacing as needed -->
              <input name="secondform" type="submit" value="Submit" style="background-color: #4CAF50; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
        </form>
        <?php
if (isset($_POST["secondform"]))
{
    $pname=$_POST['pname1'];
    $age=$_POST['age1'];
    $ptype=$_POST['ptype1'];
    $desc=$_POST['desc1'];
    $rate = $_POST['rate1'];
    $avail = $_POST['avail1'];
    $location=$_POST['location1'];
mysqli_query($conn,"UPDATE `brand new cars` SET Description='$desc',Ptype='$ptype',Rate='$rate,Availablity='$avail',Location='$location',Age='$age' WHERE Pname='$pname';';");
$conn->close();
}
?>
</body>
</html>
