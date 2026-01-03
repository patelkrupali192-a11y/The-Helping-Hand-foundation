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
$contact_number = mysqli_real_escape_string($dbc, $_REQUEST['contact_number']);
$Address = mysqli_real_escape_string($dbc, $_REQUEST['Address']);
$Description = mysqli_real_escape_string($dbc, $_REQUEST['Description']);
$city = mysqli_real_escape_string($dbc, $_REQUEST['city']);

// Attempt insert query execution
$query = "INSERT INTO homeless_register (name, email , contact_number ,Address , description,,city) values('$name', '$email','$contact_number','$Address','$Description','$city')";

// INSERT INTO `homeless_register` (`id`, `name`, `email`, `contact_number`, `address`, `description`, `person_image`, `City`) VALUES (NULL, 'kk', 'kk@gmail.com', '1234567890', 'hmt', 'WSDEFRTGHYUJK', '', 'WSDEFRTGHJ');

if(mysqli_query($dbc, $query)){
	

	// $_SESSION['status']="Data Inserted";
	// $_SESSION['status_code']="success";
	header("Location: Homeless_registration.PHP");

} else{
    echo "ERROR: Could not able to execute $query. " . mysqli_error($dbc);
}
 
// Close connection
mysqli_close($dbc );
?>