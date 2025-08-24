<?php
require "header.php";
$_email = $_password = "";
$_emailErr =  $_passwordErr = "";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <div class="container">

        <!-- Login Form -->
        <div class="form-containe" id="login-form">
            <!--
                WARNING: Using mailto: is INSECURE for login data, especially passwords.
                This will open the user's email client and requires them to manually send.
                Data (including password) is sent as plain text. NOT RECOMMENDED.
            -->
            <form action="./auth/authsignin.php" method="POST">
                <h2>Log In <span class="emoji">🔑</span></h2>
                <div class="input-group">
                    <label for="name">Email Address<span class="emoji">📧</span></label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                        <span class="error-message" style="color: red;"></span><?= $_emailErr; ?>
                </div>
                <div class="input-group">
                    <label for="password">Password <span class="emoji">🔒</span></label>
                    <!-- WARNING: PASSWORD SENT IN PLAIN TEXT - HIGHLY INSECURE -->
                    <input type="password" id="login-password" name="password" placeholder="Enter your password" required>
                     <span class="error-message" style="color: red;"></span><?= $_passwordErr; ?>
                </div>
                <button type="submit" class="btn" name="login">Log In <span class="emoji">🚀</span></button>
                <p class="switch-form">
                    No account yet? <a href="./registration.php" id="show-signup">Sign Up Here! <span class="emoji">🎮</span></a>
                </p>
            </form>
        </div>
</body>
</html>
<?php

  require "footer.php";