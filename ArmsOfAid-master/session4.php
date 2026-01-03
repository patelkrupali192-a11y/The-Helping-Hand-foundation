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
$Description = mysqli_real_escape_string($dbc, $_REQUEST['Description']);


// Attempt insert query execution
$query = "INSERT INTO feedback (name, email ,Description ) values('$name', '$email','$Description')";

if(mysqli_query($dbc, $query)){
	

	// $_SESSION['status']="Data Inserted";
	// $_SESSION['status_code']="success";
	header("Location: feedback.php");

} else{
    echo "ERROR: Could not able to execute $query. " . mysqli_error($dbc);
}
 
// Close connection
mysqli_close($dbc );
?>