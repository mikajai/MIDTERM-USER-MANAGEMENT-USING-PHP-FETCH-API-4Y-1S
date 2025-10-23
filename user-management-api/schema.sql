CREATE TABLE user_accounts (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(255),
    last_name VARCHAR(255),
    username VARCHAR(255),
    password VARCHAR(255),
    is_admin BOOLEAN DEFAULT 0,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);