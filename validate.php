<html>
<head>
html
<?php
$a=$_GET["username"];
$b=$_GET["password"];
if($a=="manager" && $b=="manage2004")
header("Location:manager_options.php");
elseif($a=="staff" && $b=="staff101")
header("Location:staff_options.php");
else
header("Location:invalid.php");
?>
</html>
</head>