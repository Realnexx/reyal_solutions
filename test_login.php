<?php
// Test script to debug login functionality
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Test</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <h1>Login Test Page</h1>
    <p>This page helps test the login functionality and check console logs.</p>
    
    <form id="testLoginForm">
        <div>
            <label>Username:</label>
            <input type="text" id="testUsername" value="admin">
        </div>
        <div>
            <label>Password:</label>
            <input type="password" id="testPassword" value="admin123">
        </div>
        <div>
            <label>Role:</label>
            <select id="testRole">
                <option value="admin">Administrator</option>
                <option value="manager">Manager</option>
                <option value="staff">Staff</option>
            </select>
        </div>
        <button type="submit">Test Login</button>
    </form>
    
    <div id="results" style="margin-top: 20px; padding: 10px; background-color: #f5f5f5;">
        <h3>Results:</h3>
        <pre id="resultText"></pre>
    </div>

    <script>
        $(document).ready(function() {
            $('#testLoginForm').on('submit', function(e) {
                e.preventDefault();
                
                const username = $('#testUsername').val();
                const password = $('#testPassword').val();
                const role = $('#testRole').val();
                
                console.log('Attempting login with:', {username, password: '***', role});
                
                $.ajax({
                    url: 'admin/actions/admin_actions.php',
                    type: 'POST',
                    data: {
                        action: 'login',
                        username: username,
                        password: password,
                        role: role
                    },
                    success: function(response) {
                        console.log('Response received:', response);
                        $('#resultText').text('Success Response: ' + JSON.stringify(response, null, 2));
                        
                        if(response.cooldown) {
                            console.log('Cooldown detected:', response.cooldown + ' seconds');
                            // Test the disable form function
                            disableLoginForm(response.cooldown);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Error occurred:', error);
                        console.log('XHR:', xhr);
                        console.log('Status:', status);
                        $('#resultText').text('Error: ' + error + '\nDetails: ' + xhr.responseText);
                    }
                });
            });
            
            // Function to disable form during cooldown (same as in login.php)
            function disableLoginForm(cooldownTime) {
                console.log('Disabling form for', cooldownTime, 'seconds');
                const submitBtn = $('button[type="submit"]');
                submitBtn.prop('disabled', true);
                submitBtn.html('Please wait... ' + cooldownTime + 's');
                
                // Disable form fields
                $('#testUsername, #testPassword, #testRole').prop('disabled', true);
                
                // Update the countdown
                const countdownInterval = setInterval(function() {
                    cooldownTime--;
                    if (cooldownTime <= 0) {
                        clearInterval(countdownInterval);
                        submitBtn.html('Test Login');
                        submitBtn.prop('disabled', false);
                        $('#testUsername, #testPassword, #testRole').prop('disabled', false);
                    } else {
                        submitBtn.html('Please wait... ' + cooldownTime + 's');
                    }
                }, 1000);
                
                // Store the interval ID so it can be cleared if needed
                window.loginCooldownInterval = countdownInterval;
            }
        });
    </script>
</body>
</html>