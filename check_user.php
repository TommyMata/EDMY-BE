<?php
$mysqli = new mysqli('127.0.0.1', 'root', 'tommy24', 'edmy_db');
if ($mysqli->connect_error) {
    die('Connection failed: ' . $mysqli->connect_error);
}

$result = $mysqli->query('SELECT id, email, password FROM users WHERE email = "admin@travelagency.com" LIMIT 1;');

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "Usuario ID: " . $row['id'] . "\n";
    echo "Email: " . $row['email'] . "\n";
    echo "Password: " . $row['password'] . "\n";
} else {
    echo "Usuario no encontrado en la BD\n";
    echo "\nListando todos los usuarios:\n";
    $all = $mysqli->query('SELECT id, email FROM users');
    while ($u = $all->fetch_assoc()) {
        echo "  - " . $u['email'] . "\n";
    }
}

$mysqli->close();
?>
