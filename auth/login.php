<?php 
     require "../dbConn/conn.php";
     require "../includes/header.php";
     ?>

    <form action="login_backend.php" method="post">
        <div class="main-container">
            <div class="container">
                <h1>Log in</h1>
                <div class="input-group"> 
                    <div class="input-icon-group">
                        <label>
                            <i class="fas fa-envelope"></i>
                            <input type="email" class="eml" name="eid" placeholder="Enter your Email" required>
                        </label>
                    </div>
                    <div class="input-icon-group">
                        <label>
                            <i class="fas fa-lock"></i>
                            <input type="password" name="psw" class="psw" placeholder="Enter your password" required>
                        </label>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div id="user-input" class="input-icon-group">
                            <label>
                                <i class="fas fa-shield-alt"></i>
                                <input type="text" class="cp" id="submit" placeholder="Captcha Code" />
                            </label>
                        </div>
                        <div onclick="generate()" style="cursor:pointer;">
                            <i class="fas fa-sync"></i>
                        </div>
                        <div id="image" selectable="False"></div>
                    </div>
                </div>
                    <input type="submit" id="btn"  class="sb" onclick="printmsg()" value="Log In">
                    
                    <p class="no-style" style="display:inline;">Don't have an account? <a style="color:blue; display:inline;" href="sign_up.php" >Sign up</a></p>
                
            </div>
        </div>
    </form>

<script>
    let captcha;

function generate() {
    // Clear old input
     document.getElementById("submit").value = "";

    // the generated captcha
    captcha = document.getElementById("image");

    let uniquechar = "";
    const randomchar ="ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
    // Generate captcha for length of
    // 5 with random character

    for (let i = 1; i < 5; i++) {
        uniquechar += randomchar.charAt(
            Math.random() * randomchar.length)
    }
    // Store generated input
    captcha.innerHTML = uniquechar;
}
function printmsg() {
    const usr_input = document
        .getElementById("submit").value;
    // Check whether the input is equal
    // to generated captcha or not
    if (usr_input == captcha.innerHTML) {
        let s = document.getElementById("key")
            .innerHTML = "Matched";
        generate();
    }
    else {
        let s = document.getElementById("key")
            .innerHTML = "not Matched";
        generate();
    }

}
</script>
<?php  require "../includes/footer.php"; ?>

