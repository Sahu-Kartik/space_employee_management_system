<?php 
     require "../dbConn/conn.php";
     require "../includes/header.php";
     ?>

    <form action="admin_backend.php" method="post">
        <div class="main-container">
            <div class="container">
                <h1>Log in</h1>
                <div class="input-group"> 
                    <div class="input-icon-group">
                        <label>
                            <i class="fas fa-envelope"></i>
                            <input type="text" class="eml" name="userid" placeholder="Enter your User ID" required>
                        </label>
                    </div>
                    <div class="input-icon-group">
                        <label>
                            <i class="fas fa-lock"></i>
                            <input type="password" class="psw" name="pass"  placeholder="Enter your Password" required>
                        </label>
                    </div>
                </div>
                    <input type="submit" id="btn"  class="sb" onclick="printmsg()" value="Log In">
            </div>
        </div>
    </form>

<?php  require "../includes/footer.php"; ?>

