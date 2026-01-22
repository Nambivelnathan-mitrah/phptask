<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/icons/favicon.ico">
    <title>Loginform</title>
    <link rel="stylesheet" href="style\style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>

    <div class="container">
        <div class="login-box">
        
            <div class="logo">

                <img src="style/phploginlogo.webp">

            </div>

            <h2>LOG IN</h2>



            <form method="Post" action="index.php">
              
                <div class="input-box">
                    <div class="input-box-user">

                        <input type="text" name="username" required>
                        <i class="fa fa-user icon" id="icon"></i>
                        <label for="username">UserName </label>
                    </div>


                    <div class="input-box-password">

                        <input type="password" name="password" required>
                        <i class="fa fa-lock icon" id="icon"></i>
                        <label for="password">Password </label>
                    </div>
                </div>

                <div class="remember">
                    <input type="checkbox"> Remember me
                </div>


                <button type="submit" name="login">Login</button>




            </form>
          
  
         
            <?php  if (isset($_POST['forget'])) { ?>
                <div class="error">Invalid</div>
            <? } ?>
            


        </div>
    </div>
 
</body>


</html>


<?php

 if ($_SERVER["REQUEST_METHOD" ]== 'POST'){
    $_username=$_POST['username'];
    $_password=$_POST['password'];
   
    if ($_username === 'admin' and $_password === 'admin@123'){
    $_SESSION['username']=$_username;
    header('Location:welcome.php');
    }else{
      header('Location:index.php?error=1');
    
    }
     

 }
/*
 if (!isset($_SESSION['username'])){
     
 }
 else{
           
    }
*/
?>