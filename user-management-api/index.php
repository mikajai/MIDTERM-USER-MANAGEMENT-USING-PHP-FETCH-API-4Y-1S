<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
    
    <!-- navigation bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark p-4">
        <div class="container">
            <a class="navbar-brand" href="index.php"><strong>USER MANAGEMENT API</strong></a>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <?php if ($user['is_admin']): ?>
                        <li class="nav-item"><a class="nav-link" href="all_users.php">View All System Users</a></li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="logoutButton">Log Out</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- welcome message -->
    <div class="container mt-5">
        <div class="card p-5">
            <p class="mb-0"><?php echo $user['is_admin'] ? 'Admin Role' : 'User Only'; ?></p>
            <hr class="mt-0">
            <h2>Hello there, <span class="text-primary"> <?php echo ($user['username']); ?></span>!</h2>
        </div>
    </div>


    <script>

        // logout buttom
        document.getElementById('logoutButton').addEventListener('click', async (event) => {
            event.preventDefault();

            const {isConfirmed} = await Swal.fire({
                title: 'You are Logging Out..',
                showCancelButton: true,
                confirmButtonText: 'Log Out',
                cancelButtonText: 'Cancel',
                icon: 'warning'
            });

            if (!isConfirmed) return;

            try {
                const res = await fetch('api.php', {
                    method: 'POST',
                    headers: { 'Content-Type':'application/json'},
                    body: JSON.stringify({
                        action: 'logoutUser'
                    })
                });

                const data = await res.json();

                if (data.success) {
                    window.location.href = 'login.php';
                } else {
                    Swal.fire('Error', data.message || 'Something went wrong logging out.', 'error');
                }
            } catch(err) {
                console.error(err);
                Swal.fire('Error','Something went wrong.','error');
            }
        });
    </script>
</body>
</html>