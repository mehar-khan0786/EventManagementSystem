<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventPro - Sign Up</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <?php
    include("../connection.php");
    if(isset($_GET['found'])){
       echo "<script>alert('Oops Email already register');</script>";
    }
    ?>
    <div class="form-container">
        <h1>Join EventPro</h1>
        <p class="para-head">Create your account to start managing events</p>
        
        <form method="Post" action="../request.php">
            
          <div class="fullname">
             <label for="fullname">Full Name:</label>
            <input type="text" id="fullname" name="fullname" required>
          </div>
           
            
            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" required>

            
            <label for="role">Your Role:</label>
            <select id="role" name="role" required>
                <option value="">--- SELECT YOUR ROLE ---</option>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        
          
            <button type="submit" id="submit" name="createAccount">Create Account</button>
        </form>
        
        <p class="login-link">Already have an account? <a href="login.php">Sign In</a></p>
    </div>

</body>
   <script src="app.js"></script>
   
</html>