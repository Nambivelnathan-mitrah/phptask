<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
   <style>
    *{
        margin:0px;
        padding:0px;
        box-sizing: border-box;
    }
    .slide{
        
        height:100%;
         width:280px;
        position:absolute;
        background-color:#494CA2;
        transition: 0.5s ease;
       
    }
    h1{
        color:#fff;
        font-weight:800vh;
        font-size:40px;
        /*padding:100px 30px 10px 30px;*/
        padding:20px;
        Display:block;

    }
    ul li {
        list-style:none;
          padding:20px;
        Display:block;

    }
    ul li a {
        color:#fff;
        font-weight:500vh;
        padding-left: 20px;  
        font-size:20px;
        text-decoration:none;
        transition: 0.5s ease-out;
    }
    ul li i {
        color:#fff;
        weight:40px;
    }
    button {
    width: 40%;
    padding: 20px;
    border-radius: 40px;
    border: none;
   /* margin:0 auto;*/
    font-size: 16px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 200%;
    margin-left:27%;
    }
    .logout a{
        text-decoration:none;
    }
    .main {
    margin-left: 280px; 
    font-size: 28px; 
    padding: 0px 10px;
    }
    h3{
    padding:20px;
        color:#7B2E53;
    }
   </style>
</head>
<body>
        <div class="slide">
            <h1>Menu</h1>
            <ul>
                <li><i class="fa fa-home" id="icon"><a href="#">Home</a></i></li>
                <li> <i class="fa fa-user" id="icon"></i><a href="#">About</a></li>
                <li><i class="fa fa-phone" id="icon"></i><a href="#">Contact</a></li>
            </ul>
             <button type="submit" class="logout"><a href="logout.php">LogOut</a></button>
        </div>       
        <div class="main">
           <h3>Welcome to Our Page</h3>
        </div>
</body>
</html>
<?php
?>
