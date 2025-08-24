<?php
require "header.php";

$name =$email= $password =$confirm_password= "";
$nameErr =$emailErr=  $passwordErr = $confirmedErr= "";
?>

<!-- Sign Up Form (Initially Hidden) -->
        <div class="form-container hidden" id="signup-form">
             <!--
                WARNING: Using mailto: is INSECURE for signup data, especially passwords.
                This will open the user's email client and requires them to manually send.
                Data (including password) is sent as plain text. NOT RECOMMENDED.
            -->
             <form action="./auth/auth.signup.php"
                   method="POST">
                <h2>Sign Up <span class="emoji">🌱</span></h2>
                 <div class="input-group">
                    <label for="name">Choose Username <span class="emoji">🕹️</span></label>
                    <input type="text" id="name" name="name" placeholder="Pick a cool username" required>
       <span class="error-message" style="color: red;"></span><?= $nameErr; ?>
                </div>
                <div class="input-group">
                    <label for="email">Email Address <span class="emoji">📧</span></label>
                    <input type="email" id="signup-email" name="email" placeholder="Your email address" required>
                    <span class="error-message" style="color: red;"></span><?= $emailErr; ?>
                </div>
                <div class="input-group">
                    <label for="password">Create Password <span class="emoji">🛡️</span></label>
                     <!-- WARNING: PASSWORD SENT IN PLAIN TEXT - HIGHLY INSECURE -->
                    <input type="password" id="signup-password" name="password" placeholder="Choose a strong password" required>
                    <span class="error-message" style="color: red;"></span><?= $passwordErr; ?>
                </div>
                 <div class="input-group">
                    <label for="confirm-password">Confirm Password <span class="emoji">🛡️</span></label>
                    <span class="error-message" style="color: red;"></span><?= $confirm_password; ?>
                    <!-- This field's data won't be particularly useful in the email, but is needed for JS validation -->
                    <input type="password" id="signup-confirm-password" name="confirm_password" placeholder="Confirm your password" required>
                </div>
                <button type="submit" class="btn" name="signup">Sign Up <span class="emoji">🎉</span></button>
                 <p class="switch-form">
                    Already have an account? <a href="signin.php" id="show-login" target="_blank">Log In Instead <span class="emoji">🚪</span></a>
                </p>
            </form>
        </div>

    </div>



<?php

    require "footer.php";