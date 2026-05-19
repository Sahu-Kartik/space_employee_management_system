<?php 
     require "../dbConn/conn.php";
     require "../includes/header.php";
?>

    <form action="signup_backend.php" method="post">
    <div class="main-container">
        <div class="container">
          <h1>Sign Up</h1>
            <div class="input-group"> 
                    <div class="input-icon-group">
                        <label>
                            <i class="fas fa-user"></i>
                            <input type="text" name="fullName" placeholder="Enter your Name" required>
                        </label>
                    </div>
                    <div class="input-icon-group">
                        <label>
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="userid" placeholder="Enter your email" required>
                        </label>
                    </div>
                    <div class="input-icon-group">
                        <label>
                            <i class="fas fa-lock"></i>
                            <input type="password" name="psw" placeholder="Create a password" required>
                        </label>
                    </div>
                    <div class="input-icon-group">
                        <label>
                            <i class="fas fa-lock"></i>
                            <input type="password" name="cpsw" placeholder="Confirm your password" required>
                        </label>
                    </div>
             </div>
            <input type="submit" value="Sign Up">
        <p class="no-style" style="display:inline;">Already have an account? <a style="color:blue; display:inline;" href="login.php">Log in</a></p>
        </div>
</div>
    </form>
<?php  require "../includes/footer.php"; ?>