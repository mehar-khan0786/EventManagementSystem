<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPro - Login</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <?php
     if(isset($_GET['error'])){
        if($_GET['error']==='email'){
            echo "<script>alert('Email not found')</script>";
        }
        else if($_GET['error']==='password'){
            echo "<script>alert('Incorrect password')</script>";
        }
        else{
            echo "<script>alert('Something went wrong')</script>";
        }
     }
    ?>
    <div class="form-container">

        <h1>Login to EventPro</h1>
        <p class="para-head">Enter your credentials to access your account</p>
        
        <form action="../request.php" method="post">

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            
            <button type="submit" name="login">Login</button> 

        </form>
        
        <p class="signup-link">Don't have an account? <a href="signup.php">Sign Up</a></p>
    </div>
</body>
</html>