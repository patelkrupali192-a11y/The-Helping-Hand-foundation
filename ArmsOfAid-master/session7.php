<?php
include_once('config.php');
?>
<?php
 
// Check connection
if($dbc === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
 
// Escape user inputs for security
$Name = mysqli_real_escape_string($dbc, $_REQUEST['Name']);
$Age = mysqli_real_escape_string($dbc, $_REQUEST['Age']);
$Mobile = mysqli_real_escape_string($dbc, $_REQUEST['Mobile']);
$Email = mysqli_real_escape_string($dbc, $_REQUEST['Email']);
$Gender = mysqli_real_escape_string($dbc, $_REQUEST['Gender']);
$Qualification = mysqli_real_escape_string($dbc, $_REQUEST['Qualification']);
$Description = mysqli_real_escape_string($dbc, $_REQUEST['Description']);


// Attempt insert query execution
$query = "INSERT INTO volunteer_register (Name, Age , mobile_number ,Email ,Gender ,Qualification,Description) values('$Name', '$Age','$Mobile','$Email','$Gender','$Qualification','$Description')";


if(mysqli_query($dbc, $query)){
	

	// $_SESSION['status']="Data Inserted";
	// $_SESSION['status_code']="success";
	header("Location: volunteer_register.php");

} else{
    echo "ERROR: Could not able to execute $query. " . mysqli_error($dbc);
}
 
// Close connection
mysqli_close($dbc );
?>