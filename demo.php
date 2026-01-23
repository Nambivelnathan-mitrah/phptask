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
              transform: translateX(-280px);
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
   /* .main {
    margin-left: 280px; 
    font-size: 28px; 
    padding: 0px 10px;
    }*/
    h3{
    padding:20px;
        color:#7B2E53;
    }
    input{
    display: none;
    visibility: hidden;
    }  
    .toggle{
    position:absolute;
    height: 40px;
    width: 40px;
     top: 20px;
    left: 15px;
    border-radius: 10px;
    cursor: pointer;
    background-color:#393c7f ;
    z-index: 1;
    box-shadow: 0 0 10 rgba(0, 0, 0, 0.3);
    }  
    .toggle .common{
        position:absolute;
        height:2px;
        width:20px;
        background-color: #fff;
        border-radius:50px;
        transition: 0.5s ease;
    }   
    .toggle .topline{
        top:30%;
        left:50%;
        transform: translate(-50%,-50%);  
    }
    .toggle .middleline{
        top:50%;
        left:50%;
        transform: translate(-50%,-50%);  
    }
    .toggle .lastline{
        top:70%;
        left:50%;
        transform: translate(-50%,-50%);  
    }
    input:checked~.toggle .topline{
        left:10px;
        top:20px;
        transform:rotate(45deg);
    }
    input:checked~.toggle .lastline{
        left:10px;
        top:20px;
        transform:rotate(-45deg);
    }
    input:checked~.toggle .middleline{
       transform: translateX(20px);
        opacity:0; 
    }
    input:checked~.slide{
       transform: translateX(0);
        
    }
    .main{
          height:100%;
        width:280px;
        position:absolute;
        background-color:#494CA2;
        transition: 0.5s ease-out;
        transform: translateX(280px);
    }
     input:checked~.main{
       transform: translateX(100px);
        
    }
   </style>
</head>
<body>
    <input type="checkbox">
        <div class="toggle">
            <span class="topline common"></span>
            <span class="middleline common"></span>
            <span class="lastline common"></span>
        </div>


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
