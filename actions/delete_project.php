<?php
require_once "../config/database.php";
require_once "../classes/Project.php";

$db = new Database();
$conn = $db->connect();

$project = new Project($conn);

$id = $_GET['id'];
$project->delete($id);

header("Location: ../dashboard.php");
?>