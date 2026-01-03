<!DOCTYPE html>
<html>
<head>
<title></title>
<style>
body{
    margin: 0;
    padding: 0;
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center center ;
    background-attachment: fixed;
    width: 100%;
    height: 100%;
    font-family: sans-serif;
}
.login-box{
    width: 430px;
    height: 685px;
    background: rgba(0, 0, 0, 0.5);
    color: #fff;
    top: 55%;
    left: 50%;
    position: absolute;
    transform: translate(-50%,-50%);
    box-sizing: border-box;
    padding: 70px 30px;
}

.btn 
{
  height: 35px;
  width: 150px;
  text-align: center;
    cursor: pointer;
    background: #39dc79;
    color: #000;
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
<body   background="donation.jpg">
  <div class="login-box">
    <h1>Donation Section</h1>



    <form action="session1.php" method="GET">
    <p>Donar_name</p>	
     <input type="text" name="name"  required>
     <p>Contact_number</p>	
     <input type="text" name="contact_number"  required>
     <p>Email</p>	
     <input type="text" name="email"  required>
     <p>Address</p>	
     <input type="text" name="Address"  required>
     
      <p>City</p>	
        <select name="city" required style=" background: transparent;border-color: white";>
      <option value="select">-----SELECT-----</option>
      <option value="MUMBAI">MUMBAI</option>
       <option value="AGRA">AGRA</option>
        <option value="HIMMATNAGAR">HIMMATNAGAR</option>
         <option value="MODASA">MODASA</option>
          <option value="PUNE">PUNE</option>
           <option value="KOLAKATA">KOLAKATA</option>
            <option value="AHMEDABAD">AHMEDABAD</option></select><br>
            <br>
            <p>Description</p>	
     <input type="text" name="description"  required>
            <p>Item</p>	
        <select name="item"  name="item" style=" background: transparent;border-color: white";>
      <option value="select">-----SELECT-----</option>
      <option value="food">Food</option>
       <option value="clothes">Clothes</option>
        <option value="money">Money</option>
         <option value="supplies">Supplies(Books,Stationery)</option>
          <option value="groceries">Groceries</option>
           <option value="others">Others</option>
           </select>
            <br>
  <div align="center">
    <br/>
         <input class="btn"  type="submit" name="PROCEED TO DONATE" style= "align:center">

        </div>
  </div>
</form>
</body>
</html>





















