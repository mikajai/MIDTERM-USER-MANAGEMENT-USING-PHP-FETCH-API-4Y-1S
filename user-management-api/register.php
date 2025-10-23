<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>

    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-dark">
    
    <div class="container d-flex align-items-center justify-content-center min-vh-100">

        <div class="card p-4 shadow-sm" style="width: 100%; max-width: 700px;">
            <h2 class="text-center">Register Here!</h2>
            <hr>

            <form id="registerForm">

                <div class="form-row">
                    <div class="form-group col-6">
                        <label for="first_name">First Name:</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" />

                    </div>

                    <div class="form-group col-6">
                        <label for="last_name">Last Name:</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" />
                    </div>

                </div>
                
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" class="form-control" id="username" name="username" />
                </div>
            
                <div class="form-row">
                    <div class="form-group col-6">
                        <label for="password">Password:</label>
                        <input type="password" class="form-control" id="password" name="password" />
                    </div>

                    <div class="form-group col-6">
                        <label for="confirm_password">Confirm Password:</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" />
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block mt-4">Register</button>

                <p class="mt-4 text-center">Already have an account? <a href="login.php">Login Here!</a></p>
                
            </form>
        </div>

    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', async (event) => {
            event.preventDefault();

            const first_name = document.getElementById('first_name').value.trim();
            const last_name = document.getElementById('last_name').value.trim();
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            const confirm_password = document.getElementById('confirm_password').value.trim();

            // checks if there is an empty field
            if (!first_name|| !last_name || !username || !password || !confirm_password) {
                Swal.fire('Error', 'All input fields are required.', 'error');
                return;
            }

            // checks if password is at least 8 characters
            if (password.length < 8 ) {
                Swal.fire('Error', 'Password must be at least 8 characters long.', 'error');
                return;
            }

            // checks if passwords match each other
            if (password !== confirm_password) {
                Swal.fire('Error', 'Your passwords do not match. Try again.', 'error');
                return;
            }

            try {
                const res = await fetch('api.php', {
                    method: 'POST',
                    headers: { 'Content-Type':'application/json'},
                    body: JSON.stringify({
                        action: 'registerUser', 
                        first_name,
                        last_name,
                        username, 
                        password,
                        confirm_password
                    })
                });

                const data = await res.json();

                if (data.success) {
                    Swal.fire('Success', data.message || 'You have successfully registered to the system!', 'success')
                    .then(() => window.location.href = 'login.php');
                } else {
                    Swal.fire('Error', data.message || 'Your registration failed. Try again.', 'error');
                }
            } catch(err) {
                console.error(err);
                Swal.fire('Error','Something went wrong.','error');
            }
        });

    </script>
</body>
</html>