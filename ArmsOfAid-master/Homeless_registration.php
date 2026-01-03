


<!DOCTYPE html>
<!-- saved from url=(0064)file:///C:/xampp/htdocs/helping_hands/Homeless_registration.html -->
<html><head><meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
	<title></title>
	<style>
	body{
    margin: 0;
    padding: 0;
    background-size: cover;
    background-attachment: fixed;
    background-position: center;
    
    font-family: sans-serif;
}
.btn 
{
  height: 30px;
  width: 150px;
  text-align: center;
    cursor: pointer;
    background: #39dc79;
    color: #000;
}
.login-box{
    width: 430px;
    height: 710px;
    background: rgba(0, 0, 0, 0.5);
    color: #fff;
    top: 50%;
    left: 50%;
    position: absolute;
    transform: translate(-50%,-50%);
    box-sizing: border-box;
    padding: 70px 30px;
}

h1{
    margin: 0;
    padding: 0 0 15px;
    text-align: center;
    font-size: 30px;
}
.login-box p{
    margin: 0;
    padding: 0;
    font-weight: bold;
}
.login-box input{
    width: 100%;
    margin-bottom: 20px;
}
.login-box input[type="text"], input[type="password"]
{
    border: none;
    border-bottom: 1px solid #fff;
    background: transparent;
    outline: none;
    height: 40px;
    color: #fff;
    font-size: 16px;
    
}
.login-box input[type="submit"]
{
    border: none;
    outline: none;
    height: 40px;
    background: #1c8adb;
    color: #fff;
    font-size: 18px;
    border-radius: 20px;

}
.login-box input[type="submit"]:hover
{
    cursor: pointer;
    background: #39dc79;
    color: #000;
}

.login-box a{
    text-decoration: none;
    font-size: 14px;
    color: #fff;
}
.login-box a:hover
{
    color: #39dc79;
}
</style>
</head>
<body   background="homes.jpg">
  <div class="login-box">
     <h1><b><u>HELP HOMELESS</u></b></h1>
    
    <form action="session5.php" method="GET" enctype="multipart/form-data">
    <p>Name</p>	
     <input type="text" name="name" required>
     <p>Email</p>	
     <input type="text" name="email" required>
     <p>Mobile Number</p>
	
     <input type="text" name="contact_number" required>
   
     <p>Address</p>	
     <input type="text" name="Address" required>
      <p>City</p>
     <select name="city" style=" background: transparent;border-color: white"; >
         <option>--SELECT--</option>
         <option value='HIMMATNAGAR'>HIMMATNAGAR</option>
         <option value='MODASA'>MODASA</option>
         <option value='PUNE'>PUNE</option>
         <option value='AHMEDABAD'>AHMEDABAD</option>
         <option value='NAGPUR'>NAGPUR</option>
     </select><br><br>
     <p>Description</p>	
     <input type="text" name="Description" required>
     
<br>
<br> 
 
    <input class="btn"  type="submit" name="HELP" value="UPLOAD" style= "align:center">
  </div>
</form>

</body></html>
















