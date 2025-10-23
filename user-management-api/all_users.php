<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];

if (!$user['is_admin']) {
    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <!-- navigation bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark p-4">
        <div class="container">
            <a class="navbar-brand" href="index.php"><strong>USER MANAGEMENT API</strong></a>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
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


    <div class="container mt-4">

        <!-- search bar -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="w-50">
                <input id="searchUser" class="form-control" placeholder="Search here..">
            </div>
        </div>


        <!-- table for listing all the users in the database -->
        <div class="card p-3">
            <div class="table-responsive">
                <div class="d-flex justify-content-end mb-4">
                    <button class="btn btn-primary align-right" data-bs-toggle="modal" data-bs-target="#addUserModal">Add a User</button>
                </div>
                <table class="table table-bordered" id="allUsersTable">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>User ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Username</th>
                            <th>Is Admin?</th>
                            <th>Date Added</th>
                        </tr>
                    </thead>
                    <tbody id="allUsersTableBody" class="text-center"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- modal feature for adding another user to the system -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="addUserForm" class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title" id="addUserModalLabel">Add a User</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col">
                            <label for="modal_first_name" class="form-label">First Name:</label>
                            <input type="text" class="form-control" id="modal_first_name" name="modal_first_name" />
                        </div>

                        <div class="col">
                            <label for="modal_last_name" class="form-label">Last Name:</label>
                            <input type="text" class="form-control" id="modal_last_name" name="modal_last_name" />
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="modal_username" class="form-label">Username:</label>
                        <input type="text" class="form-control" id="modal_username" name="modal_username" />
                    </div>

                    <div class="row mb-3">
                        <div class="col">
                            <label for="modal_password" class="form-label">Password:</label>
                            <input type="password" class="form-control" id="modal_password" name="modal_password" />
                        </div>
                        <div class="col">
                            <label for="modal_confirm_password" class="form-label">Confirm Password:</label>
                            <input type="password" class="form-control" id="modal_confirm_password" name="modal_confirm_password" />
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input id="modal_is_admin" class="form-check-input" type="checkbox" name="modal_is_admin" />
                        <label class="form-check-label" for="modal_is_admin">Is Admin</label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="submit">Add User</button>
                </div>
            </form>
        </div>
    </div>

    
    <script>

        // displaying all users in the table
        async function displayAllUsers(search = '') {
            const res = await fetch('api.php', {
                method: 'POST',
                headers: { 'Content-Type':'application/json'},
                body: JSON.stringify({
                    action: 'getAllUsers', 
                    search
                })
            });

            const data = await res.json();

            const tbody = document.getElementById('allUsersTableBody');
            tbody.innerHTML = '';

            if (!data.success || !data.users?.length) {
                tbody.innerHTML = '<tr><td colspan="6">No users found.</td></tr>';
                return;
            }

            data.users.forEach(user => {
                const row = 
                    `<tr>
                        <td>${user.user_id}</td>
                        <td>${user.first_name}</td>
                        <td>${user.last_name}</td>
                        <td>${user.username}</td>
                        <td>${user.is_admin == 1 ? 'Yes' : 'No'}</td>
                        <td>${user.date_added}</td>
                    </tr>`;
                tbody.insertAdjacentHTML('beforeend', row);
            }) ;
        }

        displayAllUsers(); // displays all users automatically

        // display user based on search bar input
        document.getElementById('searchUser').addEventListener('input', (event) => {
            displayAllUsers(event.target.value);
        });

        // adding another user to the database using the modal feature's addUserForm
        document.getElementById('addUserForm').addEventListener('submit', async (event) => {
            event.preventDefault();

            const first_name  = modal_first_name.value.trim();
            const last_name  = modal_last_name.value.trim();
            const username  = modal_username.value.trim();
            const password  = modal_password.value.trim();
            const confirm_password  = modal_confirm_password.value.trim();
            const is_admin  = modal_is_admin.checked ? 1 : 0;


            // checks if there is an empty field
            if (!first_name|| !last_name || !username || !password || !confirm_password) {
                Swal.fire('Error', 'All input fields are required.', 'error');
                return;
            }

            // checks if password is at least 8 characters
            if (password.length < 8) {
                Swal.fire('Error', 'Password must be at least 8 characters long.', 'error');
                return;
            }

            // checks if both passwords do not match
            if (password !== confirm_password) {
                Swal.fire('Error', 'Passwords does not match.', 'error');
                return;
            }

            const res = await fetch('api.php', {
                method: 'POST',
                headers: { 'Content-Type':'application/json'},
                body: JSON.stringify({
                    action: 'registerUser', 
                    first_name,
                    last_name,
                    username,
                    password,
                    confirm_password,
                    is_admin
                })
            });

            const data = await res.json(); 

            if (data.success) {
                Swal.fire('Success', data.message || 'A new user is added successfully!', 'success');
                document.getElementById('addUserForm'),reset();
                
                const modal = bootstrap.Modal.getInstance(document.getElementById('addUserModal'));
                modal.hide();
                displayAllUsers();
            } else {
                Swal.fire('Error', data.message || 'Failed to add a new user. Try again.', 'error');
            }
        });

        // logout button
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