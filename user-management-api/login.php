<?php
session_start();

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>

    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-dark">
    
    <div class="container d-flex align-items-center justify-content-center min-vh-100">

        <div class="card p-4 shadow-sm" style="width: 100%; max-width: 500px;">
            <h2 class="text-center">Login Here!</h2>
            <hr>

            <form id="loginForm">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" class="form-control" id="username" name="username"/>
                </div>
            
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" class="form-control" id="password" name="password"/>
                </div>

                <button type="submit" class="btn btn-primary btn-block mt-4">Log In</button>

                <p class="mt-4 text-center">Don't have an account yet? <a href="register.php">Register Here!</a></p>
                
            </form>
        </div>

    </div>


    <script>
        document.getElementById('loginForm').addEventListener('submit', async (event) =>{
            event.preventDefault();

            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();

            // checks if there is an empty field
            if (!username || !password) {
                Swal.fire('Error', 'All fields are required. Enter your username and password to log in.', 'error');
                return;
            }

            try {
                const res = await fetch('api.php', {
                    method: 'POST',
                    headers: { 'Content-Type':'application/json'},
                    body: JSON.stringify({
                        action: 'loginUser', 
                        username, 
                        password
                    })
                });

                const data = await res.json();

                if (data.success) {
                    Swal.fire('Success', 'You have successfully logged into the system!', 'success')
                    .then(() => window.location.href = 'index.php');
                } else {
                    Swal.fire('Error', 'Your username or password is invalid. Try again.', 'error');
                }
            } catch(err) {
                console.error(err);
                Swal.fire('Error','Something went wrong.','error');
            }
        });
    </script>
</body>
</html>