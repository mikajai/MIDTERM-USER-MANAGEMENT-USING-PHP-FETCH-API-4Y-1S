<?php
header('Content-Type: application/json');
session_start();

// Setup PDO connection (adjust parameters)
$dsn = 'mysql:host=localhost;dbname=user_management_db;charset=utf8mb4';
$username = 'root';
$password = '';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

// getting a user function
function getUser() {
    return $_SESSION['user'] ?? '';
}


switch ($action) {
    
    // case for registering a user in the system
    case 'registerUser':
        
        $first_name = trim($input['first_name'] ?? '');
        $last_name = trim($input['last_name'] ?? '');
        $username = trim($input['username'] ?? '');
        $password = trim($input['password'] ?? '');
        $confirm_password = trim($input['confirm_password'] ?? '');

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM user_accounts WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetchColumn() > 0) {
            echo json_encode(['success' => false, 'message' => 'This username already exists.']);
            break;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert to the database
        $stmt = $pdo->prepare('INSERT INTO user_accounts (first_name, last_name, username, password, is_admin) VALUES (?, ?, ?, ?, 0)');
        $success = $stmt->execute([$first_name, $last_name, $username, $hashed_password]);

        echo json_encode(['success' => $success]);
        break;
    

    // case for logging in a user in the system
    case 'loginUser':

        $username = trim($input['username'] ?? '');
        $password = trim($input['password'] ?? '');

        $stmt = $pdo->prepare('SELECT * FROM user_accounts WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'user_id' => $user['user_id'],
                'username' => $user['username'],
                'first_name' => $user['first_name'],
                'last_name' => $user['last_name'],
                'is_admin' => $user['is_admin']
            ];
            echo json_encode(['success' => true, 'message' => 'Logged in', 'user' => $_SESSION['user']]);
            
        } else {
            echo json_encode(['success' => false, 'message' => 'Your username and password are invalid.']);
        }
        break;


    // case for logging out a user from the system
    case 'logoutUser':
        session_unset();
        session_destroy();
        echo json_encode(['success' => true]);
        break;


    // case for getting all the users in the database
    case 'getAllUsers':
        $currentUser = getUser();
        if (!$currentUser || !$currentUser['is_admin']) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
            break;
        }

        $search = trim($input['search'] ?? '');
        if ($search !== '') {
            $q = '%' . $search . '%';
            $stmt = $pdo->prepare('SELECT user_id, username, first_name, last_name, is_admin, date_added FROM user_accounts WHERE username LIKE ? OR first_name LIKE ? OR last_name LIKE ? ORDER BY date_added ASC');
            $stmt->execute([$q, $q, $q]);
        } else {
            $stmt = $pdo->query('SELECT user_id, username, first_name, last_name, is_admin, date_added FROM user_accounts ORDER BY date_added ASC');
        }
        $users = $stmt->fetchAll();
        echo json_encode(['success' => true, 'users' => $users]);
        break;
    

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
        break;
}