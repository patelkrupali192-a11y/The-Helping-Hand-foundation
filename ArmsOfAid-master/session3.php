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
$contact = mysqli_real_escape_string($dbc, $_REQUEST['contact']);
$date = mysqli_real_escape_string($dbc, $_REQUEST['date']);
$event = mysqli_real_escape_string($dbc, $_REQUEST['event']);

// Attempt insert query execution
$query = "INSERT INTO event (name, contact_number , date_ ,event ) values('$name', '$contact','$date','$event')";

// $query="insert into event (name, contact_number , date_ ,event ) values('$name', '$contact','$date','$event')";


if(mysqli_query($dbc, $query)){
	

	// $_SESSION['status']="Data Inserted";
	// $_SESSION['status_code']="success";
	header("Location: event_register.php");

} else{
    echo "ERROR: Could not able to execute $query. " . mysqli_error($dbc);
}
 
// Close connection
mysqli_close($dbc );
?>