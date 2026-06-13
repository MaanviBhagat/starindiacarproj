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
        <a href="/xampp/htdocs/PHP%20prgs/Star%20India%20Pvt%20Ltd//home.html">Home</a>
        <a href="/xampp/htdocs/PHP%20prgs/Star%20India%20Pvt%20Ltd//about.html">About Us</a>
        <a href="/xampp/htdocs/PHP%20prgs/Star%20India%20Pvt%20Ltd//contact.html">Contact</a>
        <a href="/xampp/htdocs/PHP%20prgs/Star%20India%20Pvt%20Ltd//login.html">Log Out</a>
    </div>
    <div class="container">
        <h1>Hello Staff Member</h1>
        <div class="card">
            <h2>Generate Bill</h2>
            <p>Generate Bill for the existing cars in the system.</p>
            <a href="genbill.php">Generate Now</a>
        </div>
    </div>
</body>
</html>
