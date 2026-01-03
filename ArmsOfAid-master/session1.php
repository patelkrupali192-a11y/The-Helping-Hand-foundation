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
$contact_number = mysqli_real_escape_string($dbc, $_REQUEST['contact_number']);
$Address = mysqli_real_escape_string($dbc, $_REQUEST['Address']);
$email = mysqli_real_escape_string($dbc, $_REQUEST['email']);
$description = mysqli_real_escape_string($dbc, $_REQUEST['description']);
$city = mysqli_real_escape_string($dbc, $_REQUEST['city']);
$item = mysqli_real_escape_string($dbc, $_REQUEST['item']);

// Attempt insert query execution
$query = "INSERT INTO donation_register(donar_name, contact_number , email ,Address ,city, description, item ) values('$name', '$contact_number','$email','$Address','$city','$description','$item')";

// $query="insert into donation_register (donar_name, contact_number , email ,address ,city, description, item ) values('$name', '$contact_number','$email','$Address','$city','$Description','$item')";

// INSERT INTO `donation_register` (`id`, `donar_name`, `contact_number`, `email`, `address`, `city`, `description`, `item`) VALUES (NULL, 'kk', '1234567890', 'kk@gmail.com', 'wartyui', 'wtry7u9io', 'wet5ry7u9o0', 'food');


if(mysqli_query($dbc, $query)){
	

	// $_SESSION['status']="Data Inserted";
	// $_SESSION['status_code']="success";
	header("Location: Donate_registration.PHP");

} else{
    echo "ERROR: Could not able to execute $query. " . mysqli_error($dbc);
}
 
// Close connection
mysqli_close($dbc );
?>