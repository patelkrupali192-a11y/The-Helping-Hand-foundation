<html>
<body>
<?php
$name=$_GET['name'];
$email=$_GET['email'];
$contact_number=$_GET['contact_number'];
$address=$_GET['address'];
$description=$_GET['description'];




$dbc=mysqli_connect('localhost', 'root', '', 'helping_hands') or die('Error In Database Conection');


$query="INSERT INTO `adopt_register` (`name`, `contact_number`, `address`, `email`, `description`) VALUES ( '$name', '$contact_number', '$address', '$email', '$description');";




$result=mysqli_query($dbc,$query) or die(
	'Error in DatabaseConnection');
mysqli_close($dbc);
echo 'Registration Successful';


?>
</body>
</html>