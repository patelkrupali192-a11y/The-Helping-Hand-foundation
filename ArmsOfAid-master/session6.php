<?php
include_once('config.php');
?>
<?php
 
// Check connection
if($dbc === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
 
// Escape user inputs for security
$name = mysqli_real_escape_string($dbc, $_REQUEST['name']);
$email = mysqli_real_escape_string($dbc, $_REQUEST['email']);
$mobile = mysqli_real_escape_string($dbc, $_REQUEST['mobile']);
$address = mysqli_real_escape_string($dbc, $_REQUEST['address']);
$city = mysqli_real_escape_string($dbc, $_REQUEST['city']);
$description = mysqli_real_escape_string($dbc, $_REQUEST['description']);

// Attempt insert query execution
$query = "INSERT INTO support (name, email , mobile ,address ,city ,description) values('$name','$email', '$mobile','$address','$city','$description')";
// NSERT INTO `support` (`id`, `name`, `email`, `mobile`, `address`, `city`, `description`) VALUES (NULL, 'kk', 'kk@gmail.com', '1234567890', 'hmt', 'js', 'qwedfrk');
// INSERT INTO `support` (`id`, `name`, `email`, `mobile`, `address`, `city`, `description`) VALUES (NULL, 'kk', 'kk@gmail.com', '1234567890', 'dfh', 'dfghnjm', 'asdfghjkl');

if(mysqli_query($dbc, $query)){
	

	// $_SESSION['status']="Data Inserted";
	// $_SESSION['status_code']="success";
	header("Location:support.php");

} else{
    echo "ERROR: Could not able to execute $query. " . mysqli_error($dbc);
}
 
// Close connection
mysqli_close($dbc );
?>