<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "../config/database.php";
require_once "../classes/User.php";

$db = new Database();
$conn = $db->connect();

$user = new User($conn);

$email = $_POST['email'];
$password = $_POST['password'];

$result = $user->login($email, $password);

if ($result) {
    $_SESSION['user'] = $result['name'];
    header("Location: ../dashboard.php");
} else {
    echo "Login failed";
}
?>