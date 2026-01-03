<!DOCTYPE html>
<html>
<head>
	<title></title>
	<style>
	body{
    margin: 0;
    padding: 0;
    background: url(support.png);
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    font-family: sans-serif;
}
.login-box{
    width: 430px;
    height: 635px;
    background: rgba(0, 0, 0, 0.5);
    color: #fff;
    top: 55%;
    left: 50%;
    position: absolute;
    transform: translate(-50%,-50%);
    box-sizing: border-box;
    padding: 15px 30px;
    border-radius: 20px;
}

h1{
    margin: 0;
    padding: 0 0 20px;
    text-align: center;
    font-size: 30px;
    font-style: italic;
    text-decoration: underline;
}
.login-box p{
    margin: 0;
    padding: 0;
    font-weight: bold;
    border-radius: 20px;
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
<body>
  <div class="login-box">
     <h1><b><u>HOW DO YOU WANT TO SUPPORT</u></b></h1>
    <form action="session6.php" method="post">
    <p> Name</p>	
     <input type="text" name="name">
     <p>Email</p>    
     <input type="text" name="email" >
     <p>Mobile Number</p>	
     <input type="text" name="mobile" >
     <p>Address</p>	
     <input type="text" name="address" >
     <p>City</p>
     <select name="city" style=" background: transparent;border-color: white";>
         <option>--SELECT--</option>
         <option>HIMMATANAGAR</option>
         <option>MODASA</option>
         <option>DELHI</option>
         <option>PUNE</option>
         <option>SURAT</option>
     </select><br><br>
     <p>Description</p>	
     <input type="text" name="description" >
    
 <input type="submit" name="register" value="Register">
  </div>
</form>
</body>
</html>