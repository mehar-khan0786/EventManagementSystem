<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    session_start(); 
    include("connection.php");
    ?>
      <nav class="navbar">
        <div class="container">
            <div class="nav-container">
                <div class="logo">
                    <a href="index.php">
                        <img src="https://th.bing.com/th/id/OIP.Y3ZvSNAFLLprmToOdgGOrQHaHa?w=196&h=196&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3"
                            alt="">
                    </a>
                    <p class="logo-heading">Eventpro</p>
                </div>

                <ul class="nav-links">

                    <li><a href="index.php" class='ac'>Home</a></li>
                   <?php
                   if (isset($_SESSION['role'])) {
                  // User is logged in — show Logout
                      if($_SESSION['role']==="user"){
                        echo '<li><a href="events.php" >Events</a></li>';
                        echo '<li class="icon-main"><img class="login-icon" src="https://cdn-icons-png.flaticon.com/128/8639/8639414.png">'.$_SESSION['name'].'</li>';
                        echo '<li><a href="request.php?logout=true" class="login-btn">Logout</a></li>';
                      }
                      else {
                       echo '<li><a href="admin.php" >Dashboard</a></li>';
                       echo '<li class="icon-main"><img class="login-icon" src="https://cdn-icons-png.flaticon.com/128/8639/8639414.png">'.$_SESSION['name'].'</li>';
                       echo '<li><a href="request.php?logout=true" class="login-btn">Logout</a></li>';
                      }
                  
                 } else {
                  // Not logged in — show Login
                  echo  '<li><a href="signup/signup.php?register=true">Register</a></li>';
                  echo '<li><a href="signup/login.php" class="login-btn">Login</a></li>';
                }
                 ?>

                

                </ul>

                
                    <button class="mobile-menu" id="mobileMenu">
                        <img src="https://img.icons8.com/?size=48&id=83195&format=png" alt="" >
                    </button>

                  
             
            </div>
        </div>
    </nav>
    
</body>
</html>