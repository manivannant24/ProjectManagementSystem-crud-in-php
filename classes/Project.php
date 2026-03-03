<?php
class Project {

    private $conn;
    private $table = "projects";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($name, $desc, $status) {
        $query = "INSERT INTO projects (project_name, description, status)
                  VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sss", $name, $desc, $status);
        return $stmt->execute();
    }

    public function getProjects() {
        $query = "SELECT * FROM projects";
        return $this->conn->query($query);
    }

    public function update($id, $name, $desc, $status) {
        $query = "UPDATE projects SET project_name=?, description=?, status=? WHERE id=?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sssi", $name, $desc, $status, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM projects WHERE id=?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>