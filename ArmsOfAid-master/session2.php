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
$Username = mysqli_real_escape_string($dbc, $_REQUEST['Username']);
$Password = mysqli_real_escape_string($dbc, $_REQUEST['Password']);
$Email = mysqli_real_escape_string($dbc, $_REQUEST['Email']);
$Mobile = mysqli_real_escape_string($dbc, $_REQUEST['Mobile']);
$Address = mysqli_real_escape_string($dbc, $_REQUEST['Address']);
$City = mysqli_real_escape_string($dbc, $_REQUEST['City']);
$Requirements = mysqli_real_escape_string($dbc, $_REQUEST['Requirements']);
$Description = mysqli_real_escape_string($dbc, $_REQUEST['Description']);

// Attempt insert query execution
$query = "INSERT INTO  org_reg (Name, Username ,  Password ,Email ,Mobile ,Address ,City ,Requirements ,Description ) values('$Name', '$Username','$Password','$Email','$Mobile','$Address','$City','$Requirements','$Description')";

// INSERT INTO `org_reg` (`id`, `Name`, `Username`, `Password`, `Email`, `Mobile`, `Address`, `City`, `Requirements`, `Description`) VALUES (NULL, 'ayushi', 'patel', '123456', 'ayushiptll@gmail.com', '1234567890', 'swdefrgthyujki', 'sdfvghnjk', 'sdfghjkl', 'swdefrgthyujik');


if(mysqli_query($dbc, $query)){
	

	// $_SESSION['status']="Data Inserted";
	// $_SESSION['status_code']="success";
	header("Location:orgregistration.php");

} else{
    echo "ERROR: Could not able to execute $query. " . mysqli_error($dbc);
}
 
// Close connection
mysqli_close($dbc );
?>