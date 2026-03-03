<?php
require_once "../config/database.php";
require_once "../classes/Project.php";

$db = new Database();
$conn = $db->connect();

$project = new Project($conn);

$name = $_POST['name'];
$desc = $_POST['desc'];
$status = $_POST['status'];

$project->create($name, $desc, $status);

header("Location: ../dashboard.php");
?>