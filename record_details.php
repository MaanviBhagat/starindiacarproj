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
        <h2>Add description for the car</h2>
    <form id="descForm" name="descForm" action="" method="POST">
        <label for="carSelect">Select the car:</label>
       <select id="pname" name="pname" style="font-size:18px;">
        <?php
        // Create connection
        $conn = mysqli_connect("localhost","root","","star india pvt. ltd");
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
      <h1></h1>
       <label for="desc">Enter description:</label>
            <input type="text" style="font-size:18px;" id="desc" name="desc" required/>
              <div style="margin-bottom: 20px;"></div> <!-- Adjust spacing as needed -->
              <input type="submit" value="Submit" name="descForm" style="background-color: #4CAF50; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
        </form>
    </div>
    </div>
<?php
if (isset($_POST["descForm"]))
{
$pname=$_POST['pname'];
$desc=$_POST['desc'];
mysqli_query($conn,"UPDATE `brand new cars` SET Description='$desc' WHERE Pname='$pname';");
$conn->close();
echo"<h3><center>Updated</center></h3>";
}
?>
</body>
</html>
