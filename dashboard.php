<?php
session_start();
require_once "config/database.php";
require_once "classes/Project.php";

$db = new Database();
$conn = $db->connect();

$project = new Project($conn);
$projects = $project->getProjects();
?>

<h2>Project Dashboard</h2>

<form action="actions/add_project.php" method="POST">
    Project Name: <input type="text" name="name"><br>
    Description: <input type="text" name="desc"><br>
    Status: <input type="text" name="status"><br>
    <button type="submit">Add Project</button>
</form>

<h3>Projects</h3>

<table border="1">
<tr>
<th>ID</th>
<th>Name</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = $projects->fetch_assoc()) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['project_name']; ?></td>
<td><?php echo $row['status']; ?></td>
<td>
<a href="actions/delete_project.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>

</table>