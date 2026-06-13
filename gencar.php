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
<body>
    <div class="navbar">
        <a href="home.html">Home</a>
        <a href="about.html">About Us</a>
        <a href="contact.html">Contact</a>
        <a href="login.html">Log Out</a>
    </div>
    <div class="container">
        <h1>Hello Manager!</h1>
        <div class="card">
            <h2>Generate Car Report:</h2>
            <form id="gencar" name="gencar" action="" method="POST">
    <label for="pname">Select the car:</label>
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
<input name="gencar" type="submit" value="Submit" style="background-color: #4CAF50; color: #fff; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
</form>
<?php
$query=mysqli_query($conn,"SELECT * FROM `brand new cars`");
$numrows = mysqli_num_rows($query);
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
{    echo"Empty table";}
?>
<?php

if(isset($_POST["gencar"]))
{
$pname = $_POST['pname'];
$query=mysqli_query($conn,"SELECT * FROM `brand new cars` where Pname='$pname';");
require('fpdf/fpdf.php');
// Create a new PDF instance
$pdf = new FPDF();
$pdf->AddPage();
// Set font
$pdf->SetFont('Arial', 'B', 14);
// Add a cell
echo "About to generate pdf";
while ($row = mysqli_fetch_assoc($query))
	{$pno = $row['Pno'];
    $pname=$row['Pname'];
 $ptype = $row['Ptype'];
     $desc = $row['Description'];
 $rate = $row['Rate'];
     $avail = $row['Availability'];
    }
    $pdf->Cell(40, 10, 'Report');
$pdf->Cell(40, 10, 'Pno: '.$pno);
$pdf->Cell(50, 10, 'Pname: '.$pname);
$pdf->Cell(60, 10, 'Ptype: '.$ptype);
$pdf->Cell(70, 10, 'Description: '.$desc);
$pdf->Cell(80, 10, 'Rate: '.$rate);
$pdf->Cell(90, 10, 'Availability: '.$avail);
// Output PDF to browser
ob_end_clean(); 
$pdf->Output();
}
?>
        </div>
        </div>
</body>
</html>