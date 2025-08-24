
        

    <script>
        document.addEventListener('DOMContentLoaded', () => {
           


            // --- Password Match Validation (Client-side only) ---
            // This validation runs BEFORE the mailto link is triggered
            const signupPassword = document.getElementById('signup-password');
            const confirmPassword = document.getElementById('signup-confirm-password');

            const validatePassword = () => {
                if (!confirmPassword || !signupPassword) return; // Ensure elements exist

                if (signupPassword.value !== confirmPassword.value && confirmPassword.value !== '') {
                    confirmPassword.setCustomValidity("Passwords Don't Match! ❌");
                    confirmPassword.style.borderColor = '#ff7e5f';
                } else {
                    confirmPassword.setCustomValidity('');
                    confirmPassword.style.borderColor = '#ddd';
                }
            };

            if(signupPassword) signupPassword.addEventListener('input', validatePassword);
            if(confirmPassword) confirmPassword.addEventListener('input', validatePassword);

            // The browser's built-in form validation (including required and setCustomValidity)
            // will prevent the mailto action if constraints aren't met (e.g., passwords don't match)
        });
    </script>
</body>
</html>